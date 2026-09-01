<?php

declare(strict_types=1);
namespace MUCRM\engine\core;

use MUCRM\engine\template\view;

/**
 * Kernel MUCRM V4 — boot, descoberta de módulos e dispatch HTTP.
 */
final class kernel
{
    private static string $base_path = '';

    public static function boot(string $base_path): void
    {
        self::$base_path = rtrim(str_replace('\\', '/', $base_path), '/');

        if (!defined('MUCRM_BASE_PATH')) {
            define('MUCRM_BASE_PATH', self::$base_path);
        }

        if (!defined('MUCRM_APP_PATH')) {
            define('MUCRM_APP_PATH', self::$base_path . '/app');
        }

        if (php_sapi_name() !== 'cli' && ob_get_level() === 0) {
            ob_start();
        }

        self::register_error_handler();
        self::load_helpers();
        self::load_configuration();
        self::start_session();
        self::boot_engine();
        self::discover_routes();
    }

    public static function base_path(string $path = ''): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        return $path === '' ? self::$base_path : self::$base_path . '/' . $path;
    }

    public static function handle_request(): void
    {
        $router = class_exists(\MUCRM\engine\eloquent\container::class)
            ? \MUCRM\engine\eloquent\container::get('router')
            : container::get('router');

        if (!method_exists($router, 'dispatch')) {
            throw new \RuntimeException('router não registrado no container.');
        }

        if (!$router->dispatch()) {
            $errorCode = method_exists($router, 'get_error') ? ($router->get_error() ?? 404) : 404;

            self::flush_output_buffers();

            http_response_code($errorCode);
            echo view::render_error($errorCode, ['error' => $errorCode]);
            exit;
        }

        exit;
    }

    public static function flush_output_buffers(): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
    }

    private static function register_error_handler(): void
    {
        if (php_sapi_name() === 'cli') {
            return;
        }

        set_exception_handler(static function (\Throwable $e): void {
            kernel::flush_output_buffers();
            http_response_code(500);
            echo view::render_error(500, [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
            ]);
            exit;
        });
    }

    private static function load_helpers(): void
    {
        $app = defined('MUCRM_APP_PATH') ? MUCRM_APP_PATH : self::$base_path . '/app';

        require_once $app . '/engine/core/helpers.php';

        $engineHelpers = $app . '/engine/helpers.php';

        if (is_file($engineHelpers)) {
            require_once $engineHelpers;
        }
    }

    private static function load_configuration(): void
    {
        config::load(self::$base_path . '/config');
    }

    private static function start_session(): void
    {
        if (php_sapi_name() === 'cli') {
            return;
        }

        \MUCRM\engine\support\session::start();
    }

    private static function boot_engine(): void
    {
        if (class_exists(\MUCRM\engine\foundation\autoload_runtime::class)) {
            \MUCRM\engine\foundation\autoload_runtime::boot_engine_only(self::$base_path);

            return;
        }

        container::factory('router', static fn () => new \MUCRM\engine\http\web\router());
    }

    private static function discover_routes(): void
    {
        $routesPath = self::$base_path . '/routes';

        if (is_dir($routesPath)) {
            foreach (glob($routesPath . '/*.php') ?: [] as $routesFile) {
                require $routesFile;
            }
        }

        $modulesPath = self::$base_path . '/app/modules';

        if (!is_dir($modulesPath)) {
            return;
        }

        foreach (scandir($modulesPath) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $moduleDir = $modulesPath . '/' . $entry;

            if (!is_dir($moduleDir)) {
                continue;
            }

            foreach (glob($moduleDir . '/routes*.php') ?: [] as $routesFile) {
                require $routesFile;
            }
        }
    }
}
