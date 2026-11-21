<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\workshop\handlers\admin\workshop_handler as admin_workshop_handler;
use MUCRM\modules\workshop\handlers\user\workshop_handler as user_workshop_handler;

uri::group(['prefix' => 'admin/workshop', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', [admin_workshop_handler::class, 'index'])->name('admin.workshop');
    uri::post('/update', [admin_workshop_handler::class, 'update'])->name('admin.workshop.update');
    uri::patch('/toggle', [admin_workshop_handler::class, 'toggle_plugin'])->name('admin.workshop.toggle');
});

uri::group(['prefix' => 'user/workshop', 'middleware' => [user_auth::class]], function () {
    uri::get('/', [user_workshop_handler::class, 'index'])->name('plugins.workshop.index');
    uri::post('/inspect', [user_workshop_handler::class, 'inspect'])->name('plugins.workshop.inspect');
    uri::post('/upgrade', [user_workshop_handler::class, 'upgrade'])->name('plugins.workshop.upgrade');
});
