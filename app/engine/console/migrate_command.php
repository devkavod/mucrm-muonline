<?php

namespace MUCRM\engine\console;

use MUCRM\engine\database\migrations\migrator;
use MUCRM\engine\database\migrations\migrator_exception;

final class migrate_command
{
    /**
     * @param list<string> $argv
     */
    public function handle(string $action, array $argv): int
    {
        $options = $this->parse_options($argv);
        $path    = $options['path'] ?? null;

        if (($options['force'] ?? false) !== true && $this->is_production()) {
            fwrite(STDERR, "Ambiente de produção: use --force para continuar.\n");

            return 1;
        }

        $migrator = new migrator($path);

        if (($options['pretend'] ?? false) === true) {
            $migrator->pretend(true);
        }

        try {
            match ($action) {
                'migrate' => $migrator->run(),
                'migrate:rollback' => $migrator->rollback((int) ($options['step'] ?? 1)),
                'migrate:reset' => $migrator->reset(),
                'migrate:refresh' => $migrator->refresh(),
                'migrate:fresh' => $migrator->fresh(),
                'migrate:status' => $this->print_status($migrator),
                default => throw new migrator_exception("Ação desconhecida: {$action}"),
            };
        } catch (migrator_exception $e) {
            fwrite(STDERR, 'ERRO: ' . $e->getMessage() . "\n");

            return 1;
        }

        foreach ($migrator->notes() as $note) {
            echo $note . "\n";
        }

        return 0;
    }

    private function print_status(migrator $migrator): void
    {
        $rows = $migrator->status();

        if ($rows === []) {
            echo "Nenhuma migration encontrada.\n";

            return;
        }

        echo str_pad('Migration', 60) . str_pad('Batch', 8) . "Status\n";
        echo str_repeat('-', 80) . "\n";

        foreach ($rows as $row) {
            echo str_pad($row['name'], 60)
                . str_pad((string) ($row['batch'] ?? '-'), 8)
                . $row['status'] . "\n";
        }
    }

    /**
     * @param list<string> $argv
     * @return array<string, mixed>
     */
    private function parse_options(array $argv): array
    {
        $options = [];

        foreach ($argv as $arg) {
            if ($arg === '--pretend') {
                $options['pretend'] = true;
            } elseif ($arg === '--force') {
                $options['force'] = true;
            } elseif (str_starts_with($arg, '--path=')) {
                $options['path'] = substr($arg, 7);
            } elseif (str_starts_with($arg, '--step=')) {
                $options['step'] = max(1, (int) substr($arg, 7));
            }
        }

        return $options;
    }

    private function is_production(): bool
    {
        $env = function_exists('config') ? (string) config('system.environment', 'local') : 'local';

        return strtolower($env) === 'production';
    }
}
