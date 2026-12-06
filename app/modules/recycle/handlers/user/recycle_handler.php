<?php

namespace MUCRM\modules\recycle\handlers\user;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\recycle\support\{recycle_policy, recycle_service};
use MUCRM\shared\services\vault\{item_presenter, vault_service};

/**
 * Reciclagem na área do jogador (/user/recycle): troca itens do baú por moedas, conforme as regras
 * ativas. A conta precisa estar offline.
 */
class recycle_handler extends handler
{
    protected string $layout = '_layouts.app';

    /** Volta para o painel com a reciclagem desligada. */
    public function __construct()
    {
        if (!config('app.plugins.recycle.active')) {
            res()->back('user.panel');
        }
    }

    /** GET /user/recycle: baú com os itens recicláveis e quanto cada um rende. */
    public function index(request $req, responder $res)
    {
        if (auth()->account_is_connected()) {
            return $this->view('Recycle.user.index', [
                'blocked'    => true,
                'vaultGrid'  => [],
                'vaultItems' => [],
                'vaultLines' => 15,
                'coinNames'  => $this->coinNames(),
            ])->title('Reciclar Itens');
        }

        $vault = new vault_service();
        $vault->initialize(auth()->memb___id);

        $vaultProcessed = $vault->get_processed_vault();
        $vaultGrid      = $vaultProcessed['grid'];
        $vaultItems     = $vaultProcessed['map'];
        $vaultLines     = $vaultProcessed['lines'];

        foreach ($vaultItems as $line => $columns) {
            foreach ($columns as $column => $item) {
                $details  = (array) ($item['details'] ?? []);
                $protoId  = (int) ($item['id'] ?? 0);
                $eval     = recycle_policy::evaluate($details, $protoId);
                $currency = $eval['currency'];

                $vaultItems[$line][$column]['recycle_valid']     = $eval['valid'];
                $vaultItems[$line][$column]['recycle_reason']    = $eval['reason'];
                $vaultItems[$line][$column]['recycle_reward']    = $eval['reward'];
                $vaultItems[$line][$column]['recycle_currency']  = $currency;
                $vaultItems[$line][$column]['recycle_coin_name'] = $currency !== null
                    ? (config('user.coins')[$currency]['name'] ?? '')
                    : '';
            }
        }

        return $this->view('Recycle.user.index', [
            'blocked'    => false,
            'vaultGrid'  => $vaultGrid,
            'vaultItems' => $vaultItems,
            'vaultLines' => $vaultLines,
            'coinNames'  => $this->coinNames(),
        ])->title('Reciclar Itens');
    }

    /**
     * POST /user/recycle/process: remove os itens escolhidos do baú, credita as moedas e registra
     * no log, tudo numa transação.
     */
    public function process(request $req, responder $res)
    {
        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para reciclar itens!')->back();
        }

        $hexes = $req->input('hexes', []);

        if (!is_array($hexes) || empty($hexes)) {
            return $res->warning('Selecione ao menos um item válido para reciclar.')->back();
        }

        $hexes = array_values(array_unique(array_map(
            static fn ($hex) => strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', (string) $hex)),
            $hexes
        )));

        foreach ($hexes as $hex) {
            if ($hex === '' || !in_array(strlen($hex), [20, 32], true)) {
                return $res->error('Hex de item inválido detectado.')->back();
            }
        }

        $account   = auth();
        $accountId = $account->memb___id;

        try {
            $summary = \DB::transaction(function () use ($hexes, $account, $accountId) {
                if (auth()->account_is_connected()) {
                    throw new \Exception('Conta logada no jogo detectada. Deslogue e tente novamente.');
                }

                $vault = new vault_service();
                $vault->initialize($accountId);
                $vault->lock_warehouse();

                $totalsByCurrency = [];
                $itemsByCurrency  = [];
                $processedHexes   = [];

                foreach ($hexes as $hex) {
                    if ($vault->count_item_hex($hex) < 1) {
                        throw new \Exception('Item não encontrado no baú. Atualize a página e tente novamente.');
                    }

                    if (in_array($hex, $processedHexes, true)) {
                        throw new \Exception('Requisição duplicada detectada. Atualize a página e tente novamente.');
                    }

                    $shopItem = $vault->find_shop_item_by_vault_hex($hex);

                    if (!$shopItem) {
                        throw new \Exception('Não foi possível reconhecer um dos itens selecionados.');
                    }

                    $described = item_presenter::describe($hex, $shopItem, false);
                    $details   = (array) ($described['details'] ?? []);
                    $eval      = recycle_policy::evaluate($details, (int) $shopItem->id);

                    if (!$eval['valid'] || !$eval['rule']) {
                        throw new \Exception($eval['reason'] ?? 'Um dos itens selecionados não pode ser reciclado.');
                    }

                    $width  = max(1, (int) ($shopItem->x ?? 1));
                    $height = max(1, (int) ($shopItem->y ?? 1));

                    if (!$vault->clear_item_hex($hex, $width, $height)) {
                        throw new \Exception('Falha ao remover item do baú. Tente novamente.');
                    }

                    $currency = (int) $eval['currency'];
                    $reward   = (int) $eval['reward'];

                    $totalsByCurrency[$currency]  = ($totalsByCurrency[$currency] ?? 0) + $reward;
                    $itemsByCurrency[$currency][] = [
                        'hex'           => $hex,
                        'item_proto_id' => (int) $shopItem->id,
                        'section'       => (int) ($details['section'] ?? 0),
                        'index'         => (int) ($details['id_item'] ?? 0),
                        'level'         => (int) ($details['level'] ?? 0),
                        'name'          => $shopItem->name ?? '',
                        'reward'        => $reward,
                    ];

                    $processedHexes[] = $hex;
                }

                if (!$vault->save()) {
                    throw new \Exception('Falha ao salvar o baú após a reciclagem.');
                }

                foreach ($totalsByCurrency as $currency => $total) {
                    recycle_service::credit_coin($account, (int) $currency, (int) $total);
                }

                recycle_service::write_logs($accountId, $totalsByCurrency, $itemsByCurrency);

                return [
                    'items_count' => count($processedHexes),
                    'totals'      => $totalsByCurrency,
                ];
            });

            $parts = [];

            foreach ($summary['totals'] as $currency => $total) {
                $name    = config('user.coins')[$currency]['name'] ?? 'Moeda';
                $parts[] = number_format($total, 0, ',', '.') . ' ' . $name;
            }

            $message = sprintf(
                'Reciclagem concluída! %d item(ns) processado(s). Recompensa: %s.',
                $summary['items_count'],
                implode(' + ', $parts)
            );

            if ($req->expects_json()) {
                return $res->json([
                    'success' => true,
                    'message' => $message,
                    'data'    => $summary,
                ]);
            }

            return $res->success($message)->to('plugins.recycle.index');
        } catch (\Throwable $e) {
            if ($req->expects_json()) {
                return $res->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return $res->error($e->getMessage())->back();
        }
    }

    private function coinNames(): array
    {
        $names = [];

        foreach (config('user.coins') ?? [] as $index => $coin) {
            $names[$index] = $coin['name'] ?? ('Moeda #' . $index);
        }

        return $names;
    }
}
