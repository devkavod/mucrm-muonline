<?php

use MUCRM\engine\support\facades\router;
use MUCRM\market\handlers\character\{user_handler, web_handler};
use MUCRM\market\handlers\item\{
    user_handler as item_user_handler,
    web_handler as item_web_handler
};

// Mercado de Personagens
router::get("/market/characters", [web_handler::class, 'index'])->name('plugins.market.character');
router::post("/market/character/{id}", [web_handler::class, 'buy'])->name('plugins.market.character.buy');

// Mercado de Itens
router::get("/market/items", [item_web_handler::class, 'index'])->name('plugins.market.item');
router::get("/market/item/{id}/tooltip", [item_web_handler::class, 'tooltip'])->name('plugins.market.item.tooltip');
router::post("/market/item/{id}", [item_web_handler::class, 'buy'])->name('plugins.market.item.buy');

router::group(['prefix' => 'user', 'middleware' => ['user']], function () {
    // Personagens
    router::get("/market/characters", [user_handler::class, 'index'])->name('plugins.market.character.index');
    router::post("/market/characters", [user_handler::class, 'store'])->name('plugins.market.character.store');
    router::get("/market/character/ads", [user_handler::class, 'ads']) ->name('plugins.market.character.ads');
    router::delete("/market/character/ads/{id}", [user_handler::class, 'removeAds'])->name('plugins.market.character.delete');

    // Itens
    router::get("/market/items", [item_user_handler::class, 'index']) ->name('plugins.market.item.index');
    router::get("/market/items/tooltip", [item_user_handler::class, 'tooltip'])->name('plugins.market.item.vault-tooltip');
    router::post("/market/items", [item_user_handler::class, 'store'])->name('plugins.market.item.store');
    router::get("/market/item/ads", [item_user_handler::class, 'ads'])->name('plugins.market.item.ads');
    router::delete("/market/item/ads/{id}", [item_user_handler::class, 'removeAds'])->name('plugins.market.item.delete');
});
