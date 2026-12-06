<?php

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\http\web\{request, response};
use MUCRM\engine\template\view;

/**
 * Legado: não está ligado a nenhuma rota e a view que usa (modules/account/views/home.mucrm.php)
 * não existe.
 *
 * O painel do jogador é o info_handler (GET /user).
 */
final class account_handler
{
    public function home(request $req, response $res): string
    {
        layout('app', ['title' => 'Painel da Conta']);

        return view::render(app_path('modules/account/views/home.mucrm.php'), [
            'logged' => logged(),
            'user'   => account(),
        ]);
    }
}
