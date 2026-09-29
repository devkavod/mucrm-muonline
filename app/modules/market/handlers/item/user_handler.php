<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 *
 * @package    App\market\item
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 *
 * ============================================================================
 */

namespace MUCRM\modules\market\handlers\item;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\market\models\market_item;
use MUCRM\modules\market\support\market_item_sell_policy;
use MUCRM\shared\services\vault\{item_presenter, vault_service};
use MUCRM\shared\services\vault\tooltip\item_tooltip_html_renderer;

class user_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function __construct()
    {
        if (!config('app.plugins.market_items.active')) {
            res()->back('user.panel');
        }
    }

    /**
     * Lista itens do baú aptos para venda (grid visual do baú)
     *
     * @param request $req
     * @param responder $res
     */
    public function index(request $req, responder $res)
    {
        $vault = new vault_service();
        $vault->initialize(auth()->memb___id);

        $vaultProcessed = $vault->get_processed_vault();
        $vaultGrid      = $vaultProcessed['grid'];
        $vaultItems     = $vaultProcessed['map'];
        $vaultLines     = $vaultProcessed['lines'];
        $coin           = config('user.coins')[config('app.plugins.market_items.coin')] ?? null;

        foreach ($vaultItems as $line => $columns) {
            foreach ($columns as $column => $item) {
                $details                                     = (array) ($item['details'] ?? []);
                $vaultItems[$line][$column]['active_market'] = !empty($item['active_market'])
                    && market_item_sell_policy::allows($details);
            }
        }

        return $this->view(
            'Market.item.user.index',
            compact('vaultGrid', 'vaultItems', 'vaultLines', 'coin')
        )
            ->title('Vender Item');
    }

    /**
     * Anúncios ativos do usuário
     *
     * @param request $req
     * @param responder $res
     */
    public function ads(request $req, responder $res)
    {
        $items = auth()->market_items()->with('proto')->order_by('created_at', 'desc')->get();

        item_presenter::hydrate($items);

        return $this->view('Market.item.user.ads', compact('items'))
            ->title('Meus Anúncios de Itens');
    }

    /**
     * Tooltip de item que continua no baú do usuário.
     *
     * @param request $req
     * @param responder $res
     */
    public function tooltip(request $req, responder $res): void
    {
        $hex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', (string) $req->input('hex', '')));

        if (!in_array(strlen($hex), [20, 32], true)) {
            $res->json(['html' => ''], 422);
        }

        $vault = new vault_service();
        $vault->initialize(auth()->memb___id);

        if (!$vault->has_item_hex($hex)) {
            $res->json(['html' => ''], 404);
        }

        $shopItem = $vault->find_shop_item_by_vault_hex($hex);

        if (!$shopItem) {
            $res->json(['html' => '']);
        }

        $described = item_presenter::describe($hex, $shopItem, true);

        $res->json([
            'html' => item_tooltip_html_renderer::render(
                $described['tooltip'],
                (bool) ($described['details']['is_excellent'] ?? false)
            ),
        ]);
    }

    /**
     * Cria anúncio: remove do baú e grava no mercado (anti-dupe)
     *
     * @param request $req
     * @param responder $res
     */
    public function store(request $req, responder $res)
    {
        $req->check([
            'hex'   => 'required',
            'price' => 'required|numeric',
        ]);

        if ((int) $req->price < 1) {
            return $res->warning('Informe um preço válido.')->back();
        }

        // checagem: precisa estar deslogado
        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para anunciar!')->back();
        }

        $configMarket = config('app.plugins.market_items');
        $coin_name    = config('user.coins.' . $configMarket['coin'] . '.name');

        if ($req->price < $configMarket['price_min']) {
            return $res->warning("Valor mínimo do item é de {$configMarket['price_min']} {$coin_name}")->back();
        }

        $hex     = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', (string) $req->hex));
        $account = auth()->memb___id;

        if ($hex === '' || (strlen($hex) !== 20 && strlen($hex) !== 32)) {
            return $res->error('Hex do item inválido.')->back();
        }

        try {
            \DB::transaction(function () use ($hex, $req, $account) {

                // checagem (dentro da transaction): ainda deslogado?
                if (auth()->account_is_connected()) {
                    throw new \Exception('Conta logada no jogo detectada. Deslogue e tente novamente.');
                }

                $vault = new vault_service();
                $vault->initialize($account);
                $vault->lock_warehouse();

                // Já existe anúncio com este hex? (evita reanunciar o mesmo)
                $alreadyListed = market_item::query()
                    ->where('username', $account)
                    ->where('item_hex', $hex)
                    ->lock_for_update()
                    ->exists();

                if ($alreadyListed) {
                    throw new \Exception('Este item já está anunciado no mercado.');
                }

                // Conta ocorrências no baú ANTES
                $countBefore = $vault->count_item_hex($hex);

                if ($countBefore < 1) {
                    throw new \Exception('Item não encontrado no seu baú. Atualize a página e tente novamente.');
                }

                $shopItem = $vault->find_shop_item_by_vault_hex($hex);

                if (!$shopItem) {
                    throw new \Exception('Não foi possível reconhecer este item no banco de dados do shopping.');
                }

                $described  = item_presenter::describe($hex, $shopItem, false);
                $denyReason = market_item_sell_policy::deny_reason((array) ($described['details'] ?? []));

                if ($denyReason !== null) {
                    throw new \Exception($denyReason);
                }

                // Remove o item do baú
                if (!$vault->remove_item_safe($hex)) {
                    throw new \Exception('Não foi possível remover o item do baú.');
                }

                // Conta ocorrências DEPOIS (deve ter diminuído exatamente 1)
                $countAfter = $vault->count_item_hex($hex);

                if ($countAfter !== ($countBefore - 1)) {
                    throw new \Exception('Falha de segurança anti-dupe: quantidade inconsistente no baú.');
                }

                // checagem: ainda deslogado após manipular o baú
                if (auth()->account_is_connected()) {
                    throw new \Exception('Conta logou durante o anúncio. Operação cancelada por segurança.');
                }

                auth()->market_items()->create([
                    'item_proto_id' => $shopItem->id ?? null,
                    'item_hex'      => $hex,
                    'price'         => (int) $req->price,
                ]);
            });

            return $res->success('Item anunciado com sucesso!')->back('plugins.market.item.ads');
        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }

    /**
     * Cancela anúncio e devolve o item ao baú.
     * Cópia do fluxo da COMPRA (web_handler::buy): item_hex é TEXTO → add_item → save.
     */
    public function remove_ads(request $req, responder $res)
    {
        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para continuar!')->back();
        }

        try {
            \DB::transaction(function () use ($req) {
                if (auth()->account_is_connected()) {
                    throw new \Exception('Conta logada no jogo detectada. Deslogue e tente novamente.');
                }

                $ad = auth()->market_items()->with('proto')->where('id', $req->id)->lock_for_update()->first();

                if (!$ad) {
                    throw new \Exception('Não encontramos esse anúncio. Ele pode ter sido vendido recentemente.');
                }

                if (!$ad->proto) {
                    throw new \Exception('Este anúncio está com o item inválido no shopping. Contate o suporte.');
                }

                $account = auth()->memb___id;

                $vault = new vault_service();
                $vault->initialize($account);
                $vault->lock_warehouse();

                if (auth()->account_is_connected()) {
                    throw new \Exception('Conta logou durante a operação. Cancelado por segurança.');
                }

                // Igual buy: texto puro do market (varchar), SEM bin2hex
                $itemHex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', (string) $ad->item_hex) ?? '');

                if ($itemHex === '' || !in_array(strlen($itemHex), [20, 32], true)) {
                    throw new \Exception('Hex do item no anúncio está corrompido.');
                }

                $sizeFromHex = $vault->find_shop_item_by_vault_hex($itemHex);
                $width       = max(1, (int) ($sizeFromHex?->x ?? $ad->proto->x ?? 1));
                $height      = max(1, (int) ($sizeFromHex?->y ?? $ad->proto->y ?? 1));

                if (!$vault->add_item($itemHex, $width, $height)) {
                    throw new \Exception('Não foi possível devolver o item. Verifique se há espaço no seu baú.');
                }

                $vault->save();

                if (!$vault->has_item_hex($itemHex)) {
                    throw new \Exception('Falha ao confirmar a devolução do item no baú.');
                }

                $ad->delete();
            });

            return $res->success('Anúncio removido e item devolvido ao baú!')->back();
        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }
}
