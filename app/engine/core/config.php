<?php

declare(strict_types = 1);

namespace MUCRM\engine\core;

/**
 * Carrega configurações PHP recursivamente de config/.
 */
final class config
{
    /** @var array<string, mixed> */
    private static array $items = [];

    public static function load(string $root): void
    {
        self::$items = [];

        $configPath = rtrim(str_replace('\\', '/', $root), '/');

        if (!is_dir($configPath)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($configPath, \FilesystemIterator::SKIP_DOTS)
        );

        /** @var \SplFileInfo $file */
        foreach ($iterator as $file) {
            if (!$file->isFile() || strtolower($file->getExtension()) !== 'php') {
                continue;
            }

            $absolute = str_replace('\\', '/', $file->getPathname());
            $relative = ltrim(substr($absolute, strlen($configPath)), '/');
            $key      = str_replace('/', '.', substr($relative, 0, -4));

            if ($key === '') {
                continue;
            }

            $value = require $absolute;
            self::dot_set($key, $value);
        }
    }

    public static function get(?string $key = null, mixed $default = null): mixed
    {
        if ($key === 'app.base_url') {
            return \MUCRM\engine\support\url_manager::get_base_url();
        }

        if ($key === 'app.domain') {
            return \MUCRM\engine\support\url_manager::get_domain();
        }

        if ($key === null || $key === '') {
            return self::$items;
        }

        $segments = explode('.', $key);
        $current  = self::$items;

        foreach ($segments as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return $default;
            }

            $current = $current[$segment];
        }

        return $current;
    }

    /** @param array<string, mixed> $value */
    private static function dot_set(string $key, array $value): void
    {
        self::$items[$key] = $value;
    }
}
