<?php

namespace MUCRM\engine\inertia;

use MUCRM\engine\eloquent\container;
use MUCRM\engine\support\session;
use MUCRM\engine\support\url_manager;

/**
 * Ponto de entrada do protocolo Inertia na Engine.
 *
 * Visita normal: HTML com data-page.
 * Visita com X-Inertia: JSON { component, props, url, version }.
 * Versão de asset divergente (GET): 409 + X-Inertia-Location.
 */
final class manager
{
    private static ?self $instance = null;

    private static bool $booted = false;

    private static bool $response_sent = false;

    /** @var array<string, mixed> */
    private array $shared = [];

    /** @var (\Closure(): string)|null */
    private ?\Closure $version_callback = null;

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        self::$booted = true;
        self::instance()->register_defaults();
    }

    public static function wants(): bool
    {
        return strcasecmp((string) ($_SERVER['HTTP_X_INERTIA'] ?? ''), 'true') === 0;
    }

    public static function stale(): bool
    {
        if (!self::wants()) {
            return false;
        }

        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

        if ($method !== 'GET') {
            return false;
        }

        $client = trim((string) ($_SERVER['HTTP_X_INERTIA_VERSION'] ?? ''));

        if ($client === '') {
            return false;
        }

        return !hash_equals(self::instance()->version(), $client);
    }

    public static function is_external(string $url): bool
    {
        if (!preg_match('#^https?://#i', $url)) {
            return false;
        }

        $host    = parse_url($url, PHP_URL_HOST);
        $current = parse_url(url_manager::get_base_url(), PHP_URL_HOST) ?: 'localhost';

        return is_string($host) && $host !== '' && strcasecmp($host, (string) $current) !== 0;
    }

    /**
     * @return never
     */
    public static function location(string $url): never
    {
        if (!headers_sent()) {
            if (self::wants()) {
                http_response_code(409);
                header('X-Inertia-Location: ' . $url);
                exit;
            }

            header('Location: ' . $url, true, 302);
        }

        exit;
    }

    public static function mark_sent(): void
    {
        self::$response_sent = true;
    }

    public static function already_sent(): bool
    {
        return self::$response_sent;
    }

    /** @param (\Closure(): string)|null $callback */
    public function version_using(?\Closure $callback): void
    {
        $this->version_callback = $callback;
    }

    public function version(): string
    {
        if ($this->version_callback !== null) {
            return (string) ($this->version_callback)();
        }

        $manifest = vite::manifest_path();

        if ($manifest !== null && is_file($manifest)) {
            $hash = hash_file('sha256', $manifest);

            if (is_string($hash) && $hash !== '') {
                return substr($hash, 0, 16);
            }
        }

        $configured = function_exists('config') ? config('inertia.version', 'dev') : 'dev';

        return is_string($configured) && $configured !== '' ? $configured : 'dev';
    }

    /**
     * @param string|array<string, mixed> $key
     */
    public function share(string|array $key, mixed $value = null): self
    {
        if (is_array($key)) {
            foreach ($key as $name => $shared) {
                $this->shared[(string) $name] = $shared;
            }

            return $this;
        }

        $this->shared[$key] = $value;

        return $this;
    }

    /** @return array<string, mixed> */
    public function shared(): array
    {
        return $this->shared;
    }

    /** @param array<string, mixed> $props */
    public function render(string $component, array $props = [], ?string $layout = null): response
    {
        $located = resolver::locate($component, $layout);

        return new response($this, $located['component'], $props, $located['entry']);
    }

    public function root_view_path(): string
    {
        return __DIR__ . '/views/root.mucrm.php';
    }

    private function register_defaults(): void
    {
        $this->share([
            'errors' => new always_prop(static function (): array|\stdClass {
                $raw = $_SESSION['__flash_errors'] ?? [];
                unset($_SESSION['__flash_errors']);

                if (!is_array($raw) || $raw === []) {
                    return new \stdClass();
                }

                $errors = [];

                foreach ($raw as $field => $message) {
                    $errors[(string) $field] = is_array($message)
                        ? (string) ($message[0] ?? reset($message) ?: '')
                        : (string) $message;
                }

                return $errors;
            }),
            'flash' => static function (): array {
                $flash = \MUCRM\engine\support\request::get_flash_message();

                if (!is_array($flash)) {
                    return ['type' => '', 'message' => ''];
                }

                return [
                    'type'    => (string) ($flash['type'] ?? ''),
                    'message' => (string) ($flash['message'] ?? ''),
                ];
            },
            'old' => static function (): array|\stdClass {
                $old = $_SESSION['__old_post'] ?? [];
                unset($_SESSION['__old_post']);

                if (!is_array($old)) {
                    return new \stdClass();
                }

                unset($old['route'], $old['_token'], $old['_method']);

                if ($old === []) {
                    return new \stdClass();
                }

                return $old;
            },
            'auth' => static function (): array {
                return [
                    'user'  => self::auth_payload('user'),
                    'admin' => self::auth_payload('admin'),
                ];
            },
            'csrf_token' => static function (): string {
                return session::token();
            },
            'document_title' => new always_prop(static function (): string {
                $session = $_SESSION['__page_title'] ?? '';

                if (is_string($session) && $session !== '') {
                    return $session;
                }

                return (string) (function_exists('config') ? config('app.server.name', 'MUCRM') : 'MUCRM');
            }),
            'app' => static function (): array {
                return [
                    'name' => (string) (function_exists('config') ? config('app.server.name', 'MUCRM') : 'MUCRM'),
                    'url'  => rtrim(url_manager::get_base_url(), '/'),
                ];
            },
            'media' => new always_prop(static function (): array {
                return self::media();
            }),
            'shell' => static function (): array {
                return self::shell();
            },
            'routes' => new always_prop(static function (): array|\stdClass {
                if (!container::has('router')) {
                    return new \stdClass();
                }

                $named = container::get('router')->get_named_routes();
                $routes = [];

                if (is_array($named)) {
                    foreach ($named as $name => $uri) {
                        if (is_string($name) && $name !== '' && is_string($uri) && $uri !== '') {
                            $routes[$name] = $uri;
                        }
                    }
                }

                return $routes === [] ? new \stdClass() : $routes;
            }),
        ]);
    }

    /** @return array{id: mixed, name: mixed}|null */
    private static function auth_payload(string $guard): ?array
    {
        if (!function_exists('auth')) {
            return null;
        }

        $account = auth($guard);

        if (!is_object($account)) {
            return null;
        }

        $id = $account->memb___id ?? null;

        if ($id === null && method_exists($account, 'get_primary_key')) {
            $pk = $account->get_primary_key();
            $id = $account->{$pk} ?? null;
        }

        return [
            'id'   => $id,
            'name' => $account->memb_name ?? $account->name ?? null,
        ];
    }

    /** @return array<string, string> */
    private static function media(): array
    {
        return [
            'public'   => rtrim(function_exists('src') ? src('') : '', '/'),
            'resource' => rtrim(function_exists('resource') ? resource('') : '', '/'),
            'theme'    => rtrim(function_exists('theme_src') ? theme_src('') : '', '/'),
            'plugin'   => function_exists('plugin_src') ? plugin_src('__PLUGIN__', '__FILE__') : '',
        ];
    }

    private static function shell(): array
    {
        return [
            'server'  => self::shell_server(),
            'assets'  => [
                'banner' => function_exists('theme_src') ? theme_src('images/banner.jpg') : '',
                'logo'   => function_exists('src') ? src('images/logo.png') : '',
            ],
            'year'    => date('Y'),
            'online'  => self::shell_online(),
            'staff'   => self::shell_staff(),
            'menu'    => self::shell_menu(),
            'account' => self::shell_account(),
            'events'  => [
                'daily'  => self::shell_events('events.daily'),
                'weekly' => self::shell_events('events.weekly'),
            ],
        ];
    }

    /** @return array<string, string> */
    private static function shell_server(): array
    {
        $points = self::config_value('app.server.max_points', 0);

        return [
            'name'       => (string) self::config_value('app.server.name', 'MUCRM'),
            'version'    => (string) self::config_value('app.server.version', ''),
            'experience' => (string) self::config_value('app.server.experience', ''),
            'drop'       => (string) self::config_value('app.server.bug_bless', ''),
            'max_level'  => (string) self::config_value('app.server.max_level', ''),
            'max_points' => number_format((float) $points, 0, ',', '.'),
            'type_reset' => (string) self::config_value('app.server.type_reset', ''),
        ];
    }

    /** @return list<array{name: string, total: int}> */
    private static function shell_online(): array
    {
        if (!function_exists('get_accounts_online')) {
            return [];
        }

        try {
            $rows = [];

            foreach (get_accounts_online() as $server => $total) {
                $rows[] = [
                    'name'  => (string) $server,
                    'total' => (int) $total,
                ];
            }

            return $rows;
        } catch (\Throwable) {
            return [];
        }
    }

    /** @return list<array{name: string, status: string}> */
    private static function shell_staff(): array
    {
        if (!function_exists('get_staffs')) {
            return [];
        }

        try {
            $rows = [];

            foreach (get_staffs() as $staff) {
                if (!is_array($staff)) {
                    continue;
                }

                $rows[] = [
                    'name'   => (string) ($staff['name'] ?? ''),
                    'status' => (string) ($staff['status'] ?? 'offline'),
                ];
            }

            return $rows;
        } catch (\Throwable) {
            return [];
        }
    }

    /** @return list<array{label: string, route: string}> */
    private static function shell_menu(): array
    {
        $items = [
            ['label' => 'Home', 'route' => 'home', 'when' => true],
            ['label' => 'Cadastrar', 'route' => 'register', 'when' => true],
            ['label' => 'Downloads', 'route' => 'download', 'when' => true],
            ['label' => 'Informações', 'route' => 'info', 'when' => true],
            ['label' => 'Rankings', 'route' => 'rankings', 'when' => true],
            ['label' => 'Mercado', 'route' => 'plugins.market.item', 'when' => self::flag('app.plugins.market_items.active')],
            ['label' => 'Shoppings', 'route' => 'shoppings', 'when' => self::flag('app.plugins.shopping')],
            ['label' => 'Roleta', 'route' => 'plugins.roulette', 'when' => self::flag('app.plugins.roulette.active')],
            ['label' => 'Pacotes', 'route' => 'plugins.packages', 'when' => self::flag('app.plugins.packages')],
            ['label' => 'Pacotes Promocionais', 'route' => 'guardian.packages.index', 'when' => self::flag('app.plugins.shop_guardian')],
            ['label' => 'Mercado de Personagens', 'route' => 'plugins.market.character', 'when' => self::flag('app.plugins.market_character.active')],
            ['label' => 'Doações VIP', 'route' => 'donation', 'when' => true],
        ];

        return self::links($items);
    }

    /** @return array<string, mixed>|null */
    private static function shell_account(): ?array
    {
        if (!function_exists('logged') || !logged()) {
            return null;
        }

        try {
            $user = function_exists('account') ? account() : null;

            if (!is_object($user)) {
                return null;
            }

            $plan    = '';
            $expires = '';
            $coins   = [];

            try {
                $plan_id = method_exists($user, 'account_plan') ? $user->account_plan() : 0;
                $types   = self::config_value('app.vip.types', []);
                $plan    = is_array($types) ? (string) ($types[$plan_id] ?? '') : '';
            } catch (\Throwable) {
                $plan = '';
            }

            try {
                $expire = $user->AccountExpireDate ?? null;

                if (is_object($expire) && method_exists($expire, 'to_date_br')) {
                    $expires = $expire->to_date_br();
                } elseif (is_string($expire)) {
                    $expires = $expire;
                }
            } catch (\Throwable) {
                $expires = '';
            }

            try {
                if (method_exists($user, 'get_coins')) {
                    foreach ($user->get_coins() as $coin) {
                        if (!is_array($coin)) {
                            continue;
                        }

                        $coins[] = [
                            'name'  => (string) ($coin['name'] ?? ''),
                            'value' => $coin['value'] ?? 0,
                        ];
                    }
                }
            } catch (\Throwable) {
                $coins = [];
            }

            $links = [
                ['label' => 'Minha Conta', 'route' => 'user.panel', 'when' => true],
                ['label' => 'Troca de Moedas', 'route' => 'plugins.coin.index', 'when' => self::flag('user.exchange.active')],
                ['label' => 'Vender Personagem', 'route' => 'plugins.market.character.index', 'when' => self::flag('app.plugins.market_character.active')],
                ['label' => 'Mercado de Itens', 'route' => 'plugins.market.item.index', 'when' => self::flag('app.plugins.market_items.active')],
                ['label' => 'Reciclar Itens', 'route' => 'plugins.recycle.index', 'when' => self::flag('app.plugins.recycle.active')],
                ['label' => 'Sair da Conta', 'route' => 'user.logout', 'when' => true],
            ];

            return [
                'name'    => (string) ($user->memb_name ?? ''),
                'plan'    => $plan,
                'expires' => $expires,
                'coins'   => $coins,
                'links'   => self::links($links),
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return list<array<string, mixed>> */
    private static function shell_events(string $key): array
    {
        $list = self::config_value($key, []);

        if (!is_array($list)) {
            return [];
        }

        $events = [];

        foreach ($list as $event) {
            if (!is_array($event)) {
                continue;
            }

            $times = [];

            foreach ((array) ($event['times'] ?? []) as $time) {
                if (is_string($time) && str_contains($time, ':')) {
                    $times[] = $time;
                }
            }

            $events[] = [
                'name'   => (string) ($event['name'] ?? ''),
                'times'  => $times,
                'days'   => array_values(array_map('intval', (array) ($event['days'] ?? []))),
                'active' => ($event['active'] ?? true) !== false,
            ];
        }

        return $events;
    }

    /**
     * @param list<array{label: string, route: string, when: bool}> $items
     * @return list<array{label: string, route: string}>
     */
    private static function links(array $items): array
    {
        $links = [];

        foreach ($items as $item) {
            if (!$item['when'] || !self::has_route($item['route'])) {
                continue;
            }

            $links[] = [
                'label' => $item['label'],
                'route' => $item['route'],
            ];
        }

        return $links;
    }

    private static function has_route(string $name): bool
    {
        if (!container::has('router')) {
            return false;
        }

        $named = container::get('router')->get_named_routes();

        return is_array($named) && isset($named[$name]) && is_string($named[$name]) && $named[$name] !== '';
    }

    private static function flag(string $key): bool
    {
        return (bool) self::config_value($key, false);
    }

    private static function config_value(string $key, mixed $default = null): mixed
    {
        if (!function_exists('config')) {
            return $default;
        }

        try {
            return config($key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }
}
