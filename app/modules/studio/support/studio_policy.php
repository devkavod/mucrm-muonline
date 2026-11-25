<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\support;

/**
 * Política fixa de acesso do Studio (ver app/modules/studio/ARCHITECTURE.md).
 *
 * Fica em código, e não em config/, para que as regras de segurança acompanhem
 * o módulo e não possam ser afrouxadas por configuração.
 *
 * Nega por padrão: só é permitido o que está em uma zona (ou é pasta de navegação)
 * e não cai em nenhuma regra de bloqueio. O que não é permitido não aparece no
 * explorador e não pode ser acessado.
 *
 * Os caminhos são comparados em minúsculas: no Windows isso reflete o sistema
 * de arquivos; no Linux é mais restritivo, o que é aceitável.
 */
final class studio_policy
{
    /** Pastas apenas de navegação: listáveis para chegar às zonas. */
    private const NAVIGATION = ['', 'app', 'app/modules', 'bootstrap', 'themes'];

    /** Zonas permitidas ("*" = qualquer nome naquele segmento). */
    private const ZONES = [
        'app/http',
        'app/modules/*',
        'app/shared',
        'bootstrap/helpers.php',
        'config',
        'database',
        'routes',
        'themes/*',
    ];

    /** Bloqueados mesmo estando dentro de uma zona. */
    private const BLOCKED = [
        'app/modules/studio',   // o próprio Studio
        'config/system.php',    // licença, banco de dados e e-mail
    ];

    /** Nomes bloqueados em qualquer profundidade (dotfiles são tratados à parte). */
    private const BLOCKED_NAMES = ['node_modules', 'error_log', 'php.ini', 'web.config'];

    /** Extensões de arquivo bloqueadas (segredos, dumps, backups, executáveis). */
    private const BLOCKED_EXTENSIONS = [
        'env', 'log', 'cache', 'sql', 'sqlite', 'db', 'mdb', 'bak', 'backup', 'old', 'swp',
        'zip', 'rar', '7z', 'gz', 'tar', 'tgz', 'bz2', 'sh', 'bat', 'cmd', 'ps1', 'exe',
        'dll', 'pem', 'key', 'crt', 'cer', 'pfx', 'p12', 'phar',
    ];

    /**
     * Informa se um caminho relativo (já normalizado pelo studio_path_guard) é acessível.
     */
    public static function allows(string $relative, bool $isDir): bool
    {
        $path     = mb_strtolower($relative, 'UTF-8');
        $segments = $path === '' ? [] : explode('/', $path);
        $last     = count($segments) - 1;

        foreach ($segments as $index => $segment) {
            if (self::is_blocked_segment($segment, $index === $last && !$isDir)) {
                return false;
            }
        }

        foreach (self::BLOCKED as $blocked) {
            if ($path === $blocked || str_starts_with($path, $blocked . '/')) {
                return false;
            }
        }

        if ($isDir && in_array($path, self::NAVIGATION, true)) {
            return true;
        }

        return self::in_zone($segments);
    }

    private static function is_blocked_segment(string $segment, bool $isFile): bool
    {
        if (str_starts_with($segment, '.') || in_array($segment, self::BLOCKED_NAMES, true)) {
            return true;
        }

        if ($isFile && str_contains($segment, '.')) {
            $extension = substr($segment, strrpos($segment, '.') + 1);

            return in_array($extension, self::BLOCKED_EXTENSIONS, true);
        }

        return false;
    }

    /** @param list<string> $segments */
    private static function in_zone(array $segments): bool
    {
        foreach (self::ZONES as $zone) {
            $pattern = explode('/', $zone);

            if (count($segments) < count($pattern)) {
                continue;
            }

            foreach ($pattern as $index => $part) {
                if ($part !== '*' && $part !== $segments[$index]) {
                    continue 2;
                }
            }

            return true;
        }

        return false;
    }
}
