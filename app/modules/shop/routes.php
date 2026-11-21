<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\modules\shop\handlers\admin\{
    category_handler,
    item_handler,
    manage_items_handler,
    shop_handler as admin_shop_handler,
};
use MUCRM\modules\shop\handlers\admin\combo\{
    category_handler as combo_category_handler,
    category_package_handler as combo_category_package_handler,
    item_handler as combo_item_handler,
    shop_handler as combo_shop_handler,
};
use MUCRM\modules\shop\handlers\{combo_handler, unique_handler, web_handler};

uri::get("/shoppings", [web_handler::class, "index"])
    ->name("shoppings");

uri::get("/shopping/combo/{category:string}", [combo_handler::class, "category"])
    ->name("shoppings.combo.category");
uri::get("/shopping/combo/{category:string}/{subcategory:string}", [combo_handler::class, "subcategory"])
    ->name("shoppings.combo.category.subcategory");

uri::get("/shopping/{category:string}", [unique_handler::class, "category"])
    ->name("shoppings.category");
uri::get("/shopping/{category:string}/{subcategory:string}", [unique_handler::class, "subcategory"])
    ->name("shoppings.category.subcategory");

uri::group(['middleware' => [user_auth::class]], function () {
    uri::get("/shopping/{category:string}/{subcategory:string}/{item:string}", [unique_handler::class, "show_item"])
        ->name("shoppings.category.subcategory.show_item");
    uri::post("/shopping/{category:string}/{subcategory:string}/{item:string}", [unique_handler::class, "buy"])
        ->name("buy.item");

    uri::post("/shopping/combo/{category:string}/{subcategory:string}/{item:string}", [combo_handler::class, "buy"])
        ->name("combo.buy.item");
});

uri::group(['prefix' => 'admin', 'middleware' => [admin_auth::class]], function () {
    uri::post("/shoppings/add/items", [admin_shop_handler::class, "itemTxT"])
        ->name("admin.shoppings.add.items");
    uri::put("/shoppings/sockets", [admin_shop_handler::class, "update_sockets"])
        ->name("admin.shoppings.sockets");

    uri::get("/shoppings", [admin_shop_handler::class, "index"])
        ->name("admin.shoppings");

    uri::get("/shoppings/items", [manage_items_handler::class, "index"])
        ->name("admin.shoppings.items");
    uri::get("/shoppings/items/create", [manage_items_handler::class, "create"])
        ->name("admin.shoppings.items.create");
    uri::post("/shoppings/items/store", [manage_items_handler::class, "store"])
        ->name("admin.shoppings.items.store");
    uri::get("/shoppings/items/edit/{item}", [manage_items_handler::class, "edit"])
        ->name("admin.shoppings.items.edit");
    uri::put("/shoppings/items/update/{item}", [manage_items_handler::class, "update"])
        ->name("admin.shoppings.item.update");
    uri::patch("/shoppings/items/release_marketing/{item}", [manage_items_handler::class, "release_in_market"])
        ->name("admin.shoppings.item.release_marketing");
    uri::patch("/shoppings/items/release_workshop/{item}", [manage_items_handler::class, "release_in_workshop"])
        ->name("admin.shoppings.item.release_workshop");
    uri::delete("/shoppings/items/delete/{item}", [manage_items_handler::class, "delete"])
        ->name("admin.shoppings.item.delete");

    uri::get("/shoppings/create", [admin_shop_handler::class, "create"])
        ->name("admin.shoppings.create");
    uri::post("/shoppings/store", [admin_shop_handler::class, "store"])
        ->name("admin.shoppings.store");
    uri::get("/shoppings/edit/{shopping}", [admin_shop_handler::class, "edit"])
        ->name("admin.shoppings.edit");
    uri::put("/shoppings/update/{shopping}", [admin_shop_handler::class, "update"])
        ->name("admin.shoppings.update");
    uri::delete("/shoppings/delete/{shopping}", [admin_shop_handler::class, "delete"])
        ->name("admin.shoppings.delete");
    uri::put("/shoppings/toggle-active/{shopping}", [admin_shop_handler::class, "toggle_active"])
        ->name("admin.shoppings.toggle_active");

    uri::get("/shopping/{shopping}/categories", [category_handler::class, "index"])
        ->name("admin.shoppings.categories");
    uri::get("/shopping/{shopping}/categories/create", [category_handler::class, "create"])
        ->name("admin.shoppings.categories.create");
    uri::post("/shopping/{shopping}/categories/store", [category_handler::class, "store"])
        ->name("admin.shoppings.categories.store");
    uri::get("/shopping/{shopping}/categories/edit/{category}", [category_handler::class, "edit"])
        ->name("admin.shoppings.categories.edit");
    uri::put("/shopping/{shopping}/categories/update/{category}", [category_handler::class, "update"])
        ->name("admin.shoppings.categories.update");
    uri::delete("/shopping/categories/delete/{category}", [category_handler::class, "delete"])
        ->name("admin.shoppings.categories.delete");
    uri::put("/shopping/categories/toggle-active/{category}", [category_handler::class, "toggle_active"])
        ->name("admin.shoppings.categories.toggle_active");
    uri::post("/shopping/categories/reorder/{shopping}", [category_handler::class, "reorder"])
        ->name("admin.shoppings.categories.reorder");

    uri::get("/shopping/categories/{category}/items", [item_handler::class, "index"])
        ->name("admin.shoppings.categories.items");
    uri::get("/shopping/categories/{category}/items/all", [item_handler::class, "items"])
        ->name("admin.shoppings.items.all");
    uri::post("/shopping/categories/{category}/items/add", [item_handler::class, "add_item"])
        ->name("admin.shoppings.categories.items.add");
    uri::put("/shopping/categories/items/{item}/update", [item_handler::class, "update"])
        ->name("admin.shoppings.items.update");
    uri::delete("/shopping/categories/items/{offer}/delete", [item_handler::class, "delete"])
        ->name("admin.shoppings.items.delete");

    // Shoping Kit

    uri::get("/shopping/combo", [combo_shop_handler::class, "index"])
        ->name("admin.shoppings.combo.index");
    uri::get("/shopping/combo/create", [combo_shop_handler::class, "create"])
        ->name("admin.shoppings.combo.create");
    uri::post("/shopping/combo/store", [combo_shop_handler::class, "store"])
        ->name("admin.shoppings.combo.store");
    uri::get("/shopping/combo/edit/{shopping}", [combo_shop_handler::class, "edit"])
        ->name("admin.shoppings.combo.edit");
    uri::put("/shopping/combo/update/{shopping}", [combo_shop_handler::class, "update"])
        ->name("admin.shoppings.combo.update");
    uri::delete("/shopping/combo/delete/{shopping}", [combo_shop_handler::class, "delete"])
        ->name("admin.shoppings.combo.delete");
    uri::put("/shopping/combo/toggle-active/{shopping}", [combo_shop_handler::class, "toggle_active"])
        ->name("admin.shoppings.combo.toggle_active");

    uri::get("/shopping/combo/{shopping}/categories", [combo_category_handler::class, "index"])
        ->name("admin.shoppings.combo.categories");
    uri::get("/shopping/combo/{shopping}/categories/create", [combo_category_handler::class, "create"])
        ->name("admin.shoppings.combo.categories.create");
    uri::post("/shopping/combo/{shopping}/categories/store", [combo_category_handler::class, "store"])
        ->name("admin.shoppings.combo.categories.store");
    uri::get("/shopping/combo/{shopping}/categories/edit/{category}", [combo_category_handler::class, "edit"])
        ->name("admin.shoppings.combo.categories.edit");
    uri::put("/shopping/combo/{shopping}/categories/update/{category}", [combo_category_handler::class, "update"])
        ->name("admin.shoppings.combo.categories.update");
    uri::delete("/shopping/combo/categories/delete/{category}", [combo_category_handler::class, "delete"])
        ->name("admin.shoppings.combo.categories.delete");
    uri::put("/shopping/combo/categories/toggle-active/{category}", [combo_category_handler::class, "toggle_active"])
        ->name("admin.shoppings.combo.categories.toggle_active");
    uri::post("/shopping/combo/categories/reorder/{shopping}", [combo_category_handler::class, "reorder"])
        ->name("admin.shoppings.combo.categories.reorder");

    uri::get("/shopping/combo/packages/{category}", [combo_category_package_handler::class, "index"])
        ->name("admin.shoppings.combo.packages");
    uri::get("/shopping/combo/packages/{category}/create", [combo_category_package_handler::class, "create"])
        ->name("admin.shoppings.combo.packages.create");
    uri::post("/shopping/combo/packages/{category}/store", [combo_category_package_handler::class, "store"])
        ->name("admin.shoppings.combo.packages.store");
    uri::get("/shopping/combo/packages/{category}/edit/{package}", [combo_category_package_handler::class, "edit"])
        ->name("admin.shoppings.combo.packages.edit");
    uri::put("/shopping/combo/packages/{category}/update/{package}", [combo_category_package_handler::class, "update"])
        ->name("admin.shoppings.combo.packages.update");
    uri::delete("/shopping/combo/packages/delete/{package}", [combo_category_package_handler::class, "delete"])
        ->name("admin.shoppings.combo.packages.delete");
    uri::put("/shopping/combo/packages/toggle-active/{package}", [combo_category_package_handler::class, "toggle_active"])
        ->name("admin.shoppings.combo.packages.toggle_active");

    uri::get("/shopping/combo/packages/{package}/items", [combo_item_handler::class, "index"])
        ->name("admin.shoppings.combo.packages.items");
    uri::get("/shopping/combo/packages/{package}/items/all", [combo_item_handler::class, "items"])
        ->name("admin.shoppings.combo.packages.items.all");
    uri::post("/shopping/combo/packages/{package}/items/add", [combo_item_handler::class, "add_item"])
        ->name("admin.shoppings.combo.packages.items.add");
    uri::put("/shopping/combo/packages/items/{item}/update", [combo_item_handler::class, "update"])
        ->name("admin.shoppings.combo.packages.items.update");
    uri::delete("/shopping/combo/packages/items/{item}/delete", [combo_item_handler::class, "delete"])
        ->name("admin.shoppings.combo.packages.items.delete");
});
