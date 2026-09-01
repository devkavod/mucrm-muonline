<?php

declare(strict_types=1);

if (!defined('MUCRM_ROOT')) {
    define('MUCRM_ROOT', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
}

if (!defined('MUCRM_APP_PATH')) {
    define('MUCRM_APP_PATH', MUCRM_ROOT . DIRECTORY_SEPARATOR . 'app');
}

/**
 * Autoload complementar — plugins em app/modules/ (PSR-4 flat cobre engine, http, shared).
 *
 * MUCRM\account\models\user              → app/modules/account/models/user.php
 * MUCRM\http\web\handlers\home_handler    → app/http/... (composer PSR-4)
 */
spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'MUCRM\\')) {
        return;
    }

    $parts = explode('\\', substr($class, strlen('MUCRM\\')));

    if ($parts === [] || $parts[0] === '') {
        return;
    }

    if (in_array($parts[0], ['engine', 'http', 'shared'], true)) {
        return;
    }

    $file = MUCRM_APP_PATH . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR
        . implode(DIRECTORY_SEPARATOR, $parts) . '.php';

    if (is_file($file)) {
        require $file;
    }
}, true, true);
