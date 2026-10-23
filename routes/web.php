<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\web\handlers\{download_handler, gate_handler, home_handler, inertia_handler, info_handler, profile_handler, ranking_handler, recovery_handler, register_handler};
use MUCRM\modules\donate\handlers\donate_handler;

uri::get("/", [home_handler::class, "index"])->name("home");
uri::get("/players-online", [home_handler::class, "players_online"])->name("players.online");

uri::get("/register", [register_handler::class, "index"])->name("register");
uri::post("/register/store", [register_handler::class, "store"])->name("register.store");

uri::get("/download", [download_handler::class, "index"])->name("download");
uri::get("/info", [info_handler::class, "index"])->name("info");
uri::get("/donation", [donate_handler::class, "index"])->name("donation");
uri::get("/rankings", [ranking_handler::class, "index"])->name("rankings");

uri::get("/recover-password", [recovery_handler::class, "index"])->name("recover.password");
uri::post("/recover-password/send", [recovery_handler::class, "send"])->name("recover.password.send");

uri::get("/ranking/{slug:string}", [ranking_handler::class, "show"])->name("rankings.show");
uri::get("/profile/{type:string}/{name:string}", [profile_handler::class, "show"])->name("profile.show");

uri::get("/links", gate_handler::class)->name("gates.index");

uri::get("/inertia", [inertia_handler::class, "index"])->name("inertia.welcome");
uri::post("/inertia/ping", [inertia_handler::class, "ping"])->name("inertia.ping");
