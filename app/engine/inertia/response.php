<?php

namespace MUCRM\engine\inertia;

/**
 * Monta o objeto de página do protocolo e envia HTML ou JSON.
 */
final class response
{
    private bool $sent = false;

    private bool $clear_history = false;

    private bool $encrypt_history = false;

    /** @param array<string, mixed> $props */
    public function __construct(
        private manager $manager,
        private string $component,
        private array $props,
        private string $entry,
    ) {
    }

    public function clear_history(): self
    {
        $this->clear_history = true;

        return $this;
    }

    public function encrypt_history(bool $encrypt = true): self
    {
        $this->encrypt_history = $encrypt;

        return $this;
    }

    public function sent(): bool
    {
        return $this->sent;
    }

    /**
     * @param array<string, mixed>|null $server
     * @return array<string, mixed>
     */
    public function compile(?array $server = null): array
    {
        $server  = $server ?? $_SERVER;
        $props   = array_merge($this->manager->shared(), $this->props);
        $partial = $this->partial_state($server);

        if ($partial['active']) {
            $props = $this->filter_partial($props, $partial['only'], $partial['except']);
        }

        $deferred = [];
        $merge    = [];
        $props    = $this->resolve_props($props, $partial['active'], true, $deferred, $merge);

        $page = [
            'component'      => $this->component,
            'props'          => $props,
            'url'            => $this->request_uri($server),
            'version'        => $this->manager->version(),
            'clearHistory'   => $this->clear_history,
            'encryptHistory' => $this->encrypt_history,
        ];

        if ($deferred !== []) {
            $page['deferredProps'] = $deferred;
        }

        if ($merge !== []) {
            $page['mergeProps'] = array_values(array_unique($merge));
        }

        return $page;
    }

    public function send(): void
    {
        if ($this->sent) {
            return;
        }

        $this->sent = true;
        manager::mark_sent();

        $page  = $this->compile();
        $wants = manager::wants();

        if (!headers_sent()) {
            http_response_code(200);
            header('Vary: X-Inertia');

            if ($wants) {
                header('X-Inertia: true');
                header('Content-Type: application/json; charset=UTF-8');
            } else {
                header('Content-Type: text/html; charset=UTF-8');
            }
        }

        if ($wants) {
            echo json_encode(
                $this->encode_page($page),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            );

            return;
        }

        echo $this->render_root($page);
    }

    /** @param array<string, mixed> $server @return array{active: bool, only: list<string>, except: list<string>} */
    private function partial_state(array $server): array
    {
        $only   = $this->header_list($server, 'X-Inertia-Partial-Data');
        $except = $this->header_list($server, 'X-Inertia-Partial-Except');
        $target = $this->header($server, 'X-Inertia-Partial-Component');
        $wants  = strcasecmp($this->header($server, 'X-Inertia'), 'true') === 0;

        return [
            'active' => $wants && $target !== '' && $target === $this->component && ($only !== [] || $except !== []),
            'only'   => $only,
            'except' => $except,
        ];
    }

    /**
     * @param array<string, mixed> $props
     * @param list<string> $only
     * @param list<string> $except
     * @return array<string, mixed>
     */
    private function filter_partial(array $props, array $only, array $except): array
    {
        $always = [];

        foreach ($props as $key => $value) {
            if ($value instanceof always_prop) {
                $always[] = (string) $key;
            }
        }

        if ($only !== []) {
            $keep = array_flip(array_merge($only, $always));

            return array_intersect_key($props, $keep);
        }

        foreach ($except as $key) {
            if (!in_array($key, $always, true)) {
                unset($props[$key]);
            }
        }

        return $props;
    }

    /**
     * @param array<string, mixed> $props
     * @param array<string, list<string>> $deferred
     * @param list<string> $merge
     * @return array<string, mixed>
     */
    private function resolve_props(array $props, bool $partial, bool $top, array &$deferred, array &$merge): array
    {
        foreach ($props as $key => $value) {
            if ($value instanceof always_prop) {
                $value = $value->resolve();
            } elseif ($value instanceof lazy_prop) {
                if (!$partial) {
                    unset($props[$key]);

                    continue;
                }

                $value = $value->resolve();
            } elseif ($value instanceof defer_prop) {
                if ($top && !$partial) {
                    $deferred[$value->group()][] = (string) $key;
                    unset($props[$key]);

                    continue;
                }

                $value = $value->resolve();
            } elseif ($value instanceof merge_prop) {
                if ($top) {
                    $merge[] = (string) $key;
                }

                $value = $value->resolve();
            } elseif ($value instanceof \Closure) {
                $value = $value();
            }

            if (is_array($value)) {
                $value = $this->resolve_props($value, $partial, false, $deferred, $merge);
            }

            $props[$key] = $value;
        }

        return $props;
    }

    /** @param array<string, mixed> $page @return array<string, mixed> */
    private function encode_page(array $page): array
    {
        if (($page['props'] ?? null) === []) {
            $page['props'] = new \stdClass();
        }

        return $page;
    }

    /** @param array<string, mixed> $page */
    private function render_root(array $page): string
    {
        $document_title = $this->document_title($page['props']);
        $routes_tag     = routes_manifest::tags();
        $assets         = vite::tags($this->entry);
        $assets_ready   = vite::ready($this->entry);
        $csrf           = function_exists('csrf_token') ? csrf_token() : '';
        $page_json      = json_encode(
            $this->encode_page($page),
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_HEX_TAG
            | JSON_HEX_APOS
            | JSON_HEX_AMP
            | JSON_HEX_QUOT
            | JSON_THROW_ON_ERROR
        );

        $root = $this->manager->root_view_path();

        if (!is_file($root)) {
            throw new \RuntimeException('Root view do Inertia não encontrada.');
        }

        ob_start();
        include $root;

        return (string) ob_get_clean();
    }

    /** @param array<string, mixed> $props */
    private function document_title(array $props): string
    {
        if (isset($props['title']) && is_string($props['title']) && $props['title'] !== '') {
            return $props['title'];
        }

        $session = $_SESSION['__page_title'] ?? '';

        if (is_string($session) && $session !== '') {
            return $session;
        }

        if (function_exists('config')) {
            return (string) config('app.server.name', 'MUCRM');
        }

        return 'MUCRM';
    }

    /** @param array<string, mixed> $server */
    private function request_uri(array $server): string
    {
        $uri = (string) ($server['REQUEST_URI'] ?? '/');

        return $uri !== '' ? $uri : '/';
    }

    /** @param array<string, mixed> $server */
    private function header(array $server, string $name): string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));

        return trim((string) ($server[$key] ?? ''));
    }

    /** @param array<string, mixed> $server @return list<string> */
    private function header_list(array $server, string $name): array
    {
        $raw = $this->header($server, $name);

        if ($raw === '') {
            return [];
        }

        $items = [];

        foreach (explode(',', $raw) as $item) {
            $item = trim($item);

            if ($item !== '') {
                $items[] = $item;
            }
        }

        return $items;
    }
}
