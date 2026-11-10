<?php

namespace MUCRM\shared\services;

use MUCRM\engine\support\uploaded_file;

/**
 * Banner personalizado dos perfis públicos (personagem e guild).
 * O arquivo é identificado pelo nome, em public/platform/banners/{char|guild}/.
 */
final class profile_banner
{
    private const MAX_WIDTH = 1600;

    public static function url(string $type, string $name): ?string
    {
        $path = self::path($type, $name);
        $file = base_path('public/' . $path);

        return is_file($file) ? src($path) . '?v=' . filemtime($file) : null;
    }

    public static function store(uploaded_file $file, string $type, string $name): bool
    {
        $size = getimagesize($file->get_real_path());

        if (!$size) {
            return false;
        }

        $scale = min(1, self::MAX_WIDTH / $size[0]);

        return (bool) $file->store_as_webp(
            'platform/banners/' . $type,
            basename(self::path($type, $name)),
            (int) round($size[0] * $scale),
            (int) round($size[1] * $scale),
            80
        );
    }

    public static function delete(string $type, string $name): bool
    {
        return uploaded_file::delete(self::path($type, $name));
    }

    private static function path(string $type, string $name): string
    {
        return 'platform/banners/' . $type . '/' . md5(mb_strtolower($name)) . '.webp';
    }
}
