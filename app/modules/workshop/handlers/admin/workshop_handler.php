<?php

namespace MUCRM\modules\workshop\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\engine\support\config\config_write;
use MUCRM\http\handler;
use MUCRM\modules\workshop\support\workshop_settings;

/**
 * Workshop no painel admin (/admin/workshop): o que pode ser melhorado nos itens, quanto custa e em
 * qual moeda.
 *
 * Config em app.plugins.workshop (active, coin, max_level, max_excellent e attrs: level, option,
 * luck, skill, excellent, ancient, harmony, socket, item_380).
 */
class workshop_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    /** GET /admin/workshop: configurações atuais. */
    public function index(request $req, responder $res)
    {
        $settings = workshop_settings::all();
        $coins    = [];

        foreach (config('user.coins') ?? [] as $i => $coin) {
            $coins[$i] = $coin['name'] ?? ('Moeda #' . $i);
        }

        return $this->view('workshop.admin.index', [
            'settings' => $settings,
            'coins'    => $coins,
            'attrs'    => workshop_settings::ATTRS,
        ])->title('Workshop');
    }

    /** POST /admin/workshop/update: grava moeda, limites e preço/ativo de cada melhoria. */
    public function update(request $req, responder $res)
    {
        $attrs = [];

        foreach (workshop_settings::ATTRS as $key => $label) {
            $attrs[$key] = [
                'enabled' => $req->input("attr_{$key}_enabled") === '1',
                'price'   => max(0, (int) $req->input("attr_{$key}_price", 0)),
            ];
        }

        config_write::set_many([
            'app.plugins.workshop.active'        => $req->input('active') === '1',
            'app.plugins.workshop.coin'          => (int) $req->input('coin', 0),
            'app.plugins.workshop.max_level'     => max(0, min(15, (int) $req->input('max_level', 15))),
            'app.plugins.workshop.max_excellent' => max(0, min(6, (int) $req->input('max_excellent', 6))),
            'app.plugins.workshop.attrs'         => $attrs,
        ]);

        return $res->success('Configurações do Workshop salvas.')->to('admin.workshop');
    }

    /** PATCH /admin/workshop/toggle: liga/desliga o workshop. */
    public function toggle_plugin(request $req, responder $res)
    {
        $current = workshop_settings::is_active();
        config_write::set('app.plugins.workshop.active', !$current);

        return $res->success($current ? 'Workshop desativado.' : 'Workshop ativado.')->back();
    }
}
