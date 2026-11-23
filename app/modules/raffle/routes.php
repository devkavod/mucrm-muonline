<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\raffle\handlers\admin\raffle_handler;
use MUCRM\modules\raffle\handlers\web\home_handler;

uri::get('/sorteios', home_handler::class)
    ->name('plugins.raffles');

uri::group(['prefix' => 'admin/raffles', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', raffle_handler::class)
        ->name('admin.raffles');
    uri::get('/create', [raffle_handler::class, 'create'])
        ->name('admin.raffles.create');
    uri::post('/store', [raffle_handler::class, 'store'])
        ->name('admin.raffles.store');
    uri::get('/show/{raffle:id}', [raffle_handler::class, 'show'])
        ->name('admin.raffles.show');
    uri::get('/edit/{raffle:id}', [raffle_handler::class, 'edit'])
        ->name('admin.raffles.edit');
    uri::put('/update/{raffle:id}', [raffle_handler::class, 'update'])
        ->name('admin.raffles.update');
    uri::delete('/delete/{raffle:id}', [raffle_handler::class, 'delete'])
        ->name('admin.raffles.delete');
    uri::post('/execute/{raffle:id}', [raffle_handler::class, 'execute'])
        ->name('admin.raffles.execute');
});
