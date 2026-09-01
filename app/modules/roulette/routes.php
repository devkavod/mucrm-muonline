<?php

use MUCRM\engine\support\facades\router;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\roulette\handlers\admin\prize_handler;
use MUCRM\modules\roulette\handlers\web\home_handler;

router::group(['prefix' => 'admin/roulette', 'middleware' => [admin_auth::class]], function () {
    router::get("/", prize_handler::class)
        ->name("admin.roulette");
    router::get("/create", [prize_handler::class, 'create'])
        ->name("admin.roulette.create");
    router::get("/edit/{prize:id}", [prize_handler::class, 'edit'])
        ->name("admin.roulette.edit");
    router::post("/store", [prize_handler::class, 'store'])
        ->name("admin.roulette.store");
    router::put("/update/{prize:id}", [prize_handler::class, 'update'])
        ->name("admin.roulette.update");
    router::delete("/delete/{prize:id}", [prize_handler::class, 'delete'])
        ->name("admin.roulette.delete");
    router::patch("/toggle_active/{prize:id}", [prize_handler::class, 'toggleActive'])
        ->name("admin.roulette.toggle_active");
    router::patch("/toggle_active_plugin", [prize_handler::class, 'toggleActivePlugin'])
        ->name("admin.roulette.toggle_active.plugin");
    router::post("/settings", [prize_handler::class, 'settings'])
        ->name("admin.roulette.settings");
});

router::get("/roulette", home_handler::class)
    ->name("plugins.roulette");

router::group(['prefix' => 'roulette', 'middleware' => [user_auth::class]], function () {
    router::post("/spin", [home_handler::class, 'spin'])
        ->name("plugins.roulette.spin");
});
