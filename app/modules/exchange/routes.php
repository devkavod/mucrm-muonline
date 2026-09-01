<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\modules\exchange\handlers\coin_handler;

uri::group(['prefix' => 'user', 'middleware' => ['auth:user']], function () {
    uri::get("/exchange-coin", [coin_handler::class, 'index'])->name('plugins.coin.index');
    uri::post("/exchange-trade", [coin_handler::class, 'trade'])->name('plugins.coin.trade');
});
