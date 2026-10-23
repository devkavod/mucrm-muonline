<?php

namespace MUCRM\engine\inertia;

use MUCRM\engine\eloquent\container;
use MUCRM\engine\support\facades\uri;
use MUCRM\engine\support\url_manager;

/**
 * Manifesto estático da Engine: rotas nomeadas e bases de mídia.
 *
 * O arquivo fica em storage/framework/cache/inertia. O HTML pede esse
 * arquivo uma vez, por uma rota da Engine, antes dos módulos. Navegações
 * Inertia não reenviam o conteúdo. O hash muda quando uma rota, a base
 * do site, o tema ou o caminho de plugin muda.
 */
final class routes_manifest
{
    public static function register(): void
    {
        uri::get('/_mucrm/routes/{hash:string}', [self::class, 'deliver']);
    }

    public function deliver(string $hash): string
    {
        if (!preg_match('/^[a-f0-9]{16}$/', $hash)) {
            http_response_code(404);

            return '';
        }

        $file = self::directory() . '/routes-' . $hash . '.js';

        if (!is_file($file)) {
            http_response_code(404);

            return '';
        }

        if (!headers_sent()) {
            header('Content-Type: application/javascript; charset=UTF-8');
            header('Cache-Control: public, max-age=31536000, immutable');
            header('X-Content-Type-Options: nosniff');
        }

        return (string) file_get_contents($file);
    }

    public static function tags(): string
    {
        $src  = self::publish();
        $base = json_encode(
            rtrim(url_manager::get_base_url(), '/'),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
        );

        return '<script src="' . e($src) . '"></script>' . "\n"
            . '<script>window.__MUCRM_BASE=' . $base . ';</script>';
    }

    public static function publish(): string
    {
        $body = self::body();
        $hash = substr(hash('sha256', $body), 0, 16);
        $name = 'routes-' . $hash . '.js';
        $dir  = self::directory();
        $file = $dir . '/' . $name;

        if (!is_file($file)) {
            $tmp = $dir . '/' . $name . '.' . bin2hex(random_bytes(4)) . '.tmp';

            if (file_put_contents($tmp, $body, LOCK_EX) === false) {
                throw new \RuntimeException('Não foi possível gravar o manifesto de rotas.');
            }

            if (!rename($tmp, $file)) {
                @unlink($tmp);

                if (!is_file($file)) {
                    throw new \RuntimeException('Não foi possível publicar o manifesto de rotas.');
                }
            }

            self::prune($dir, $name);
        }

        return base_url('_mucrm/routes/' . $hash);
    }

    private static function body(): string
    {
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR;

        return 'window.__MUCRM_ROUTES=' . json_encode(self::named(), $flags | JSON_FORCE_OBJECT) . ";\n"
            . 'window.__MUCRM_MEDIA=' . json_encode(self::media(), $flags) . ";\n";
    }

    /** @return array{public: string, resource: string, theme: string, plugin: string} */
    private static function media(): array
    {
        return [
            'public'   => rtrim(function_exists('src') ? src('') : '', '/'),
            'resource' => rtrim(function_exists('resource') ? resource('') : '', '/'),
            'theme'    => rtrim(function_exists('theme_src') ? theme_src('') : '', '/'),
            'plugin'   => function_exists('plugin_src') ? plugin_src('__PLUGIN__', '__FILE__') : '',
        ];
    }

    /** @return array<string, string> */
    private static function named(): array
    {
        if (!container::has('router')) {
            return [];
        }

        $named  = container::get('router')->get_named_routes();
        $routes = [];

        if (is_array($named)) {
            foreach ($named as $name => $uri) {
                if (is_string($name) && $name !== '' && is_string($uri) && $uri !== '') {
                    $routes[$name] = $uri;
                }
            }
        }

        ksort($routes, SORT_STRING);

        return $routes;
    }

    private static function directory(): string
    {
        $dir = rtrim(str_replace('\\', '/', base_path('storage/framework/cache/inertia')), '/');

        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Não foi possível criar storage/framework/cache/inertia.');
        }

        return $dir;
    }

    private static function prune(string $dir, string $keep): void
    {
        foreach (glob($dir . '/routes-*.js') ?: [] as $old) {
            if (basename($old) !== $keep) {
                @unlink($old);
            }
        }

        foreach (glob($dir . '/*.tmp') ?: [] as $tmp) {
            @unlink($tmp);
        }
    }
}
