<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\streamer\handlers\admin\streamer_handler;
use MUCRM\modules\streamer\handlers\user\streamer_panel_handler;

uri::group(['prefix' => 'admin/streamers', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', streamer_handler::class)
        ->name('admin.streamers');
    uri::get('/create', [streamer_handler::class, 'create'])
        ->name('admin.streamers.create');
    uri::post('/store', [streamer_handler::class, 'store'])
        ->name('admin.streamers.store');
    uri::get('/edit/{streamer:id}', [streamer_handler::class, 'edit'])
        ->name('admin.streamers.edit');
    uri::put('/update/{streamer:id}', [streamer_handler::class, 'update'])
        ->name('admin.streamers.update');
    uri::patch('/toggle/{streamer:id}', [streamer_handler::class, 'toggle'])
        ->name('admin.streamers.toggle');
    uri::patch('/regenerate-token/{streamer:id}', [streamer_handler::class, 'regenerate_token'])
        ->name('admin.streamers.regenerate_token');
    uri::post('/withdrawal/{streamer:id}', [streamer_handler::class, 'store_withdrawal'])
        ->name('admin.streamers.withdrawal');
});

uri::group(['prefix' => 'user/streamer', 'middleware' => [user_auth::class]], function () {
    uri::get('/', streamer_panel_handler::class)
        ->name('user.streamer.panel');
});
