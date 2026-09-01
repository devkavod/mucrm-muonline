<?php

use MUCRM\engine\support\facades\router;
use MUCRM\http\middlewares\{admin_auth, user_auth};
use MUCRM\shop\handlers\admin\{
    category_handler,
    item_handler,
    manage_items_handler,
    shop_handler as admin_shop_handler,
};
use MUCRM\shop\handlers\admin\combo\{
    category_handler as combo_category_handler,
    category_package_handler as combo_category_package_handler,
    item_handler as combo_item_handler,
    shop_handler as combo_shop_handler,
};
use MUCRM\shop\handlers\{combo_handler, unique_handler, web_handler};

router::get("/shoppings", [web_handler::class, "index"])
    ->name("shoppings");

router::get("/shopping/combo/{category:string}", [combo_handler::class, "category"])
    ->name("shoppings.combo.category");
router::get("/shopping/combo/{category:string}/{subcategory:string}", [combo_handler::class, "subcategory"])
    ->name("shoppings.combo.category.subcategory");

router::get("/shopping/{category:string}", [unique_handler::class, "category"])
    ->name("shoppings.category");
router::get("/shopping/{category:string}/{subcategory:string}", [unique_handler::class, "subcategory"])
    ->name("shoppings.category.subcategory");

router::group(['middleware' => [user_auth::class]], function () {
    router::get("/shopping/{category:string}/{subcategory:string}/{item:string}", [unique_handler::class, "showItem"])
    ->name("shoppings.category.subcategory.showItem");
    router::post("/shopping/{category:string}/{subcategory:string}/{item:string}", [unique_handler::class, "buy"])
    ->name("buy.item");

    router::post("/shopping/combo/{category:string}/{subcategory:string}/{item:string}", [combo_handler::class, "buy"])
    ->name("combo.buy.item");
});

router::group(['prefix' => 'admin', 'middleware' => [admin_auth::class]], function () {
    router::post("/shoppings/add/items", [admin_shop_handler::class, "itemTxT"])
    ->name("admin.shoppings.add.items");
    router::put("/shoppings/sockets", [admin_shop_handler::class, "updateSockets"])
    ->name("admin.shoppings.sockets");

    router::get("/shoppings", [admin_shop_handler::class, "index"])
    ->name("admin.shoppings");

    router::get("/shoppings/items", [manage_items_handler::class, "index"])
    ->name("admin.shoppings.items");
    router::get("/shoppings/items/create", [manage_items_handler::class, "create"])
    ->name("admin.shoppings.items.create");
    router::post("/shoppings/items/store", [manage_items_handler::class, "store"])
    ->name("admin.shoppings.items.store");
    router::get("/shoppings/items/edit/{item}", [manage_items_handler::class, "edit"])
    ->name("admin.shoppings.items.edit");
    router::put("/shoppings/items/update/{item}", [manage_items_handler::class, "update"])
    ->name("admin.shoppings.item.update");
    router::patch("/shoppings/items/release_marketing/{item}", [manage_items_handler::class, "releaseInMarket"])
    ->name("admin.shoppings.item.release_marketing");
    router::delete("/shoppings/items/delete/{item}", [manage_items_handler::class, "delete"])
    ->name("admin.shoppings.item.delete");

    router::get("/shoppings/create", [admin_shop_handler::class, "create"])
    ->name("admin.shoppings.create");
    router::post("/shoppings/store", [admin_shop_handler::class, "store"])
    ->name("admin.shoppings.store");
    router::get("/shoppings/edit/{shopping}", [admin_shop_handler::class, "edit"])
    ->name("admin.shoppings.edit");
    router::put("/shoppings/update/{shopping}", [admin_shop_handler::class, "update"])
    ->name("admin.shoppings.update");
    router::delete("/shoppings/delete/{shopping}", [admin_shop_handler::class, "delete"])
    ->name("admin.shoppings.delete");
    router::put("/shoppings/toggle-active/{shopping}", [admin_shop_handler::class, "toggleActive"])
    ->name("admin.shoppings.toggle_active");

    router::get("/shopping/{shopping}/categories", [category_handler::class, "index"])
    ->name("admin.shoppings.categories");
    router::get("/shopping/{shopping}/categories/create", [category_handler::class, "create"])
    ->name("admin.shoppings.categories.create");
    router::post("/shopping/{shopping}/categories/store", [category_handler::class, "store"])
    ->name("admin.shoppings.categories.store");
    router::get("/shopping/{shopping}/categories/edit/{category}", [category_handler::class, "edit"])
    ->name("admin.shoppings.categories.edit");
    router::put("/shopping/{shopping}/categories/update/{category}", [category_handler::class, "update"])
    ->name("admin.shoppings.categories.update");
    router::delete("/shopping/categories/delete/{category}", [category_handler::class, "delete"])
    ->name("admin.shoppings.categories.delete");
    router::put("/shopping/categories/toggle-active/{category}", [category_handler::class, "toggleActive"])
    ->name("admin.shoppings.categories.toggle_active");
    router::post("/shopping/categories/reorder/{shopping}", [category_handler::class, "reorder"])
    ->name("admin.shoppings.categories.reorder");

    router::get("/shopping/categories/{category}/items", [item_handler::class, "index"])
    ->name("admin.shoppings.categories.items");
    router::get("/shopping/categories/{category}/items/all", [item_handler::class, "items"])
    ->name("admin.shoppings.items.all");
    router::post("/shopping/categories/{category}/items/add", [item_handler::class, "addItem"])
    ->name("admin.shoppings.categories.items.add");
    router::put("/shopping/categories/items/{item}/update", [item_handler::class, "update"])
    ->name("admin.shoppings.items.update");
    router::delete("/shopping/categories/items/{offer}/delete", [item_handler::class, "delete"])
    ->name("admin.shoppings.items.delete");

    // Shoping Kit

    router::get("/shopping/combo", [combo_shop_handler::class, "index"])
    ->name("admin.shoppings.combo.index");
    router::get("/shopping/combo/create", [combo_shop_handler::class, "create"])
    ->name("admin.shoppings.combo.create");
    router::post("/shopping/combo/store", [combo_shop_handler::class, "store"])
    ->name("admin.shoppings.combo.store");
    router::get("/shopping/combo/edit/{shopping}", [combo_shop_handler::class, "edit"])
    ->name("admin.shoppings.combo.edit");
    router::put("/shopping/combo/update/{shopping}", [combo_shop_handler::class, "update"])
    ->name("admin.shoppings.combo.update");
    router::delete("/shopping/combo/delete/{shopping}", [combo_shop_handler::class, "delete"])
    ->name("admin.shoppings.combo.delete");
    router::put("/shopping/combo/toggle-active/{shopping}", [combo_shop_handler::class, "toggleActive"])
    ->name("admin.shoppings.combo.toggle_active");

    router::get("/shopping/combo/{shopping}/categories", [combo_category_handler::class, "index"])
    ->name("admin.shoppings.combo.categories");
    router::get("/shopping/combo/{shopping}/categories/create", [combo_category_handler::class, "create"])
    ->name("admin.shoppings.combo.categories.create");
    router::post("/shopping/combo/{shopping}/categories/store", [combo_category_handler::class, "store"])
    ->name("admin.shoppings.combo.categories.store");
    router::get("/shopping/combo/{shopping}/categories/edit/{category}", [combo_category_handler::class, "edit"])
    ->name("admin.shoppings.combo.categories.edit");
    router::put("/shopping/combo/{shopping}/categories/update/{category}", [combo_category_handler::class, "update"])
    ->name("admin.shoppings.combo.categories.update");
    router::delete("/shopping/combo/categories/delete/{category}", [combo_category_handler::class, "delete"])
    ->name("admin.shoppings.combo.categories.delete");
    router::put("/shopping/combo/categories/toggle-active/{category}", [combo_category_handler::class, "toggleActive"])
    ->name("admin.shoppings.combo.categories.toggle_active");
    router::post("/shopping/combo/categories/reorder/{shopping}", [combo_category_handler::class, "reorder"])
    ->name("admin.shoppings.combo.categories.reorder");

    router::get("/shopping/combo/packages/{category}", [combo_category_package_handler::class, "index"])
    ->name("admin.shoppings.combo.packages");
    router::get("/shopping/combo/packages/{category}/create", [combo_category_package_handler::class, "create"])
    ->name("admin.shoppings.combo.packages.create");
    router::post("/shopping/combo/packages/{category}/store", [combo_category_package_handler::class, "store"])
    ->name("admin.shoppings.combo.packages.store");
    router::get("/shopping/combo/packages/{category}/edit/{package}", [combo_category_package_handler::class, "edit"])
    ->name("admin.shoppings.combo.packages.edit");
    router::put("/shopping/combo/packages/{category}/update/{package}", [combo_category_package_handler::class, "update"])
    ->name("admin.shoppings.combo.packages.update");
    router::delete("/shopping/combo/packages/delete/{package}", [combo_category_package_handler::class, "delete"])
    ->name("admin.shoppings.combo.packages.delete");
    router::put("/shopping/combo/packages/toggle-active/{package}", [combo_category_package_handler::class, "toggleActive"])
    ->name("admin.shoppings.combo.packages.toggle_active");

    router::get("/shopping/combo/packages/{package}/items", [combo_item_handler::class, "index"])
    ->name("admin.shoppings.combo.packages.items");
    router::get("/shopping/combo/packages/{package}/items/all", [combo_item_handler::class, "items"])
    ->name("admin.shoppings.combo.packages.items.all");
    router::post("/shopping/combo/packages/{package}/items/add", [combo_item_handler::class, "addItem"])
    ->name("admin.shoppings.combo.packages.items.add");
    router::put("/shopping/combo/packages/items/{item}/update", [combo_item_handler::class, "update"])
    ->name("admin.shoppings.combo.packages.items.update");
    router::delete("/shopping/combo/packages/items/{item}/delete", [combo_item_handler::class, "delete"])
    ->name("admin.shoppings.combo.packages.items.delete");

});
