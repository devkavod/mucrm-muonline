<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\donate\handlers\admin\donation_promotion_handler;
use MUCRM\modules\donate\handlers\admin\promotion_item_handler;
use MUCRM\modules\donate\handlers\donate_handler;
use MUCRM\shared\services\{infinite_pay_service, mercado_pago_service};

uri::get("/donate", [donate_handler::class, "index"])
    ->name("plugin.donate");

uri::group(['middleware' => ['auth:user']], function () {
    uri::post("/donate/store", [donate_handler::class, "store"])
    ->name("plugin.donate.store");
});

uri::post("/webhook/mercado_pago", [mercado_pago_service::class, "handle_webhook"])
    ->name("plugin.donate.webhook")
    ->without_csrf();

uri::post("/webhook/infinitepay", [infinite_pay_service::class, "handle_webhook"])
    ->name("plugin.donate.infinitepay.webhook")
    ->without_csrf();

uri::get("/pagamento/infinitepay/retorno", [infinite_pay_service::class, "handle_return"])
    ->name("plugin.donate.infinitepay.return")
    ->without_csrf();

uri::group(['prefix' => 'admin/donate/promotions', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', donation_promotion_handler::class)
        ->name('admin.donate.promotions');
    uri::get('/create', [donation_promotion_handler::class, 'create'])
        ->name('admin.donate.promotions.create');
    uri::post('/store', [donation_promotion_handler::class, 'store'])
        ->name('admin.donate.promotions.store');
    uri::get('/edit/{promotion:id}', [donation_promotion_handler::class, 'edit'])
        ->name('admin.donate.promotions.edit');
    uri::put('/update/{promotion:id}', [donation_promotion_handler::class, 'update'])
        ->name('admin.donate.promotions.update');
    uri::delete('/delete/{promotion:id}', [donation_promotion_handler::class, 'delete'])
        ->name('admin.donate.promotions.delete');
    uri::patch('/toggle/{promotion:id}', [donation_promotion_handler::class, 'toggle'])
        ->name('admin.donate.promotions.toggle');
    uri::patch('/toggle-global', [donation_promotion_handler::class, 'toggle_global'])
        ->name('admin.donate.promotions.toggle_global');
    uri::post('/{promotion:id}/items', [promotion_item_handler::class, 'store'])
        ->name('admin.donate.promotions.items.store');
    uri::delete('/{promotion:id}/items/{item:id}', [promotion_item_handler::class, 'delete'])
        ->name('admin.donate.promotions.items.delete');
});
