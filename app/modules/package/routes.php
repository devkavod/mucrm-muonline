<?php

use MUCRM\engine\support\facades\router;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\package\handlers\admin\package_handler;
use MUCRM\modules\package\handlers\web\home_handler;

router::group(['prefix' => 'admin/packages', 'middleware' => [admin_auth::class]], function () {
    router::get("/", package_handler::class)
    ->name("admin.packages");
    router::get("/create", [package_handler::class, 'create'])
    ->name("admin.packages.create");
    router::get("/edit/{package:id}", [package_handler::class, 'edit'])
    ->name("admin.packages.edit");
    router::post("/store", [package_handler::class, 'store'])
    ->name("admin.packages.store");
    router::put("/update/{package:id}", [package_handler::class, 'update'])
    ->name("admin.packages.update");
    router::delete("/delete/{package:id}", [package_handler::class, 'delete'])
    ->name("admin.packages.delete");
    router::patch("/toggle_active/{package:id}", [package_handler::class, 'toggleActive'])
    ->name("admin.packages.toggle_active");
    router::patch("/toggle_active_plugin", [package_handler::class, 'toggleActivePlugin'])
    ->name("admin.packages.toggle_active.plugin");
});

router::get("/packages", home_handler::class)
    ->name("plugins.packages");

router::group(["prefix" => "package", 'middleware' => [user_auth::class]], function () {
    router::post("/buy/{package:id}", [home_handler::class, 'buy'])
    ->name("plugins.packages.buy");
});
