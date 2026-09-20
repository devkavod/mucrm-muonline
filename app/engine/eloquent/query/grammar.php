<?php

namespace MUCRM\engine\eloquent\query;

use MUCRM\engine\eloquent\builder;

/**
 * Classe abstrata grammar
 *
 * Define o contrato e a lógica compartilhada de compilação de queries SQL
 * para todos os bancos de dados suportados pelo Engine.
 *
 * Cada banco de dados concreto (SQL Server, MySQL) deve estender esta classe
 * e implementar os métodos abstratos que definem a sintaxe específica.
 *
 * ── Métodos implementados (compartilhados entre todos os bancos) ─────────────
 * - compileSelect(): Orquestra a compilação do SELECT completo.
 * - compileBaseSelect(): Monta SELECT + FROM + JOINs + WHERE + GROUP + ORDER.
 * - compileWheres(): Gera a cláusula WHERE com suporte a nested, IN, raw, EXISTS.
 * - compileOrderRaw(): Extrai a expressão ORDER BY pura para uso no ROW_NUMBER().
 *
 * ── Métodos abstratos (implementados por cada gramática) ─────────────────────
 * - wrap(): Escapa identificadores com o delimitador correto para cada banco.
 * - compileColumns(): Monta a lista de colunas do SELECT (com TOP N no SQL Server).
 * - compileLimitOffset(): Gera LIMIT/OFFSET para MySQL ou vazio para SQL Server.
 * - compileLock(): Gera a cláusula de lock pessímista (FOR UPDATE / WITH (UPDLOCK)).
 * - compileQueueNextJob(): SQL nativo para buscar o próximo job da fila.
 *
 * @package App\mucrm\engine\eloquent\query
 */
abstract class grammar
{
    /**
     * Monta a query SELECT completa, delegando o comportamento de limit/offset
     * para o método `compileLimitOffset` de cada gramática.
     */
    public function compile_select(builder $query): string
    {
        return $this->compile_base_select($query) . $this->compile_limit_offset($query);
    }

    /**
     * Monta a parte base do SELECT (colunas, FROM, JOINs, WHERE, GROUP BY, ORDER BY)
     * sem incluir limit/offset. Pode ser reutilizado por subclasses que precisam
     * envolver essa query em uma subquery (ex.: ROW_NUMBER no SQL Server 2008).
     */
    protected function compile_base_select(builder $query): string
    {
        $sql = $this->compile_columns($query);
        $sql .= " FROM " . $this->wrap($query->get_table());

        if (!empty($query->get_joins())) {
            $sql .= " " . implode(" ", $query->get_joins());
        }

        $sql .= $this->compile_wheres($query);

        if ($query->get_group()) {
            $sql .= $query->get_group();
        }

        if ($query->get_order()) {
            $sql .= $query->get_order();
        }

        return $sql;
    }

    /**
     * Retorna apenas a expressão ORDER BY sem espaço inicial (ex.: "ORDER BY [id] ASC").
     * Usado pelo SqlServerGrammar para compor o ROW_NUMBER() OVER (ORDER BY ...).
     * Se não houver ORDER BY definido, retorna um fallback por (SELECT NULL) para
     * compatibilidade com SQL Server 2008 (ROW_NUMBER exige ORDER BY obrigatório).
     */
    public function compile_order_raw(builder $query): string
    {
        $order = trim($query->get_order());

        if ($order !== '') {
            // Remove o prefixo " ORDER BY " e retorna só a expressão
            return preg_replace('/^\s*ORDER\s+BY\s+/i', '', $order);
        }

        // Fallback: ROW_NUMBER() exige ORDER BY — usa (SELECT NULL) como ordem neutra
        return '(SELECT NULL)';
    }

    abstract public function wrap(string $value): string;

    abstract public function compile_queue_next_job(): string;

    abstract protected function compile_columns(builder $query): string;

    abstract protected function compile_limit_offset(builder $query): string;

    /**
     * Compila a cláusula de lock pessímista ao final de um SELECT.
     *
     * É chamado pelo get() após compileSelect() e acrescenta ao SQL
     * a instrução de bloqueio específica de cada banco:
     *   - SQL Server: WITH (UPDLOCK, ROWLOCK)
     *   - MySQL:      FOR UPDATE
     *
     * Retorna string vazia quando useLock = false.
     */
    abstract public function compile_lock(builder $query): string;

    public function compile_wheres(builder $query): string
    {
        if (empty($query->get_wheres())) {
            return '';
        }

        $sqlParts = [];

        foreach ($query->get_wheres() as $index => $w) {
            $lead = ($index === 0) ? '' : " {$w['boolean']} ";

            switch ($w['type']) {

                case 'nested':
                    $inner      = $w['query']->compile_wheres_raw();
                    $sqlParts[] = "{$lead}({$inner})";

                    break;

                case 'in':
                    $placeholders = implode(',', array_fill(0, count($w['values']), '?'));
                    $sqlParts[]   = "{$lead}{$w['column']} IN ({$placeholders})";

                    break;

                case 'raw':
                    $sqlParts[] = "{$lead}{$w['sql']}";

                    break;

                case 'date':
                    $sqlParts[] = "{$lead}" . $this->compile_date_column($w['column']) . " {$w['operator']} ?";

                    break;

                case 'between':
                    $sqlParts[] = "{$lead}{$w['column']} BETWEEN ? AND ?";

                    break;

                case 'column':
                    $sqlParts[] = "{$lead}{$w['first']} = {$w['second']}";

                    break;

                case 'Exists':
                case 'NotExists':
                    $not = $w['type'] === 'NotExists' ? 'NOT ' : '';
                    $sub = $w['query'];

                    $subSql = $sub->to_sql();

                    $sqlParts[] = "{$lead}{$not}EXISTS ({$subSql})";

                    break;

                default:
                    $sqlParts[] = "{$lead}{$w['column']} {$w['operator']} ?";

                    break;
            }
        }

        return " WHERE " . implode('', $sqlParts);
    }

    /**
     * Extrai apenas a parte DATE de uma coluna datetime.
     * MySQL e PostgreSQL usam DATE(); SQL Server sobrescreve com CAST.
     */
    protected function compile_date_column(string $column): string
    {
        return "DATE({$column})";
    }
}
