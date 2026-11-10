<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\web\user\handlers\{auth_handler, email_handler, info_handler, password_handler, pid_handler, ticket_handler};
use MUCRM\http\web\user\handlers\character\handlers\{avatar_handler, banner_handler, character_handler, classe_handler, move_handler, nick_name_handler};

uri::post("/login", [auth_handler::class, "login"])->name("user.auth");

uri::group(['prefix' => 'user', 'middleware' => ['auth:user']], function () {
    uri::get("/logout", [auth_handler::class, "logout"])->name("user.logout");

    uri::get("/", [info_handler::class, "index"])->name("user.panel");
    
    uri::patch('/remover/vip', [info_handler::class, "remove_vip"])->name('user.vip.remove');

    uri::get("/email", [email_handler::class, "index"])->name("user.email");
    uri::post("/email/update", [email_handler::class, "update"])->name("user.email.update");

    uri::get("/password", [password_handler::class, "index"])->name("user.password");
    uri::post("/password/update", [password_handler::class, "update"])->name("user.password.update");

    uri::get("/pid", [pid_handler::class, "index"])->name("user.pid");
    uri::post("/pid/update", [pid_handler::class, "update"])->name("user.pid.update");

    uri::get("/", [info_handler::class, "index"])->name("user.panel");
    uri::get("/character/{name:string}", [character_handler::class, "index"])->name("user.character.profile");

    uri::get("/character/{name:string}/avatar", [avatar_handler::class, "index"])->name("user.character.profile.avatar");
    uri::post("/character/{name:string}/avatar/update", [avatar_handler::class, "update"])->name("user.character.profile.avatar.update");

    uri::get("/character/{name:string}/banner", [banner_handler::class, "index"])->name("user.character.profile.banner");
    uri::post("/character/{name:string}/banner/update", [banner_handler::class, "update"])->name("user.character.profile.banner.update");
    uri::post("/character/{name:string}/banner/remove", [banner_handler::class, "remove"])->name("user.character.profile.banner.remove");

    uri::get("/character/{name:string}/guild-banner", [banner_handler::class, "guild_index"])->name("user.character.profile.guild-banner");
    uri::post("/character/{name:string}/guild-banner/update", [banner_handler::class, "guild_update"])->name("user.character.profile.guild-banner.update");
    uri::post("/character/{name:string}/guild-banner/remove", [banner_handler::class, "guild_remove"])->name("user.character.profile.guild-banner.remove");

    uri::get("/character/{name:string}/nickname", [nick_name_handler::class, "index"])->name("user.character.profile.nickname");
    uri::post("/character/{name:string}/nickname/update", [nick_name_handler::class, "update"])->name("user.character.profile.nickname.update");

    uri::get("/character/{name:string}/move", [move_handler::class, "index"])->name("user.character.profile.move");
    uri::post("/character/{name:string}/move/update", [move_handler::class, "update"])->name("user.character.profile.move.update");

    uri::get("/character/{name:string}/classe", [classe_handler::class, "index"])->name("user.character.profile.classe");
    uri::post("/character/{name:string}/classe/update", [classe_handler::class, "update"])->name("user.character.profile.classe.update");

    uri::get("/tickets", [ticket_handler::class, "index"])->name("user.tickets.index");
    uri::get("/tickets/create", [ticket_handler::class, "create"])->name("user.tickets.create");
    uri::post("/tickets", [ticket_handler::class, "store"])->name("user.tickets.store");

    uri::get("/tickets/{ticket:id}", [ticket_handler::class, "show"])->name("user.tickets.show");
    uri::post("/tickets/{ticket:id}/reply", [ticket_handler::class, "reply"])->name("user.tickets.reply");
});
