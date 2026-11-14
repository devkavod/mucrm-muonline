<?php

namespace MUCRM\engine\console;

use MUCRM\engine\database\migrations\migration_creator;
use MUCRM\engine\database\migrations\migrator_exception;

final class make_migration_command
{
    /**
     * @param list<string> $argv
     */
    public function handle(array $argv): int
    {
        $name   = null;
        $create = null;
        $table  = null;
        $path   = null;

        foreach (array_slice($argv, 2) as $arg) {
            if (str_starts_with($arg, '--create=')) {
                $create = substr($arg, 9);
            } elseif (str_starts_with($arg, '--table=')) {
                $table = substr($arg, 8);
            } elseif (str_starts_with($arg, '--path=')) {
                $path = substr($arg, 7);
            } elseif (!str_starts_with($arg, '--') && $name === null) {
                $name = $arg;
            }
        }

        if (($name === null || trim($name) === '') && is_string($create) && $create !== '') {
            $name = 'create_' . $create . '_table';
        }

        if (($name === null || trim($name) === '') && is_string($table) && $table !== '') {
            $name = 'update_' . $table . '_table';
        }

        if (!is_string($name) || trim($name) === '') {
            fwrite(STDERR, "Uso:\n");
            fwrite(STDERR, "  php mucrm make:migration --create=players\n");
            fwrite(STDERR, "  php mucrm make:migration create_players_table\n");
            fwrite(STDERR, "  php mucrm make:migration add_score_to_users\n");
            fwrite(STDERR, "  php mucrm make:migration add_score_to_users --table=users\n");
            fwrite(STDERR, "  php mucrm make:migration --table=users\n");

            return 1;
        }

        $isCreate = $create !== null
            || preg_match('/^create[_A-Z]/i', $name) === 1;

        try {
            $file = (new migration_creator())->create(
                $name,
                $path,
                $create ?? $table,
                $isCreate && $table === null
            );
        } catch (migrator_exception $e) {
            fwrite(STDERR, 'ERRO: ' . $e->getMessage() . "\n");

            return 1;
        }

        echo "Migration criada: {$file}\n";

        return 0;
    }
}
