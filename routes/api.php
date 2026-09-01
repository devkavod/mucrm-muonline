<?php

/**
 * Rotas de API.
 */

use MUCRM\engine\support\facades\uri;

uri::group(['prefix' => 'api', 'without_csrf' => true], function () {
    // ...
});

