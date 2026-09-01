<?php

use MUCRM\engine\support\facades\router;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\recycle\handlers\admin\recycle_rule_handler;
use MUCRM\modules\recycle\handlers\user\recycle_handler;

router::group(['prefix' => 'admin/recycle', 'middleware' => [admin_auth::class]], function () {
    router::get('/', recycle_rule_handler::class)
        ->name('admin.recycle.rules');
    router::get('/create', [recycle_rule_handler::class, 'create'])
        ->name('admin.recycle.rules.create');
    router::get('/edit/{rule:id}', [recycle_rule_handler::class, 'edit'])
        ->name('admin.recycle.rules.edit');
    router::post('/store', [recycle_rule_handler::class, 'store'])
        ->name('admin.recycle.rules.store');
    router::put('/update/{rule:id}', [recycle_rule_handler::class, 'update'])
        ->name('admin.recycle.rules.update');
    router::delete('/delete/{rule:id}', [recycle_rule_handler::class, 'delete'])
        ->name('admin.recycle.rules.delete');
    router::patch('/toggle/{rule:id}', [recycle_rule_handler::class, 'toggle_active'])
        ->name('admin.recycle.rules.toggle');
    router::patch('/toggle-plugin', [recycle_rule_handler::class, 'toggle_active_plugin'])
        ->name('admin.recycle.toggle.plugin');
});

router::group(['prefix' => 'recycle', 'middleware' => [user_auth::class]], function () {
    router::get('/', [recycle_handler::class, 'index'])
        ->name('plugins.recycle.index');
    router::post('/process', [recycle_handler::class, 'process'])
        ->name('plugins.recycle.process');
});
