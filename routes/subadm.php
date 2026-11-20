<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\subadm\{auth_handler, account_handler};
use MUCRM\http\middlewares\subadm_auth;

uri::get('/painel-subadm', auth_handler::class)->name("subadmin.auth");
uri::post('/painel-subadm/login', [auth_handler::class, 'auth'])->name("subadmin.auth.login");

uri::group([
    'prefix' => 'painel-subadm',
    'middleware' => [subadm_auth::class]
], function () {
    uri::get('/dashboard', fn() => view("panels.subadm.dashboard", "panels.subadm._layouts.app"))
        ->name("subadmin.dashboard");
        
    // Rotas de edição de conta
    uri::get('/contas-de-players', account_handler::class)->name("subadmin.accounts");
    uri::get('/atualizar-conta/{user}', [account_handler::class, 'edit'])->name("subadmin.account.update");
    uri::put('/atualizar-conta/moedas', [account_handler::class, 'update'])->name('subadmin.account.update.coin');
    uri::patch('/atualizar-conta/{user}/toggle_ban', [account_handler::class, 'toggle_ban'])->name('subadmin.account.toggle_ban');
});