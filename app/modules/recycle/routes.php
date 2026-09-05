<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\recycle\handlers\admin\recycle_rule_handler;
use MUCRM\modules\recycle\handlers\user\recycle_handler;

uri::group(['prefix' => 'admin/recycle', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', recycle_rule_handler::class)
        ->name('admin.recycle.rules');
    uri::get('/create', [recycle_rule_handler::class, 'create'])
        ->name('admin.recycle.rules.create');
    uri::get('/edit/{rule:id}', [recycle_rule_handler::class, 'edit'])
        ->name('admin.recycle.rules.edit');
    uri::post('/store', [recycle_rule_handler::class, 'store'])
        ->name('admin.recycle.rules.store');
    uri::put('/update/{rule:id}', [recycle_rule_handler::class, 'update'])
        ->name('admin.recycle.rules.update');
    uri::delete('/delete/{rule:id}', [recycle_rule_handler::class, 'delete'])
        ->name('admin.recycle.rules.delete');
    uri::patch('/toggle/{rule:id}', [recycle_rule_handler::class, 'toggle_active'])
        ->name('admin.recycle.rules.toggle');
    uri::patch('/toggle-plugin', [recycle_rule_handler::class, 'toggle_active_plugin'])
        ->name('admin.recycle.toggle.plugin');
});

uri::group(['prefix' => 'user/recycle', 'middleware' => [user_auth::class]], function () {
    uri::get('/', [recycle_handler::class, 'index'])
        ->name('plugins.recycle.index');
    uri::post('/process', [recycle_handler::class, 'process'])
        ->name('plugins.recycle.process');
});
