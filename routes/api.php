<?php

/**
 * Rotas de API.
 */

use MUCRM\engine\support\facades\uri;

uri::group(['prefix' => 'api', 'withoutCsrf' => true], function () {
    // ...
});

