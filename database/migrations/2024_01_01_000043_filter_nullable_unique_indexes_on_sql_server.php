<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\schema;

/**
 * SQL Server: índices únicos de colunas nullable passam a ser FILTRADOS.
 *
 * No SQL Server um índice (ou constraint) único comum aceita só UM NULL. Em bancos
 * instalados antes desta correção isso afetava:
 *  - mucrm_jobs.signature: jobs comuns têm signature NULL, então só UM job podia ficar
 *    pendente na fila; os seguintes eram recusados e queue::push() devolvia false
 *    (o job se perdia sem erro).
 *  - mucrm_donations.external_reference: só UMA doação podia ficar sem referência externa.
 *
 * A troca é pelo índice filtrado (WHERE coluna IS NOT NULL), que é o que o Schema Builder
 * gera agora para unique() em coluna nullable. Valores preenchidos continuam únicos.
 *
 * MySQL / PostgreSQL já aceitam vários NULL: nada muda. Idempotente: só troca o que ainda
 * estiver sem filtro, seja constraint ou índice, qualquer que seja o nome.
 */
return new class extends migration
{
    /** @var list<array{string, string}> Tabela e coluna nullable com valor único. */
    private const COLUMNS = [
        ['mucrm_jobs', 'signature'],
        ['mucrm_donations', 'external_reference'],
    ];

    public function up(): void
    {
        if (!$this->is_sql_server()) {
            return;
        }

        foreach (self::COLUMNS as [$table, $column]) {
            if (!schema::has_table($table) || !schema::has_column($table, $column)) {
                continue;
            }

            foreach ($this->unfiltered_unique_indexes($table, $column) as $index) {
                \DB::statement((int) $index->is_unique_constraint === 1
                    ? "ALTER TABLE [{$table}] DROP CONSTRAINT [{$index->name}]"
                    : "DROP INDEX [{$index->name}] ON [{$table}]");
            }

            if (!$this->has_filtered_unique_index($table, $column)) {
                \DB::statement(
                    "CREATE UNIQUE INDEX [{$table}_{$column}_unique] ON [{$table}] ([{$column}]) WHERE [{$column}] IS NOT NULL"
                );
            }
        }
    }

    /**
     * Sem volta: o índice sem filtro é o defeito corrigido aqui, não um estado a restaurar.
     */
    public function down(): void
    {
    }

    private function is_sql_server(): bool
    {
        return in_array((string) config('system.database.default'), ['sqlsrv', 'dblib'], true);
    }

    /**
     * Índices e constraints únicos, sem filtro, cuja única coluna é $column.
     *
     * @return list<object{name: string, is_unique_constraint: int}>
     */
    private function unfiltered_unique_indexes(string $table, string $column): array
    {
        return \DB::select(
            'SELECT i.name, i.is_unique_constraint
               FROM sys.indexes i
               JOIN sys.index_columns ic ON ic.object_id = i.object_id AND ic.index_id = i.index_id
               JOIN sys.columns c ON c.object_id = ic.object_id AND c.column_id = ic.column_id
              WHERE i.object_id = OBJECT_ID(?)
                AND i.is_unique = 1
                AND i.is_primary_key = 0
                AND i.has_filter = 0
                AND ic.is_included_column = 0
              GROUP BY i.name, i.is_unique_constraint
             HAVING COUNT(*) = 1 AND MAX(c.name) = ?',
            [$table, $column]
        );
    }

    private function has_filtered_unique_index(string $table, string $column): bool
    {
        return \DB::select(
            'SELECT 1 AS x
               FROM sys.indexes i
               JOIN sys.index_columns ic ON ic.object_id = i.object_id AND ic.index_id = i.index_id
               JOIN sys.columns c ON c.object_id = ic.object_id AND c.column_id = ic.column_id
              WHERE i.object_id = OBJECT_ID(?)
                AND i.is_unique = 1
                AND i.has_filter = 1
                AND c.name = ?',
            [$table, $column]
        ) !== [];
    }
};
