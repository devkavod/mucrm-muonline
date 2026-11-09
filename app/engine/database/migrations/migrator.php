<?php

namespace MUCRM\engine\database\migrations;

use MUCRM\engine\schema\schema;

final class migrator
{
    private repository $repository;

    private string $path;

    private bool $pretend = false;

    /** @var list<string> */
    private array $notes = [];

    public function __construct(?string $path = null)
    {
        $this->repository = new repository();
        $this->path       = $path ?? base_path('database/migrations');
    }

    public function set_path(string $path): self
    {
        $this->path = $path;

        return $this;
    }

    public function pretend(bool $value = true): self
    {
        $this->pretend = $value;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function notes(): array
    {
        return $this->notes;
    }

    /**
     * @return list<string> names ran
     */
    public function run(?array $files = null): array
    {
        $this->guard_production();
        $this->repository->ensure_table();

        $files   = $files ?? $this->pending();
        $ran     = [];
        $batch   = $this->repository->get_last_batch_number() + 1;

        if ($files === []) {
            $this->note('Nothing to migrate.');

            return [];
        }

        foreach ($files as $file) {
            $name = $this->migration_name($file);
            $this->note(($this->pretend ? 'Pretending to run: ' : 'Migrating: ') . $name);

            if ($this->pretend) {
                schema::pretend(true);
            }

            try {
                $migration = $this->resolve($file);
                $migration->up();

                if ($this->pretend) {
                    foreach (schema::pretend_sql() as $sql) {
                        $this->note('  ' . $sql);
                    }
                    schema::pretend(false);
                } else {
                    $this->repository->log($name, $batch);
                }

                $ran[] = $name;
                $this->note(($this->pretend ? 'Pretended: ' : 'Migrated:  ') . $name);
            } catch (\Throwable $e) {
                schema::pretend(false);
                throw new migrator_exception(
                    "Falha ao executar migration [{$name}]: " . $e->getMessage(),
                    (int) $e->getCode(),
                    $e
                );
            }
        }

        return $ran;
    }

    /**
     * @return list<string>
     */
    public function rollback(int $steps = 1): array
    {
        $this->guard_production();
        $this->repository->ensure_table();

        $rolled = [];

        for ($i = 0; $i < max(1, $steps); $i++) {
            $batch = $this->repository->get_last_batch_number();

            if ($batch === 0) {
                if ($rolled === []) {
                    $this->note('Nothing to rollback.');
                }

                break;
            }

            foreach ($this->repository->get_migrations_by_batch($batch) as $name) {
                $file = $this->find_file($name);

                if ($file === null) {
                    throw new migrator_exception("Arquivo da migration [{$name}] não encontrado para rollback.");
                }

                $this->note(($this->pretend ? 'Pretending to rollback: ' : 'Rolling back: ') . $name);

                if ($this->pretend) {
                    schema::pretend(true);
                }

                try {
                    $migration = $this->resolve($file);
                    $migration->down();

                    if ($this->pretend) {
                        foreach (schema::pretend_sql() as $sql) {
                            $this->note('  ' . $sql);
                        }
                        schema::pretend(false);
                    } else {
                        $this->repository->delete($name);
                    }

                    $rolled[] = $name;
                    $this->note(($this->pretend ? 'Pretended rollback: ' : 'Rolled back:  ') . $name);
                } catch (\Throwable $e) {
                    schema::pretend(false);
                    throw new migrator_exception(
                        "Falha no rollback de [{$name}]: " . $e->getMessage(),
                        (int) $e->getCode(),
                        $e
                    );
                }
            }
        }

        return $rolled;
    }

    /**
     * @return list<string>
     */
    public function reset(): array
    {
        $this->guard_production();
        $batches = $this->repository->get_migration_batches();

        if ($batches === []) {
            $this->note('Nothing to rollback.');

            return [];
        }

        $count = count(array_unique(array_values($batches)));

        return $this->rollback($count);
    }

    /**
     * @return list<string>
     */
    public function refresh(): array
    {
        $this->reset();

        return $this->run();
    }

    /**
     * @return list<string>
     */
    public function fresh(): array
    {
        $this->guard_production();

        $tables = $this->list_tables();

        foreach ($tables as $table) {
            if ($table === repository::TABLE) {
                continue;
            }

            $this->note('Dropping: ' . $table);
            if (!$this->pretend) {
                schema::drop_if_exists($table);
            }
        }

        if (!$this->pretend) {
            $this->repository->delete_repository();
        }

        return $this->run();
    }

    /**
     * @return list<array{name: string, status: string, batch: int|null}>
     */
    public function status(): array
    {
        $this->repository->ensure_table();
        $ran     = $this->repository->get_migration_batches();
        $files   = $this->migration_files();
        $status  = [];

        foreach ($files as $file) {
            $name = $this->migration_name($file);
            $status[] = [
                'name'   => $name,
                'status' => array_key_exists($name, $ran) ? 'Ran' : 'Pending',
                'batch'  => $ran[$name] ?? null,
            ];
        }

        foreach ($ran as $name => $batch) {
            $found = false;

            foreach ($status as $row) {
                if ($row['name'] === $name) {
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $status[] = [
                    'name'   => $name,
                    'status' => 'Missing',
                    'batch'  => $batch,
                ];
            }
        }

        return $status;
    }

    /**
     * @return list<string> absolute paths
     */
    public function pending(): array
    {
        $this->repository->ensure_table();
        $ran = $this->repository->get_ran();

        return array_values(array_filter(
            $this->migration_files(),
            fn (string $file): bool => !in_array($this->migration_name($file), $ran, true)
        ));
    }

    /**
     * @return list<string>
     */
    public function migration_files(): array
    {
        if (!is_dir($this->path)) {
            return [];
        }

        $files = glob(rtrim($this->path, '/\\') . DIRECTORY_SEPARATOR . '*.php') ?: [];
        sort($files);

        return $files;
    }

    private function resolve(string $file): migration
    {
        $migration = require $file;

        if (!$migration instanceof migration) {
            throw new migrator_exception(
                "A migration [{$file}] deve retornar uma instância de " . migration::class
            );
        }

        return $migration;
    }

    private function migration_name(string $file): string
    {
        return pathinfo($file, PATHINFO_FILENAME);
    }

    private function find_file(string $name): ?string
    {
        foreach ($this->migration_files() as $file) {
            if ($this->migration_name($file) === $name) {
                return $file;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private function list_tables(): array
    {
        $driver = (string) config('system.database.default');
        $db     = \MUCRM\engine\database\connection::get_instance();

        if ($driver === 'mysql') {
            $rows = $db->select(
                'SELECT table_name AS name FROM information_schema.tables WHERE table_schema = DATABASE()'
            );
        } else {
            $rows = $db->select(
                "SELECT TABLE_NAME AS name FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'dbo' AND TABLE_TYPE = 'BASE TABLE'"
            );
        }

        return array_map(static fn (object $row): string => (string) ($row->name ?? $row->NAME ?? ''), $rows);
    }

    private function guard_production(): void
    {
        // Checked by CLI --force; migrator itself is open when force already applied.
    }

    private function note(string $message): void
    {
        $this->notes[] = $message;
    }
}
