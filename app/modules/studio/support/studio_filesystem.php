<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\support;

/**
 * Única classe do Studio que acessa o disco a partir de caminhos do cliente.
 * Todo caminho passa por studio_path_guard e studio_policy antes de qualquer operação.
 */
final class studio_filesystem
{
    private const MAX_ENTRIES = 2000;

    private const MAX_READ_BYTES = 2 * 1024 * 1024;

    /**
     * @param string|null $backupDir Pasta dos backups (padrão: storage/app/studio/backups). Informada apenas em testes.
     */
    public function __construct(
        private readonly studio_path_guard $guard = new studio_path_guard(),
        private readonly ?string $backupDir = null
    ) {
    }

    /**
     * Lista um diretório. Só devolve o que a política permite acessar; itens bloqueados
     * e links simbólicos não aparecem.
     *
     * @return array{path: string, entries: list<array{name: string, path: string, type: string}>, truncated: bool}
     */
    public function list(string $input): array
    {
        $relative = $this->guard->normalize($input);

        // Política antes de tocar o disco: não revela se o caminho bloqueado existe.
        if (!studio_policy::allows($relative, true)) {
            throw studio_exception::denied();
        }

        $directory = $this->guard->resolve_existing($relative);
        $names     = is_dir($directory) ? @scandir($directory) : false;

        if ($names === false) {
            throw studio_exception::denied();
        }

        $entries   = [];
        $truncated = false;

        foreach ($names as $name) {
            if ($name === '.' || $name === '..') {
                continue;
            }

            // Nomes que o guard não aceitaria não são endereçáveis: ficam ocultos.
            if (!mb_check_encoding($name, 'UTF-8') || !studio_path_guard::is_valid_segment($name)) {
                continue;
            }

            $full = $directory . '/' . $name;

            // Links (inclusive junctions do Windows) não são acessíveis, então nem aparecem.
            if (is_link($full) || !$this->guard->is_direct($full)) {
                continue;
            }

            $isDir = is_dir($full);
            $path  = $relative === '' ? $name : $relative . '/' . $name;

            if (!studio_policy::allows($path, $isDir)) {
                continue;
            }

            if (count($entries) >= self::MAX_ENTRIES) {
                $truncated = true;
                break;
            }

            $entries[] = [
                'name' => $name,
                'path' => $path,
                'type' => $isDir ? 'dir' : 'file',
            ];
        }

        usort($entries, static function (array $a, array $b): int {
            $aDir = $a['type'] === 'dir';
            $bDir = $b['type'] === 'dir';

            return $aDir === $bDir ? strnatcasecmp($a['name'], $b['name']) : ($aDir ? -1 : 1);
        });

        return [
            'path'      => $relative,
            'entries'   => $entries,
            'truncated' => $truncated,
        ];
    }

    /**
     * Lê um arquivo de texto (UTF-8) para o editor.
     *
     * O hash devolvido será exigido pelo salvamento (bloqueio otimista: se o arquivo
     * mudou no disco desde a leitura, o salvamento é recusado).
     *
     * @return array{path: string, name: string, content: string, size: int, modified: int, hash: string}
     */
    public function read(string $input): array
    {
        $relative = $this->guard->normalize($input);

        if ($relative === '' || !studio_policy::allows($relative, false)) {
            throw studio_exception::denied();
        }

        $file = $this->guard->resolve_existing($relative);

        if (!is_file($file)) {
            throw studio_exception::denied();
        }

        if (!is_readable($file)) {
            throw studio_exception::unreadable();
        }

        $size = @filesize($file);

        if ($size === false || $size > self::MAX_READ_BYTES) {
            throw studio_exception::too_large(self::MAX_READ_BYTES);
        }

        // Lê no máximo o limite + 1 byte: o arquivo pode ter crescido após o filesize().
        $content = @file_get_contents($file, false, null, 0, self::MAX_READ_BYTES + 1);

        if ($content === false) {
            throw studio_exception::unreadable();
        }

        if (strlen($content) > self::MAX_READ_BYTES) {
            throw studio_exception::too_large(self::MAX_READ_BYTES);
        }

        if (str_contains($content, "\0") || !mb_check_encoding($content, 'UTF-8')) {
            throw studio_exception::not_text();
        }

        return [
            'path'     => $relative,
            'name'     => basename($relative),
            'content'  => $content,
            'size'     => strlen($content),
            'modified' => (int) @filemtime($file),
            'hash'     => hash('sha256', $content),
        ];
    }

    /**
     * Salva um arquivo existente, somente com funções nativas do PHP.
     *
     * Fluxo: caminho e política → conteúdo (UTF-8, tamanho, sintaxe PHP) → bloqueio
     * otimista pelo hash lido → permissão da hospedagem → backup da versão anterior →
     * gravação (arquivo temporário + rename quando a pasta permite) → opcache.
     *
     * @return array{path: string, size: int, modified: int, hash: string}
     */
    public function write(string $input, string $content, string $baseHash): array
    {
        $relative = $this->guard->normalize($input);

        if ($relative === '' || !studio_policy::allows($relative, false)) {
            throw studio_exception::denied();
        }

        $file = $this->guard->resolve_existing($relative);

        if (!is_file($file)) {
            throw studio_exception::denied();
        }

        if (strlen($content) > self::MAX_READ_BYTES) {
            throw studio_exception::too_large(self::MAX_READ_BYTES);
        }

        if (str_contains($content, "\0") || !mb_check_encoding($content, 'UTF-8')) {
            throw studio_exception::not_text();
        }

        // Erro de sintaxe num .php (rotas, views, handlers) derrubaria o site.
        if (str_ends_with(strtolower($relative), '.php')) {
            try {
                token_get_all($content, TOKEN_PARSE);
            } catch (\ParseError $e) {
                throw studio_exception::syntax($e->getMessage(), $e->getLine());
            }
        }

        clearstatcache(true, $file);
        $current = @file_get_contents($file);

        if ($current === false) {
            throw studio_exception::unreadable();
        }

        if (!hash_equals(hash('sha256', $current), $baseHash)) {
            throw studio_exception::conflict();
        }

        if (!is_writable($file)) {
            throw studio_exception::not_writable();
        }

        $this->backup($relative, $current);
        $this->replace($file, $content);

        if (function_exists('opcache_invalidate') && str_ends_with(strtolower($relative), '.php')) {
            @opcache_invalidate($file, true);
        }

        clearstatcache(true, $file);

        return [
            'path'     => $relative,
            'size'     => strlen($content),
            'modified' => (int) @filemtime($file),
            'hash'     => hash('sha256', $content),
        ];
    }

    /** Guarda a versão anterior em storage/app/studio/backups/AAAA-MM-DD/. */
    private function backup(string $relative, string $content): void
    {
        $dir  = rtrim($this->backupDir ?? storage_path('app/studio/backups'), '/') . '/' . date('Y-m-d');
        $name = str_replace('/', '__', $relative) . '.' . date('His') . '-' . substr(hash('sha256', $content), 0, 8) . '.bak';

        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw studio_exception::backup_failed();
        }

        if (@file_put_contents($dir . '/' . $name, $content, LOCK_EX) !== strlen($content)) {
            throw studio_exception::backup_failed();
        }
    }

    /**
     * Substitui o conteúdo do arquivo. Se a pasta permitir, grava num temporário ao lado
     * e troca com rename (o arquivo nunca fica pela metade); senão, grava direto com LOCK_EX.
     */
    private function replace(string $file, string $content): void
    {
        $dir = dirname($file);

        if (is_writable($dir)) {
            $temp = $dir . '/.studio-' . bin2hex(random_bytes(6)) . '.tmp';
            $perms = @fileperms($file);

            if (@file_put_contents($temp, $content, LOCK_EX) === strlen($content)) {
                if ($perms !== false) {
                    @chmod($temp, $perms & 0777);
                }

                if (@rename($temp, $file)) {
                    return;
                }
            }

            @unlink($temp);
        }

        if (@file_put_contents($file, $content, LOCK_EX) !== strlen($content)) {
            throw studio_exception::not_writable();
        }
    }
}
