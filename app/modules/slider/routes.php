<?php

use MUCRM\engine\support\facades\router;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\slider\handlers\admin\slider_handler;

router::group(['prefix' => 'admin/sliders', 'middleware' => [admin_auth::class]], function () {
    router::get("/", slider_handler::class)
    ->name("admin.sliders");
    router::get("/create", [slider_handler::class, 'create'])
    ->name("admin.sliders.create");
    router::get("/edit/{slider:id}", [slider_handler::class, 'edit'])
    ->name("admin.sliders.edit");
    router::put("/update/{slider:id}", [slider_handler::class, 'update'])
    ->name("admin.sliders.update");
    router::post("/store", [slider_handler::class, 'store'])
    ->name("admin.sliders.store");
    router::delete("/delete/{slider:id}", [slider_handler::class, 'delete'])
    ->name("admin.sliders.delete");
    router::put("/toggle_active/{slider:id}", [slider_handler::class, 'toggleActive'])
    ->name("admin.sliders.toggle_active");
    router::put("/update_config", [slider_handler::class, 'updateConfig'])
    ->name("admin.sliders.update_config");

});
