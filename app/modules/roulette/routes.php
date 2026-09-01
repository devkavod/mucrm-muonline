<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\roulette\handlers\admin\prize_handler;
use MUCRM\modules\roulette\handlers\web\home_handler;

uri::group(['prefix' => 'admin/roulette', 'middleware' => [admin_auth::class]], function () {
    uri::get("/", prize_handler::class)
        ->name("admin.roulette");
    uri::get("/create", [prize_handler::class, 'create'])
        ->name("admin.roulette.create");
    uri::get("/edit/{prize:id}", [prize_handler::class, 'edit'])
        ->name("admin.roulette.edit");
    uri::post("/store", [prize_handler::class, 'store'])
        ->name("admin.roulette.store");
    uri::put("/update/{prize:id}", [prize_handler::class, 'update'])
        ->name("admin.roulette.update");
    uri::delete("/delete/{prize:id}", [prize_handler::class, 'delete'])
        ->name("admin.roulette.delete");
    uri::patch("/toggle_active/{prize:id}", [prize_handler::class, 'toggle_active'])
        ->name("admin.roulette.toggle_active");
    uri::patch("/toggle_active_plugin", [prize_handler::class, 'toggle_activePlugin'])
        ->name("admin.roulette.toggle_active.plugin");
    uri::post("/settings", [prize_handler::class, 'settings'])
        ->name("admin.roulette.settings");
});

uri::get("/roulette", home_handler::class)
    ->name("plugins.roulette");

uri::group(['prefix' => 'roulette', 'middleware' => [user_auth::class]], function () {
    uri::post("/spin", [home_handler::class, 'spin'])
        ->name("plugins.roulette.spin");
});
