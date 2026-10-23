<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\modules\market\handlers\character\{user_handler, web_handler};
use MUCRM\modules\market\handlers\item\{
    user_handler as item_user_handler,
    web_handler as item_web_handler
};

// Mercado de Personagens
uri::get("/market/characters", [web_handler::class, 'index'])->name('plugins.market.character');
uri::post("/market/character/{id}", [web_handler::class, 'buy'])->name('plugins.market.character.buy');

// Mercado de Itens
uri::get("/market/items", [item_web_handler::class, 'index'])->name('plugins.market.item');
uri::get("/market/item/{id}/tooltip", [item_web_handler::class, 'tooltip'])->name('plugins.market.item.tooltip');
uri::post("/market/item/{id}", [item_web_handler::class, 'buy'])->name('plugins.market.item.buy');

uri::group(['prefix' => 'user', 'middleware' => ['auth:user']], function () {
    // Personagens
    uri::get("/market/characters", [user_handler::class, 'index'])->name('plugins.market.character.index');
    uri::post("/market/characters", [user_handler::class, 'store'])->name('plugins.market.character.store');
    uri::get("/market/character/ads", [user_handler::class, 'ads']) ->name('plugins.market.character.ads');
    uri::delete("/market/character/ads/{id}", [user_handler::class, 'remove_ads'])->name('plugins.market.character.delete');

    // Itens
    uri::get("/market/items", [item_user_handler::class, 'index']) ->name('plugins.market.item.index');
    uri::get("/market/items/tooltip", [item_user_handler::class, 'tooltip'])->name('plugins.market.item.vault-tooltip');
    uri::post("/market/items", [item_user_handler::class, 'store'])->name('plugins.market.item.store');
    uri::get("/market/item/ads", [item_user_handler::class, 'ads'])->name('plugins.market.item.ads');
    uri::delete("/market/item/ads/{id}", [item_user_handler::class, 'remove_ads'])->name('plugins.market.item.delete');
});
