<?php

use MUCRM\engine\cache\{cache_manager, file_cache};
use MUCRM\engine\core\{config as mucrm_config, container as mucrm_container, kernel as mucrm_kernel};
use MUCRM\engine\eloquent\relations\collection;
use MUCRM\engine\http\web\{request as mucrm_request, response as mucrm_response};
use MUCRM\engine\support\auth\auth as mucrm_auth;
use MUCRM\engine\support\{request, responder, session, str, to_url, url_manager, validator as mucrm_validator};
use MUCRM\engine\inertia\{always_prop, defer_prop, lazy_prop, manager as inertia_manager, merge_prop, response as inertia_response};
use MUCRM\engine\template\view as mucrm_view;
use MUCRM\modules\account\models\user;

// ─── Paths ───────────────────────────────────────────────────────────────────

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $base = rtrim(url_manager::get_base_url(), '/');
        $path = ltrim(str_replace('\\', '/', $path), '/');

        return $path === '' ? $base . '/' : $base . '/' . $path;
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

if (!function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        $basePath = base_path('public');

        return $basePath . ($path ? DIRECTORY_SEPARATOR . ltrim(str_replace(['\\'], '/', $path), '/') : '');
    }
}

if (!function_exists('safe_public_path')) {
    function safe_public_path(string $path, bool $asDirectory = true, bool $createDir = false): string
    {
        if ($path === '' || str_contains($path, "\0")) {
            throw new InvalidArgumentException('Caminho público inválido.');
        }

        $normalized = str_replace('\\', '/', $path);

        if (str_starts_with($normalized, '/') || preg_match('#^[a-zA-Z]:/#', $normalized)) {
            throw new InvalidArgumentException('Caminho absoluto não permitido em public/.');
        }

        $parts = [];

        foreach (explode('/', $normalized) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }

            if ($segment === '..') {
                throw new InvalidArgumentException('Path traversal bloqueado.');
            }

            $parts[] = $segment;
        }

        $base     = base_path('public');
        $realBase = realpath($base);

        if ($realBase === false) {
            throw new InvalidArgumentException('Diretório public/ indisponível.');
        }

        $candidate = $realBase . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $parts);

        if ($asDirectory) {
            if (!is_dir($candidate)) {
                if (!$createDir) {
                    throw new InvalidArgumentException('Diretório de destino inexistente.');
                }

                if (!mkdir($candidate, 0755, true) && !is_dir($candidate)) {
                    throw new InvalidArgumentException('Falha ao criar diretório em public/.');
                }
            }

            $resolved = realpath($candidate);

            if ($resolved === false || ($resolved !== $realBase && !str_starts_with($resolved, $realBase . DIRECTORY_SEPARATOR))) {
                throw new InvalidArgumentException('Destino fora de public/.');
            }

            return $resolved;
        }

        $parent = dirname($candidate);
        $file   = basename($candidate);

        if (!is_dir($parent)) {
            if (!$createDir) {
                throw new InvalidArgumentException('Diretório pai inexistente.');
            }

            if (!mkdir($parent, 0755, true) && !is_dir($parent)) {
                throw new InvalidArgumentException('Falha ao criar diretório pai em public/.');
            }
        }

        $realParent = realpath($parent);

        if ($realParent === false || ($realParent !== $realBase && !str_starts_with($realParent, $realBase . DIRECTORY_SEPARATOR))) {
            throw new InvalidArgumentException('Destino fora de public/.');
        }

        return $realParent . DIRECTORY_SEPARATOR . $file;
    }
}

if (!function_exists('mucrm_class_from_file')) {
    function mucrm_class_from_file(string $file): ?string
    {
        $code = file_get_contents($file);

        if (
            $code === false
            || !preg_match('/^\s*namespace\s+([^;]+);/m', $code, $ns)
            || !preg_match('/^\s*(?:abstract\s+|final\s+)?(?:class|trait|interface)\s+(\w+)/m', $code, $decl)
        ) {
            return null;
        }

        return trim($ns[1]) . '\\' . trim($decl[1]);
    }
}

// ─── Config ──────────────────────────────────────────────────────────────────

if (!function_exists('config')) {
    function config(?string $key = null, mixed $default = null): mixed
    {
        return mucrm_config::get($key, $default);
    }
}

// ─── Request / Response ──────────────────────────────────────────────────────

if (!function_exists('request')) {
    function request(?string $key = null, mixed $default = null)
    {
        static $instance = null;

        if ($instance === null) {
            $instance = new request();
        }

        if ($key !== null) {
            return $instance->input($key, $default);
        }

        return $instance;
    }
}

if (!function_exists('req')) {
    function req(?string $key = null, mixed $default = null)
    {
        return request($key, $default);
    }
}

if (!function_exists('res')) {
    function res(): responder
    {
        return new responder();
    }
}

if (!function_exists('json')) {
    function json(array $data, int $status = 200): never
    {
        request()->json($data, $status);
    }
}

// ─── Auth ────────────────────────────────────────────────────────────────────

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

if (!function_exists('auth')) {
    function auth(string $guard = 'user'): ?user
    {
        return mucrm_auth::user($guard);
    }
}

if (!function_exists('auth_check')) {
    function auth_check(string $guard = 'user'): bool
    {
        return mucrm_auth::check($guard);
    }
}

// ─── Validation / Escaping ───────────────────────────────────────────────────

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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

if (!function_exists('old')) {
    function old(string $field, mixed $default = ''): mixed
    {
        return $_SESSION['__old_post'][$field] ?? $default;
    }
}

if (!function_exists('flash_message')) {
    /**
     * Retorna a mensagem flash da sessão (sucesso/erro/aviso) ou null.
     *
     * @return array{type: string, message: string}|null
     */
    function flash_message(): ?array
    {
        return request::get_flash_message();
    }
}

if (!function_exists('flash')) {
    /**
     * Lê e consome um flash data genérico (request::with / session::flash).
     */
    function flash(string $key, mixed $default = null): mixed
    {
        $value = session::flash($key);

        return $value !== null ? $value : $default;
    }
}

// ─── Session / CSRF ──────────────────────────────────────────────────────────

if (!function_exists('session')) {
    function session(?string $key = null, mixed $default = null): mixed
    {
        if ($key !== null) {
            return session::get($key, $default);
        }

        return new class() {
            public function get(string $key, ?string $default = null)
            {
                return session::get($key, $default);
            }

            public function set(string $key, mixed $value): void
            {
                session::set($key, $value);
            }

            public function has(string $key): bool
            {
                return session::has($key);
            }

            public function forget(string $key): void
            {
                session::forget($key);
            }

            public function token(): string
            {
                return session::token();
            }

            public function regenerate(): void
            {
                session::regenerate();
            }

            public function destroy(): void
            {
                session::destroy();
            }
        };
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return session::token();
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

// ─── Views ───────────────────────────────────────────────────────────────────

if (!function_exists('layout')) {
    /** @param array<string, mixed> $data */
    function layout(string $name, array $data = []): void
    {
        mucrm_view::layout($name, $data);
    }
}

if (!function_exists('view')) {
    /**
     * Renderiza uma view.
     *
     * Exemplos:
     *   view('boss')
     *   view('boss', '_layouts.app')
     *   view('boss', ['foo' => 1], '_layouts.app')
     *
     * @param array<string, mixed>|string $data Dados da view, ou caminho do layout se for string
     */
    function view(string $path, array|string $data = [], ?string $layout = null): string
    {
        if (is_string($data)) {
            $layout = $data;
            $data   = [];
        }

        return mucrm_view::render($path, $data, $layout);
    }
}

if (!function_exists('inertia')) {
    /**
     * inertia()              → manager (share, version)
     * inertia(['auth' => …]) → registra props compartilhadas
     * inertia('Welcome', []) → resposta no tema público ativo
     * O layout do handler escolhe o tema (público ou panels.admin).
     *
     * @param array<string, mixed> $props
     */
    function inertia(string|array|null $component = null, array $props = [], ?string $layout = null): inertia_manager|inertia_response
    {
        $manager = inertia_manager::instance();

        if (is_array($component)) {
            $manager->share($component);

            return $manager;
        }

        if ($component === null || $component === '') {
            return $manager;
        }

        return $manager->render($component, $props, $layout);
    }
}

if (!function_exists('inertia_lazy')) {
    function inertia_lazy(\Closure $callback): lazy_prop
    {
        return new lazy_prop($callback);
    }
}

if (!function_exists('inertia_defer')) {
    function inertia_defer(\Closure $callback, string $group = 'default'): defer_prop
    {
        return new defer_prop($callback, $group);
    }
}

if (!function_exists('inertia_always')) {
    function inertia_always(mixed $value): always_prop
    {
        return new always_prop($value);
    }
}

if (!function_exists('inertia_merge')) {
    function inertia_merge(mixed $value): merge_prop
    {
        return new merge_prop($value);
    }
}

if (!function_exists('stack_styles')) {
    function stack_styles(): string
    {
        return mucrm_view::stack('styles');
    }
}

if (!function_exists('stack_scripts')) {
    function stack_scripts(): string
    {
        return mucrm_view::stack('scripts');
    }
}

if (!function_exists('push_style')) {
    function push_style(string $content): void
    {
        mucrm_view::push('styles', $content);
    }
}

if (!function_exists('push_script')) {
    function push_script(string $content): void
    {
        mucrm_view::push('scripts', $content);
    }
}

if (!function_exists('plug_style')) {
    /** @param array<string, string> $attrs */
    function plug_style(string $plugin, string $path, array $attrs = []): void
    {
        $attributes = '';

        foreach ($attrs as $key => $value) {
            $attributes .= ' ' . $key . '="' . e((string) $value) . '"';
        }

        push_style('<link rel="stylesheet" href="' . e(plugin_src($plugin, $path)) . '"' . $attributes . '>');
    }
}

if (!function_exists('plug_script')) {
    /** @param array<string, string> $attrs */
    function plug_script(string $plugin, string $path, array $attrs = []): void
    {
        $attributes = '';

        foreach ($attrs as $key => $value) {
            $attributes .= ' ' . $key . '="' . e((string) $value) . '"';
        }

        push_script('<script src="' . e(plugin_src($plugin, $path)) . '"' . $attributes . '></script>');
    }
}

// ─── Routes / URLs ───────────────────────────────────────────────────────────

if (!function_exists('to')) {
    function to(string $name, array $params = []): to_url
    {
        static $instances = [];

        $key = empty($params) ? $name : $name . ':' . serialize($params);

        if (!isset($instances[$key])) {
            $instances[$key] = new to_url($name, $params);
        }

        return $instances[$key];
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        return (string) to($name, $params);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url, int $status = 302): never
    {
        header('Location: ' . $url, true, $status);

        exit;
    }
}

// ─── Assets ──────────────────────────────────────────────────────────────────

if (!function_exists('asset')) {
    function asset(?string $path = null): string
    {
        return str::asset((string) $path);
    }
}

if (!function_exists('src')) {
    function src(?string $path = null): string
    {
        return str::src((string) $path);
    }
}

if (!function_exists('resource')) {
    function resource(?string $path = null): string
    {
        return str::resource((string) $path);
    }
}

if (!function_exists('theme_src')) {
    function theme_src(?string $path = null): string
    {
        return str::theme_src($path);
    }
}

if (!function_exists('theme_asset')) {
    function theme_asset(?string $path = null): string
    {
        return theme_src($path);
    }
}

if (!function_exists('plugin_src')) {
    function plugin_src(string $plugin, ?string $path = null): string
    {
        return str::plugin_src($plugin, $path);
    }
}

// ─── SEO ─────────────────────────────────────────────────────────────────────

if (!function_exists('title')) {
    function title(?string $title = null): string
    {
        $title = $_SESSION['__page_title'] ?? $title;

        return htmlspecialchars($title ?: (string) config('app.server.name'), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('description')) {
    function description(?string $description = null): string
    {
        $description = $_SESSION['__page_description'] ?? $description;

        return $description
            ? htmlspecialchars($description, ENT_QUOTES, 'UTF-8')
            : 'MUCRM: engine, ui e script de web.';
    }
}

if (!function_exists('image')) {
    function image(?string $image = null): string
    {
        $image = $_SESSION['__page_image'] ?? $image;

        return $image ? htmlspecialchars($image, ENT_QUOTES, 'UTF-8') : asset('images/og-default.jpg');
    }
}

// ─── Modules ─────────────────────────────────────────────────────────────────

if (!function_exists('plug')) {
    function plug(string $target, array $args = []): mixed
    {
        return str::plug($target, $args);
    }
}

if (!function_exists('module')) {
    /** @param array<string, mixed> $params */
    function module(string $target, array $params = []): mixed
    {
        if (str_contains($target, '@')) {
            [$module, $action] = explode('@', $target, 2);
            $moduleSlug        = strtolower($module);
            $handlerClass      = 'MUCRM\\modules\\' . $moduleSlug . '\\handlers\\' . strtolower($module) . '_handler';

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
            $viewPath            = str_replace('.', '/', $viewPath);

            return mucrm_view::render("{$module}.{$viewPath}", $params);
        }

        if (str_contains($target, '.')) {
            return mucrm_view::render($target, $params);
        }

        throw new \InvalidArgumentException("Formato module() inválido: {$target}");
    }
}

if (!function_exists('authorize_plugin')) {
    function authorize_plugin(string $pluginName, array $messages = []): void
    {
        $title   = $messages['title'] ?? 'Módulo Bloqueado';
        $message = $messages['message'] ?? 'Este recurso não está disponível na sua licença atual.';

        if (!\MUCRM\engine\support\session_provider::has_feature($pluginName)) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            http_response_code(403);

            $licenseView = app_path('engine/interval/views/license.mucrm.php');

            die(mucrm_view::render($licenseView, [
                'title'   => $title,
                'message' => $message,
            ]));
        }
    }
}

// ─── Cache / Collections ─────────────────────────────────────────────────────

if (!function_exists('cache')) {
    function cache(?string $store = null): file_cache
    {
        return cache_manager::store($store ?? 'default');
    }
}

if (!function_exists('collect')) {
    function collect(mixed $items = []): collection
    {
        return new collection($items);
    }
}

if (!function_exists('raw')) {
    /**
     * Expressão SQL bruta (atalho para DB::raw()).
     *
     * @param string $expression
     * @return \MUCRM\engine\eloquent\query\expression
     */
    function raw(string $expression): \MUCRM\engine\eloquent\query\expression
    {
        return new \MUCRM\engine\eloquent\query\expression($expression);
    }
}

// ─── Bootstrap helpers do projeto ────────────────────────────────────────────

$helpers_path_bootstrap = base_path('bootstrap/helpers.php');

if (is_file($helpers_path_bootstrap)) {
    require_once $helpers_path_bootstrap;
}
