<?php

declare(strict_types = 1);

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\http\web\{request, response};
use MUCRM\engine\template\view;

/**
 * Handler do módulo Account — regras de negócio sem Controller tradicional.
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
