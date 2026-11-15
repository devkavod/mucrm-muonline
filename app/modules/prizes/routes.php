<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\prizes\handlers\admin\prize_handler as admin_prize_handler;
use MUCRM\modules\prizes\handlers\user\prize_handler as user_prize_handler;

uri::group(['prefix' => 'admin/prizes', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', admin_prize_handler::class)->name('admin.prizes');
});

uri::group(['prefix' => 'prizes', 'middleware' => [user_auth::class]], function () {
    uri::get('/', user_prize_handler::class)->name('plugins.prizes');
    uri::post('/{prize:id}/claim', [user_prize_handler::class, 'claim'])->name('plugins.prizes.claim');
});
