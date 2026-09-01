<?php

use MUCRM\engine\support\facades\router;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\shop_guardian\handlers\admin\{item_handler, package_handler};
use MUCRM\modules\shop_guardian\handlers\web_handler;

// authorize_plugin('guardian_gift', [
//     'title' => "Plugin Indisponível",
//     'message' => "Plugin guardião não pertence a sua licença."
// ]);

router::get("/shop/guardian", web_handler::class)
    ->name("guardian.packages.index");
router::group(['middleware' => [user_auth::class]], function () {
    router::post("/pacotes/{item:id}/buy", [web_handler::class, 'buy'])
    ->name("guardian.packages.buy");
});

router::group(['prefix' => 'admin', 'middleware' => [admin_auth::class]], function () {
    router::get("/guardian/packages", package_handler::class)
    ->name("admin.guardian.packages");
    router::get("/guardian/package/create", [package_handler::class, 'create'])
    ->name("admin.guardian.package.create");
    router::post("/guardian/package/store", [package_handler::class, 'store'])
    ->name("admin.guardian.package.store");
    router::get("/guardian/package/{package:id}/edit", [package_handler::class, 'edit'])
    ->name("admin.guardian.package.edit");
    router::put("/guardian/package/{package:id}", [package_handler::class, 'update'])
    ->name("admin.guardian.package.update");
    router::patch("/guardian/package/{package:id}", [package_handler::class, 'toggleActive'])
    ->name("admin.guardian.package.toggle_active");
    router::delete("/guardian/package/{package:id}", [package_handler::class, 'delete'])
    ->name("admin.guardian.package.delete");

    router::get("/guardian/{package:id}/items", item_handler::class)
    ->name("admin.guardian.package.items");
    router::post("/guardian/{package:id}/items/store", [item_handler::class, 'store'])
    ->name("admin.guardian.package.item.store");
    router::delete("/guardian/items/{item:id}", [item_handler::class, 'delete'])
    ->name("admin.guardian.package.items.delete");
});
