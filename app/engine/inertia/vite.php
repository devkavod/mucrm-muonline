<?php

namespace MUCRM\engine\inertia;

/**
 * Tags do Vite: dev server (public/hot) ou manifest de produção.
 */
final class vite
{
    public static function ready(?string $entry = null): bool
    {
        $entry = self::entry($entry);

        return $entry !== '' && (self::dev_url() !== null || self::entry_chunk($entry) !== null);
    }

    public static function tags(?string $entry = null): string
    {
        $entry = self::entry($entry);

        if ($entry === '') {
            return '';
        }

        $dev = self::dev_url();

        if ($dev !== null) {
            $refresh = json_encode($dev . '/@react-refresh', JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

            return '<script type="module">'
                . 'import { injectIntoGlobalHook } from ' . $refresh . ';'
                . 'injectIntoGlobalHook(window);'
                . 'window.$RefreshReg$ = () => {};'
                . 'window.$RefreshSig$ = () => (type) => type;'
                . '</script>' . "\n"
                . '<script type="module" src="' . e($dev . '/@vite/client') . '"></script>' . "\n"
                . '<script type="module" src="' . e($dev . '/' . $entry) . '"></script>';
        }

        $chunk = self::entry_chunk($entry);

        if ($chunk === null) {
            return '';
        }

        $build = self::build_path();
        $html  = '';

        foreach ($chunk['css'] ?? [] as $css) {
            if (!is_string($css) || $css === '') {
                continue;
            }

            $html .= '<link rel="stylesheet" href="' . e(self::asset($build, $css)) . '">' . "\n";
        }

        $file = $chunk['file'] ?? '';

        if (is_string($file) && $file !== '') {
            $html .= '<script type="module" src="' . e(self::asset($build, $file)) . '"></script>';
        }

        return $html;
    }

    public static function manifest_path(): ?string
    {
        if (!function_exists('public_path')) {
            return null;
        }

        $path = public_path(self::build_path() . '/manifest.json');

        return is_string($path) && $path !== '' ? str_replace('\\', '/', $path) : null;
    }

    private static function dev_url(): ?string
    {
        if (!function_exists('public_path')) {
            return null;
        }

        $hot = public_path('hot');

        if (!is_string($hot) || !is_file($hot)) {
            return null;
        }

        $url = trim((string) file_get_contents($hot));

        if (!preg_match('#^https?://[A-Za-z0-9.\-:]+$#', $url)) {
            return null;
        }

        return rtrim($url, '/');
    }

    /** @return array<string, mixed>|null */
    private static function entry_chunk(string $entry): ?array
    {
        $path = self::manifest_path();

        if ($path === null || !is_file($path)) {
            return null;
        }

        $manifest = json_decode((string) file_get_contents($path), true);

        if (!is_array($manifest)) {
            return null;
        }

        $chunk = $manifest[$entry] ?? $manifest[str_replace('/', '\\', $entry)] ?? null;

        return is_array($chunk) ? $chunk : null;
    }

    /**
     * O site público usa a entrada da Engine.
     * Um painel com React próprio continua em themes/{tema}/react/app.jsx.
     */
    private static function entry(?string $entry): string
    {
        $entry = str_replace('\\', '/', trim((string) $entry));
        $entry = ltrim($entry, '/');

        if ($entry === 'app/engine/inertia/app.jsx' || $entry === 'app/engine/inertia/app.js') {
            return is_file(self::absolute($entry)) ? $entry : '';
        }

        if (!preg_match('#^themes(?:/[A-Za-z0-9_-]+){1,3}/react/app\.jsx$#', $entry)) {
            return '';
        }

        if (!resolver::inside_themes($entry) || !is_file(self::absolute($entry))) {
            return '';
        }

        return $entry;
    }

    private static function absolute(string $relative): string
    {
        if (function_exists('base_path')) {
            return base_path($relative);
        }

        $root = defined('MUCRM_BASE_PATH') ? (string) MUCRM_BASE_PATH : '';

        return rtrim(str_replace('\\', '/', $root), '/') . '/' . ltrim($relative, '/');
    }

    private static function build_path(): string
    {
        $path = function_exists('config')
            ? (string) config('inertia.vite.build_path', 'build')
            : 'build';

        $path = trim(str_replace('\\', '/', $path), '/');

        if (!preg_match('#^[A-Za-z0-9_./-]+$#', $path)) {
            return 'build';
        }

        return $path;
    }

    private static function asset(string $build, string $file): string
    {
        $relative = trim($build . '/' . ltrim($file, '/'), '/');

        return function_exists('src') ? src($relative) : '/' . $relative;
    }
}
