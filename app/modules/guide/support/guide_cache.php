<?php

namespace MUCRM\modules\guide\support;

use Closure;
use MUCRM\shared\services\platform_cache;

/**
 * Cache das páginas e menus do Guia (limpo a cada alteração no painel).
 */
class guide_cache
{
    public const BUCKET = 'guide';

    /** Valor em cache para $key; calcula com $callback se não houver. */
    public static function remember(string $key, Closure $callback): mixed
    {
        return platform_cache::remember(self::BUCKET, $key, $callback);
    }

    /** Esquece uma chave; sem $key, limpa o cache do Guia. */
    public static function forget(?string $key = null): void
    {
        if ($key === null) {
            // Limpa chaves conhecidas do guia (flush total do store seria agressivo demais).
            foreach (['nav_tree', 'home_stats', 'published_index'] as $k) {
                platform_cache::forget(self::BUCKET, $k);
            }

            return;
        }

        platform_cache::forget(self::BUCKET, $key);
    }

    /** Limpa todo o cache do Guia. */
    public static function flush_all(): void
    {
        self::forget(null);
        // Também limpa buscas em cache (prefixo search:)
        $dir = base_path('storage/framework/cache/platform');
        if (!is_dir($dir)) {
            return;
        }
        foreach (glob($dir . '/*.cache') ?: [] as $file) {
            $name = basename($file);
            if (str_contains($name, 'guide') || str_contains($name, md5(self::BUCKET))) {
                @unlink($file);
            }
        }
    }
}
