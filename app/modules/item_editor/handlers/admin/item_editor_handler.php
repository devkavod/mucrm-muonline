<?php

namespace MUCRM\modules\item_editor\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\item_editor\support\item_editor_service;

/**
 * Editor de baú no painel admin (/admin/item-editor): procura uma conta, vê o baú e adiciona ou
 * remove itens.
 *
 * A conta precisa estar offline para editar. Toda alteração fica registrada (item_editor_log).
 */
class item_editor_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    /** GET /admin/item-editor: tela do editor; com ?account= já abre o baú da conta. */
    public function __invoke(request $req)
    {
        $account = trim((string) ($req->account ?? ''));
        $payload = [
            'shopItems'       => item_editor_service::catalog_items(),
            'categories'      => config('webshop.categories_items', []),
            'selectedAccount' => null,
            'vaultData'       => null,
            'logs'            => [],
            'searchResults'   => [],
            'searchTerm'      => trim((string) ($req->q ?? '')),
        ];

        if ($payload['searchTerm'] !== '') {
            $payload['searchResults'] = item_editor_service::search($payload['searchTerm']);
        }

        if ($account !== '') {
            try {
                $loaded = item_editor_service::load_vault($account);
                $payload['selectedAccount'] = $account;
                $payload['vaultData'] = $loaded;
                $payload['logs'] = item_editor_service::recent_logs($account);
            } catch (\Throwable $e) {
                request()->with('error', $e->getMessage());
            }
        }

        return $this->view('item_editor.admin.index', $payload)->title('Editor de Itens');
    }

    /** GET /admin/item-editor/search: busca contas por login ou nome de personagem (JSON). */
    public function search(request $req, responder $res)
    {
        $term = trim((string) ($req->q ?? ''));

        return $res->json([
            'results' => item_editor_service::search($term),
        ]);
    }

    /** GET /admin/item-editor/options: opções disponíveis do item da loja escolhido (JSON). */
    public function options(request $req, responder $res)
    {
        try {
            $protoId = (int) ($req->proto_id ?? 0);
            return $res->json(item_editor_service::proto_options($protoId));
        } catch (\Throwable $e) {
            return $res->json(['error' => $e->getMessage()], 422);
        }
    }

    /** POST /admin/item-editor/add: gera o item e coloca no baú da conta (JSON). */
    public function add(request $req, responder $res)
    {
        try {
            $result = item_editor_service::add_item(
                (string) $req->account,
                (int) $req->item_proto_id,
                $req->all(),
                $this->adminName(),
                $req->character_name ?: null
            );

            return $res->json([
                'ok'      => true,
                'message' => 'Item adicionado ao baú.',
                'vault'   => $result['vault'],
                'hex'     => $result['hex'],
                'slot'    => $result['slot'],
            ]);
        } catch (\Throwable $e) {
            return $res->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    /** POST /admin/item-editor/delete: remove do baú o item com o hex informado (JSON). */
    public function delete(request $req, responder $res)
    {
        try {
            $result = item_editor_service::delete_item(
                (string) $req->account,
                (string) $req->hex,
                $this->adminName(),
                $req->character_name ?: null
            );

            return $res->json([
                'ok'      => true,
                'vault'   => $result['vault'],
                'message' => 'Item removido do baú.',
            ]);
        } catch (\Throwable $e) {
            return $res->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    private function adminName(): string
    {
        return (string) (config('app.admin.username') ?: 'admin');
    }
}
