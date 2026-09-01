<?php

declare(strict_types = 1);

if (!defined('MUCRM_ROOT')) {
    define('MUCRM_ROOT', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
}

if (!defined('MUCRM_APP_PATH')) {
    define('MUCRM_APP_PATH', MUCRM_ROOT . DIRECTORY_SEPARATOR . 'app');
}
