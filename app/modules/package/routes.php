<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\package\handlers\admin\package_handler;
use MUCRM\modules\package\handlers\web\home_handler;

uri::group(['prefix' => 'admin/packages', 'middleware' => [admin_auth::class]], function () {
    uri::get("/", package_handler::class)
    ->name("admin.packages");
    uri::get("/create", [package_handler::class, 'create'])
    ->name("admin.packages.create");
    uri::get("/edit/{package:id}", [package_handler::class, 'edit'])
    ->name("admin.packages.edit");
    uri::post("/store", [package_handler::class, 'store'])
    ->name("admin.packages.store");
    uri::put("/update/{package:id}", [package_handler::class, 'update'])
    ->name("admin.packages.update");
    uri::delete("/delete/{package:id}", [package_handler::class, 'delete'])
    ->name("admin.packages.delete");
    uri::patch("/toggle_active/{package:id}", [package_handler::class, 'toggle_active'])
    ->name("admin.packages.toggle_active");
    uri::patch("/toggle_active_plugin", [package_handler::class, 'toggle_activePlugin'])
    ->name("admin.packages.toggle_active.plugin");
});

uri::get("/packages", home_handler::class)
    ->name("plugins.packages");

uri::group(["prefix" => "package", 'middleware' => [user_auth::class]], function () {
    uri::post("/buy/{package:id}", [home_handler::class, 'buy'])
    ->name("plugins.packages.buy");
});
