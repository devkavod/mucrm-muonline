<?php

namespace MUCRM\modules\workshop\handlers\user;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\workshop\support\{workshop_settings, workshop_upgrade_service};
use MUCRM\shared\services\coins\coin_wallet_service;
use MUCRM\shared\services\vault\vault_service;

class workshop_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function __construct()
    {
        if (!workshop_settings::is_active()) {
            res()->back('user.panel');
        }
    }

    public function index(request $req, responder $res)
    {
        $settings = workshop_settings::all();
        $coinIdx  = $settings['coin'];
        $account  = auth();

        if ($account->account_is_connected()) {
            return $this->view('workshop.user.index', [
                'blocked'     => true,
                'vaultItems'  => [],
                'vaultLines'  => 15,
                'settings'    => $settings,
                'coinName'    => workshop_settings::coin_name(),
                'balance'     => 0,
                'inspectUrl'  => (string) to('plugins.workshop.inspect'),
                'upgradeUrl'  => (string) to('plugins.workshop.upgrade'),
            ])->title('Workshop');
        }

        $vault = new vault_service();
        $vault->initialize($account->memb___id);
        $processed = $vault->get_processed_vault();

        return $this->view('workshop.user.index', [
            'blocked'     => false,
            'vaultItems'  => $processed['map'],
            'vaultLines'  => $processed['lines'],
            'settings'    => $settings,
            'coinName'    => workshop_settings::coin_name(),
            'balance'     => coin_wallet_service::available_balance($account, $coinIdx),
            'inspectUrl'  => (string) to('plugins.workshop.inspect'),
            'upgradeUrl'  => (string) to('plugins.workshop.upgrade'),
        ])->title('Workshop');
    }

    public function inspect(request $req, responder $res)
    {
        if (auth()->account_is_connected()) {
            return $res->json(['ok' => false, 'message' => 'Deslogue a conta no jogo.'], 423);
        }

        try {
            $data = workshop_upgrade_service::inspect(
                (string) auth()->memb___id,
                (string) $req->input('hex', '')
            );

            return $res->json(['ok' => true, 'item' => $data]);
        } catch (\Throwable $e) {
            return $res->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function upgrade(request $req, responder $res)
    {
        if (auth()->account_is_connected()) {
            return $res->warning('Deslogue a conta no jogo para melhorar itens.')->back();
        }

        $hex = (string) $req->input('hex', '');
        $desired = [
            'level'      => $req->input('level'),
            'additional' => $req->input('additional'),
            'luck'       => $req->input('luck'),
            'skill'      => $req->input('skill'),
            'excellent'  => $req->input('excellent', []),
            'ancient'    => $req->input('ancient'),
            'harmony'    => $req->input('harmony'),
            'sockets'    => $req->input('sockets', []),
            'item_380'   => $req->input('item_380'),
        ];

        foreach ($desired as $k => $v) {
            if ($v === null || $v === '' || $v === []) {
                unset($desired[$k]);
            }
        }

        try {
            $account = auth();
            $quote   = \DB::transaction(function () use ($account, $hex, $desired) {
                return workshop_upgrade_service::apply($account, $hex, $desired);
            });

            return $res->success(
                'Item melhorado! Custo: ' . number_format($quote['price'], 0, ',', '.') . ' ' . workshop_settings::coin_name()
            )->to('plugins.workshop.index');
        } catch (\Throwable $e) {
            return $res->error($e->getMessage())->back();
        }
    }
}
