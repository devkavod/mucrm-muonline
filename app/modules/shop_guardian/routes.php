<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\modules\shop_guardian\handlers\admin\{item_handler, package_handler};
use MUCRM\modules\shop_guardian\handlers\web_handler;

// authorize_plugin('guardian_gift', [
//     'title' => "Plugin Indisponível",
//     'message' => "Plugin guardião não pertence a sua licença."
// ]);

uri::get("/shop/guardian", web_handler::class)
    ->name("guardian.packages.index");
uri::group(['middleware' => ['auth:user']], function () {
    uri::post("/pacotes/{item:id}/buy", [web_handler::class, 'buy'])
    ->name("guardian.packages.buy");
});

uri::group(['prefix' => 'admin', 'middleware' => ['auth:admin']], function () {
    uri::get("/guardian/packages", package_handler::class)
    ->name("admin.guardian.packages");
    uri::get("/guardian/package/create", [package_handler::class, 'create'])
    ->name("admin.guardian.package.create");
    uri::post("/guardian/package/store", [package_handler::class, 'store'])
    ->name("admin.guardian.package.store");
    uri::get("/guardian/package/{package:id}/edit", [package_handler::class, 'edit'])
    ->name("admin.guardian.package.edit");
    uri::put("/guardian/package/{package:id}", [package_handler::class, 'update'])
    ->name("admin.guardian.package.update");
    uri::patch("/guardian/package/{package:id}", [package_handler::class, 'toggle_active'])
    ->name("admin.guardian.package.toggle_active");
    uri::delete("/guardian/package/{package:id}", [package_handler::class, 'delete'])
    ->name("admin.guardian.package.delete");

    uri::get("/guardian/{package:id}/items", item_handler::class)
    ->name("admin.guardian.package.items");
    uri::post("/guardian/{package:id}/items/store", [item_handler::class, 'store'])
    ->name("admin.guardian.package.item.store");
    uri::delete("/guardian/items/{item:id}", [item_handler::class, 'delete'])
    ->name("admin.guardian.package.items.delete");
});
