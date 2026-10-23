<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\admin\handlers\{account_handler, auth_handler, character_handler, dashboard_handler, download_handler, report_handler, ticket_handler};
use MUCRM\http\admin\handlers\config\{
    app_handler as config_app_handler,
    character_handler as config_character_handler,
    events_handler as config_events_handler,
    gate_handler as config_gate_handler,
    map_handler as config_map_handler,
    plugin_handler as config_plugin_handler,
    ranking_handler as config_ranking_handler,
    user_handler as config_user_handler
};

uri::get("/admin/login", [auth_handler::class, "index"])->name("admin.auth");
uri::post("/admin/login", [auth_handler::class, "login"])->name("admin.auth.login");

uri::group(['prefix' => 'admin', 'middleware' => ['admin']], function () {
    uri::get("/", dashboard_handler::class)->name("admin.dashboard");
    uri::get("/player-online",  [dashboard_handler::class, "players_online"])->name("admin.players.online");

    
    uri::delete("/dashboard/clear-cache", [dashboard_handler::class, "clearCache"])->name("admin.dashboard.clear_cache");
    uri::get("/logout", [auth_handler::class, "logout"])->name("admin.logout");

    uri::get("/reports", report_handler::class)->name("admin.reports");
    uri::get("/reports/export/csv", [report_handler::class, 'export_csv'])->name("admin.reports.export.csv");
    uri::get("/reports/income/create", [report_handler::class, 'create_income'])->name("admin.reports.income.create");
    uri::get("/reports/expense/create", [report_handler::class, 'create_expense'])->name("admin.reports.expense.create");
    uri::post("/reports/entries", [report_handler::class, 'store'])->name("admin.reports.entries.store");
    uri::get("/reports/entries/{entry:id}/edit", [report_handler::class, 'edit'])->name("admin.reports.entries.edit");
    uri::put("/reports/entries/{entry:id}", [report_handler::class, 'update'])->name("admin.reports.entries.update");
    uri::put("/reports/entries/{entry:id}/paid", [report_handler::class, 'mark_paid'])->name("admin.reports.entries.paid");
    uri::delete("/reports/entries/{entry:id}", [report_handler::class, 'delete'])->name("admin.reports.entries.delete");

    uri::get("/downloads", download_handler::class)->name("admin.downloads");
    uri::get("/downloads/create", [download_handler::class, 'create'])->name("admin.downloads.create");
    uri::post("/downloads/store", [download_handler::class, 'store'])->name("admin.downloads.store");
    uri::get("/downloads/edit/{download:id}", [download_handler::class, 'edit'])->name("admin.downloads.edit");
    uri::post("/downloads/update/{download:id}", [download_handler::class, 'update'])->name("admin.downloads.update");
    uri::delete("/downloads/delete/{download:id}", [download_handler::class, 'delete'])->name("admin.downloads.delete");
    uri::put("/downloads/toggle-active/{download:id}", [download_handler::class, 'toggle_active'])->name("admin.downloads.toggle_active");

    uri::get("/accounts", [account_handler::class, 'index'])->name("admin.accounts");
    uri::get('/accounts/edit/{account}', [account_handler::class, 'edit'])->name("admin.accounts.edit");
    uri::put('/accounts/update/{account}', [account_handler::class, 'update'])->name("admin.accounts.update");
    uri::put('/accounts/update_vip/{account}', [account_handler::class, 'update_vip'])->name("admin.accounts.update_vip");
    uri::patch('/accounts/update_coin/{account}/{coin}', [account_handler::class, 'update_coin'])->name("admin.accounts.update_coin");
    uri::patch('/accounts/toggle_block/{account}', [account_handler::class, 'toggle_block'])->name("admin.accounts.toggle_block");

    uri::get("/characters", [character_handler::class, 'index'])->name("admin.characters");
    uri::get('/characters/edit/{character}', [character_handler::class, 'edit'])->name("admin.characters.edit");
    uri::put('/characters/update/{character}', [character_handler::class, 'update'])->name("admin.characters.update");
    uri::patch('/characters/toggle_block/{character}', [character_handler::class, 'toggle_block'])->name("admin.characters.toggle_block");

    uri::get("/tickets", [ticket_handler::class, "index"])->name("admin.tickets.index");

    uri::get("/tickets/{ticket:id}", [ticket_handler::class, "show"])->name("admin.tickets.show");
    uri::post("/tickets/{ticket:id}/reply", [ticket_handler::class, "reply"])->name("admin.tickets.reply");
    uri::put("/tickets/{ticket:id}/close", [ticket_handler::class, "close"])->name("admin.tickets.close");
    uri::delete("/tickets/{ticket:id}/close", [ticket_handler::class, "delete"])->name("admin.tickets.delete");

    uri::get("/config/website", config_app_handler::class)->name("admin.config.website");
    uri::post("/config/website/update/{scope}", [config_app_handler::class, "update"])->name("admin.config.website.update");

    uri::get("/config/characters", config_character_handler::class)->name("admin.config.character");
    uri::post("/config/characters/update", [config_character_handler::class, "update"])->name("admin.config.character.update");

    uri::get("/config/maps", config_map_handler::class)->name("admin.config.maps");
    uri::post("/config/maps/update", [config_map_handler::class, "update"])->name("admin.config.maps.update");

    uri::get("/config/rankings", config_ranking_handler::class)->name("admin.config.ranking");
    uri::post("/config/ranking/update/{scope}", [config_ranking_handler::class, "update"])->name("admin.config.rankings.update");

    uri::get("/config/user", config_user_handler::class)->name("admin.config.user");
    uri::post("/config/user/update/{scope}", [config_user_handler::class, "update"])->name("admin.config.user.update");

    uri::get("/config/plugin", config_plugin_handler::class)->name("admin.config.plugin");
    uri::post("/config/plugin/update", [config_plugin_handler::class, "update"])->name("admin.config.plugin.update");
    uri::post("/config/plugin/market/item/update", [config_plugin_handler::class, "MarketItemUpdate"])->name("admin.config.plugin.market.update");

    uri::get('/config/gate', config_gate_handler::class)->name('admin.config.gate');
    uri::post('/config/gate/add', [config_gate_handler::class, 'store'])->name('admin.config.gate.store');
    uri::post('/config/gate/update', [config_gate_handler::class, 'update'])->name('admin.config.gate.update');
    uri::delete('/config/gate/delete/{id}', [config_gate_handler::class, 'delete'])->name('admin.config.gate.delete');

    uri::get('/config/events', config_events_handler::class)->name('admin.config.events');
    uri::put('/config/events/update', [config_events_handler::class, 'update'])->name('admin.config.events.update');
});
