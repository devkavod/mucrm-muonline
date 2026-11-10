<?php

/**
 * Rotas de API.
 */

use MUCRM\engine\support\facades\uri;
use MUCRM\http\web\api\launcher_handler;
use MUCRM\http\web\api\event_time_handler;


uri::group(['prefix' => 'api', 'without_csrf' => true], function () {
    uri::post('/sliders', [launcher_handler::class, 'sliders']);
    uri::post('/posts', [launcher_handler::class, 'posts']);
    uri::post('/info_server', [launcher_handler::class, 'info_server']);

    uri::post('/event_time', event_time_handler::class);
});
