<?php

declare(strict_types = 1);

/**
 * Bootstrap MUCRM V4
 */

use MUCRM\engine\core\kernel;

require dirname(__DIR__) . '/vendor/autoload.php';

kernel::boot(dirname(__DIR__));

return kernel::class;
