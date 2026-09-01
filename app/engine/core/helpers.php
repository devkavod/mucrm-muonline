<?php

declare(strict_types=1);

/**
 * Helpers globais MUCRM V4
 */

use MUCRM\engine\core\config as mucrm_config;
use MUCRM\engine\core\container as mucrm_container;
use MUCRM\engine\core\kernel as mucrm_kernel;
use MUCRM\engine\support\auth\auth as mucrm_auth;
use MUCRM\engine\support\validator as mucrm_validator;
use MUCRM\engine\http\web\request as mucrm_request;
use MUCRM\engine\http\web\response as mucrm_response;
use MUCRM\engine\template\view as mucrm_view;

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $base = rtrim(\MUCRM\engine\support\url_manager::get_base_url(), '/');
        $path = ltrim(str_replace('\\', '/', $path), '/');

        return $path === '' ? $base . '/' : $base . '/' . $path;
    }
}

if (!function_exists('mucrm_class_from_file')) {
    function mucrm_class_from_file(string $file): ?string
    {
        $code = file_get_contents($file);

        if ($code === false
            || !preg_match('/^\s*namespace\s+([^;]+);/m', $code, $ns)
            || !preg_match('/^\s*(?:abstract\s+|final\s+)?(?:class|trait|interface)\s+(\w+)/m', $code, $decl)) {
            return null;
        }

        return trim($ns[1]) . '\\' . trim($decl[1]);
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return mucrm_kernel::base_path($path);
    }
}

if (!function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return base_path('app/' . ltrim(str_replace('\\', '/', $path), '/'));
    }
}

if (!function_exists('config')) {
    function config(?string $key = null, mixed $default = null): mixed
    {
        return mucrm_config::get($key, $default);
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return \MUCRM\engine\support\session::token();
    }
}

if (!function_exists('csrf')) {
    function csrf(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('method')) {
    function method(string $verb): string
    {
        return '<input type="hidden" name="_method" value="' . e(strtoupper($verb)) . '">';
    }
}

if (!function_exists('logged')) {
    function logged(string $guard = 'user'): bool
    {
        return mucrm_auth::check($guard);
    }
}

if (!function_exists('account')) {
    function account(string $guard = 'user'): ?object
    {
        return mucrm_auth::user($guard);
    }
}

if (!function_exists('error')) {
    function error(?string $field = null): string
    {
        return mucrm_validator::get_first_error($field) ?? '';
    }
}

if (!function_exists('validation_errors')) {
    /** @return array<string, string> */
    function validation_errors(): array
    {
        return mucrm_validator::get_errors();
    }
}

if (!function_exists('layout')) {
    /** @param array<string, mixed> $data */
    function layout(string $name, array $data = []): void
    {
        mucrm_view::layout($name, $data);
    }
}

if (!function_exists('view')) {
    /** @param array<string, mixed> $data */
    function view(string $path, array $data = []): string
    {
        return mucrm_view::render($path, $data);
    }
}

if (!function_exists('module')) {
    /** @param array<string, mixed> $params */
    function module(string $target, array $params = []): mixed
    {
        if (str_contains($target, '@')) {
            [$module, $action] = explode('@', $target, 2);
            $moduleSlug   = strtolower($module);
            $handlerClass = 'MUCRM\\modules\\' . $moduleSlug . '\\handlers\\' . strtolower($module) . '_handler';

            if (!class_exists($handlerClass)) {
                foreach (glob(app_path("modules/{$moduleSlug}/handlers/**/*.php")) ?: [] as $file) {
                    $class = mucrm_class_from_file($file);

                    if ($class !== null && class_exists($class) && method_exists($class, $action)) {
                        $handlerClass = $class;
                        break;
                    }
                }
            }

            if (!class_exists($handlerClass)) {
                throw new \RuntimeException("Handler não encontrado para {$target}");
            }

            $handler = new $handlerClass();
            $req     = mucrm_container::has('request') ? mucrm_container::get('request') : mucrm_request::capture();
            $res     = mucrm_container::has('response') ? mucrm_container::get('response') : new mucrm_response();

            return $handler->{$action}($req, $res, ...array_values($params));
        }

        if (str_contains($target, ':')) {
            [$module, $viewPath] = explode(':', $target, 2);
            $viewPath = str_replace('.', '/', $viewPath);

            return mucrm_view::render("{$module}.{$viewPath}", $params);
        }

        if (str_contains($target, '.')) {
            return mucrm_view::render($target, $params);
        }

        throw new \InvalidArgumentException("Formato module() inválido: {$target}");
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url, int $status = 302): never
    {
        header('Location: ' . $url, true, $status);
        exit;
    }
}

if (!function_exists('to')) {
    function to(string $name, array $params = []): string
    {
        return (new \MUCRM\engine\support\url_manager())->route($name, $params);
    }
}

$helpers_path_bootstrap = base_path('bootstrap/helpers.php');

if (is_file($helpers_path_bootstrap)) {
    require_once $helpers_path_bootstrap;
}
