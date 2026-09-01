<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\user_auth;
use MUCRM\modules\donate\handlers\donate_handler;
use MUCRM\shared\services\vault\mercado_pago_service;

uri::get("/donate", [donate_handler::class, "index"])
    ->name("plugin.donate");

uri::group(['middleware' => [user_auth::class]], function () {
    uri::post("/donate/store", [donate_handler::class, "store"])
    ->name("plugin.donate.store");
});

uri::post("/webhook/mercado_pago", [mercado_pago_service::class, "handleWebhook"])
    ->name("plugin.donate.webhook")
    ->without_csrf();
