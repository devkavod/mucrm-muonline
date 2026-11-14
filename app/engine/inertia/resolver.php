<?php

namespace MUCRM\engine\inertia;

use MUCRM\engine\template\view;

/**
 * Localiza a página React no tema da requisição.
 *
 * Página do site: themes/{tema}/react/pages.
 * Página de plugin: app/modules/{plugin}/views/react.
 * Sobrescrita do tema: themes/{tema}/react/modules/{plugin}/, sem a pasta views.
 * Não usa o fallback default das views .mucrm.php.
 * Layout compartilhado (panels.admin._layouts.app): só esse tema.
 */
final class resolver
{
    /**
     * @return array{component: string, theme: string, entry: string, page: string}
     */
    public static function locate(string $component, ?string $layout = null): array
    {
        $relative = self::component_path($component);
        $themes   = self::directories($layout);
        $found    = self::find_theme_page($relative, $themes) ?? self::find_module_page($relative, $themes);

        if ($found !== null) {
            return $found;
        }

        $list = implode(', ', $themes);

        throw new \RuntimeException("Página Inertia [{$component}] não encontrada. Temas consultados: {$list}.");
    }

    /**
     * Página do próprio tema: themes/{tema}/react/pages.
     *
     * @param list<string> $themes
     * @return array{component: string, theme: string, entry: string, page: string}|null
     */
    private static function find_theme_page(string $relative, array $themes): ?array
    {
        foreach ($themes as $theme) {
            $front = self::frontend($theme);

            foreach ($front['extensions'] as $extension) {
                $page = 'themes/' . $theme . '/' . $front['dir'] . '/pages/' . $relative . '.' . $extension;

                if (!self::inside_themes($page) || !is_file(self::absolute($page))) {
                    continue;
                }

                return self::located($relative, $theme, $page);
            }
        }

        return null;
    }

    /**
     * Plugin: sobrescrita em themes/{tema}/react/modules/{plugin}/,
     * senão app/modules/{plugin}/views/react.
     *
     * @param list<string> $themes
     * @return array{component: string, theme: string, entry: string, page: string}|null
     */
    private static function find_module_page(string $relative, array $themes): ?array
    {
        $parts = explode('/', $relative);
        $slug  = strtolower($parts[0] ?? '');

        if (count($parts) < 2 || !preg_match('/^[a-z][a-z0-9_]*$/', $slug)) {
            return null;
        }

        if (!is_dir(self::absolute('app/modules/' . $slug . '/views'))) {
            return null;
        }

        $rest = implode('/', array_slice($parts, 1));
        $name = $slug . '/' . $rest;

        foreach ($themes as $theme) {
            $front = self::frontend($theme);

            foreach ($front['extensions'] as $extension) {
                $page = 'themes/' . $theme . '/' . $front['dir'] . '/modules/' . $slug . '/' . $rest . '.' . $extension;

                if (!self::inside_themes($page) || !is_file(self::absolute($page))) {
                    continue;
                }

                return self::located($name, $theme, $page);
            }
        }

        foreach ($themes as $theme) {
            $front = self::frontend($theme);

            foreach ($front['extensions'] as $extension) {
                $page = 'app/modules/' . $slug . '/views/' . $front['dir'] . '/' . $rest . '.' . $extension;

                if (!self::inside_module_react($page) || !is_file(self::absolute($page))) {
                    continue;
                }

                return self::located($name, $theme, $page);
            }
        }

        return null;
    }

    /**
     * @return array{component: string, theme: string, entry: string, page: string}
     */
    private static function located(string $component, string $theme, string $page): array
    {
        $entry = $theme === self::active_theme()
            ? (self::stack($theme) === 'vue' ? 'app/engine/inertia/app.js' : 'app/engine/inertia/app.jsx')
            : 'themes/' . $theme . '/react/app.jsx';

        if ($entry === 'app/engine/inertia/app.jsx' || $entry === 'app/engine/inertia/app.js') {
            if (!is_file(self::absolute($entry))) {
                throw new \RuntimeException('A entrada do frontend da Engine não foi encontrada.');
            }
        } elseif (!self::inside_themes($entry) || !is_file(self::absolute($entry))) {
            throw new \RuntimeException("O tema [{$theme}] tem a página [{$component}] sem react/app.jsx.");
        }

        return [
            'component' => $component,
            'theme'     => $theme,
            'entry'     => $entry,
            'page'      => $page,
        ];
    }

    private static function inside_module_react(string $relative): bool
    {
        $relative = str_replace('\\', '/', $relative);

        if (!preg_match('#^app/modules/([a-z0-9_]+)/views/(react|vue)/#', $relative) || str_contains($relative, '..')) {
            return false;
        }

        $root = realpath(self::absolute('app/modules'));

        if ($root === false) {
            return false;
        }

        $root   = rtrim(str_replace('\\', '/', $root), '/');
        $target = self::absolute($relative);
        $real   = realpath($target);

        if ($real === false) {
            $real = realpath(dirname($target));

            if ($real === false) {
                return false;
            }

            $real .= DIRECTORY_SEPARATOR . basename($target);
        }

        $real = str_replace('\\', '/', $real);

        return $real === $root || str_starts_with($real, $root . '/');
    }

    /**
     * Tema público, ou o tema do layout quando ele aponta para uma pasta compartilhada.
     *
     * @return list<string>
     */
    public static function directories(?string $layout = null): array
    {
        $shared = self::shared_theme($layout);

        if ($shared !== null) {
            return [$shared];
        }

        return [self::active_theme()];
    }

    /**
     * react ou vue. Uma pasta só decide. As duas juntas usam inertia.stack.
     */
    public static function stack(string $theme): string
    {
        $vue   = is_dir(self::absolute('themes/' . $theme . '/vue'));
        $react = is_dir(self::absolute('themes/' . $theme . '/react'));

        if ($vue && !$react) {
            return 'vue';
        }

        if ($react && !$vue) {
            return 'react';
        }

        $configured = function_exists('config') ? (string) config('inertia.stack', 'react') : 'react';

        return $configured === 'vue' ? 'vue' : 'react';
    }

    /**
     * @return array{dir: string, extensions: list<string>}
     */
    private static function frontend(string $theme): array
    {
        if (self::stack($theme) === 'vue') {
            return ['dir' => 'vue', 'extensions' => ['vue']];
        }

        return ['dir' => 'react', 'extensions' => ['jsx', 'tsx']];
    }

    /**
     * Nome da pasta do tema público ativo (config system.theme).
     */
    public static function active_theme(): string
    {
        $theme = function_exists('config') ? (string) config('system.theme', '') : '';
        $theme = trim($theme);

        if ($theme === '' || !preg_match('/^[A-Za-z][A-Za-z0-9_-]*$/', $theme)) {
            throw new \RuntimeException('system.theme inválido para localizar o React.');
        }

        return $theme;
    }

    public static function inside_themes(string $relative): bool
    {
        $relative = str_replace('\\', '/', $relative);

        if (!str_starts_with($relative, 'themes/') || str_contains($relative, '..')) {
            return false;
        }

        $themes = realpath(self::absolute('themes'));

        if ($themes === false) {
            return false;
        }

        $themes = rtrim(str_replace('\\', '/', $themes), '/');
        $target = self::absolute($relative);
        $real   = realpath($target);

        if ($real === false) {
            $real = realpath(dirname($target));

            if ($real === false) {
                return false;
            }

            $real .= DIRECTORY_SEPARATOR . basename($target);
        }

        $real = str_replace('\\', '/', $real);

        return $real === $themes || str_starts_with($real, $themes . '/');
    }

    private static function component_path(string $component): string
    {
        $component = str_replace('\\', '/', trim($component));
        $component = (string) preg_replace('/\.(jsx|tsx|vue)$/i', '', $component);
        $component = str_replace('.', '/', $component);

        if ($component === '' || str_contains($component, '..') || str_starts_with($component, '/')) {
            throw new \RuntimeException('Nome de página Inertia inválido.');
        }

        foreach (explode('/', $component) as $part) {
            if (!preg_match('/^[A-Za-z][A-Za-z0-9_-]*$/', $part)) {
                throw new \RuntimeException('Nome de página Inertia inválido.');
            }
        }

        return $component;
    }

    private static function shared_theme(?string $layout): ?string
    {
        $layout = trim(str_replace('\\', '/', (string) $layout), './');

        if ($layout === '' || str_starts_with($layout, '_layouts') || str_starts_with($layout, 'layouts.') || str_starts_with($layout, 'layouts/')) {
            return null;
        }

        $parts = explode('.', $layout);
        $first = strtolower($parts[0] ?? '');

        if ($first === '' || !preg_match('/^[a-z][a-z0-9_]*$/', $first)) {
            return null;
        }

        foreach (view::theme_stack() as $theme) {
            if (strtolower($theme) === $first) {
                return null;
            }
        }

        if (!is_dir(self::absolute('themes/' . $first))) {
            return null;
        }

        $accumulated = [];
        $matched     = null;

        foreach ($parts as $part) {
            if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $part)) {
                break;
            }

            if (str_starts_with($part, '_') || in_array(strtolower($part), ['assets', 'modules', 'react'], true)) {
                break;
            }

            $accumulated[] = $part;
            $relative      = 'themes/' . implode('/', $accumulated);

            if (!is_dir(self::absolute($relative))) {
                break;
            }

            if (is_dir(self::absolute($relative . '/_layouts')) || is_dir(self::absolute($relative . '/react'))) {
                $matched = implode('/', $accumulated);
            }
        }

        return $matched;
    }

    private static function absolute(string $relative): string
    {
        $relative = ltrim(str_replace('\\', '/', $relative), '/');

        if (function_exists('base_path')) {
            return base_path($relative);
        }

        $root = defined('MUCRM_BASE_PATH') ? (string) MUCRM_BASE_PATH : '';

        return rtrim(str_replace('\\', '/', $root), '/') . '/' . $relative;
    }
}
