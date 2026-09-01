<?php

namespace MUCRM\engine\eloquent\concerns;

use Closure;
use MUCRM\engine\eloquent\builder;

/**
 * Trait builds_queries
 *
 * Fornece a interface fluente de construção de queries SQL ao Query builder:
 * WHERE, OR WHERE, WHERE IN, WHERE EXISTS, WHERE RAW, JOIN, LEFT JOIN,
 * GROUP BY, ORDER BY (acumulativo), LIMIT e OFFSET.
 *
 * Utilizado exclusivamente por {@see \MUCRM\engine\eloquent\builder}.
 *
 * ── Propriedades herdadas de builder ──────────────────────────────────────────
 * @property array        $wheres    Condições WHERE registradas na query.
 * @property array        $bindings  Parâmetros vinculados (ís placeholders).
 * @property array        $joins     Cláusulas JOIN (INNER, LEFT) registradas.
 * @property array        $columns   Colunas do SELECT.
 * @property string       $order     Cláusula ORDER BY compilada (acumulativa).
 * @property string       $group     Cláusula GROUP BY compilada.
 * @property int|null     $limit     Número máximo de registros retornados.
 * @property int|null     $offset    Deslocamento inicial (paginacão).
 * @property string       $table     Nome da tabela principal da query.
 * @property string       $modelClass FQCN do model para hidratação.
 * @property mixed        $db        Conexão PDO.
 * @property \MUCRM\engine\eloquent\query\grammar $grammar Gramática SQL ativa.
 */
trait builds_queries
{
    use sanitize_identifier;
    use queries_relationships;

    /**
     * Adiciona uma condição principal WHERE à query.
     *
     * Aceita múltiplas assinaturas:
     * - `where('col', 'valor')` -> Assume operador '='
     * - `where('col', '>', 'valor')`
     * - `where(['col1' => 'val1', 'col2' => 'val2'])` -> Array associativo
     * - `where(function($query) { ... })` -> Subquery/agrupamento lógico
     *
     * @param string|array|Closure $column O nome da coluna, array associativo ou callback para subquery.
     * @param mixed $operator O operador (ex: '=', '>', 'LIKE') ou o valor caso haja apenas 2 argumentos.
     * @param mixed $value O valor a ser comparado.
     * @param string $boolean O operador lógico booleano ('AND' ou 'OR').
     * @return builder
     */
    public function where($column, $operator = null, $value = null, string $boolean = 'AND'): builder
    {
        /**
         * Lógica de atalho: Se vierem apenas 2 argumentos, o 2º é o valor e o operador é '='
         * Fazemos isso ANTES de qualquer sanitização.
         */
        if (func_num_args() === 2) {
            $value    = $operator;
            $operator = '=';
        }

        /**
         * Se for um Array, lidamos com a recursividade (usando nomes originais)
         */
        if (is_array($column)) {
            foreach ($column as $key => $val) {
                $this->where($key, '=', $val, $boolean);
            }

            return $this;
        }

        /**
         * Se for Closure (Nested), tratamos antes de sanitizar nomes
         */
        if ($column instanceof Closure) {
            return $this->add_nested_where($column, $this->sanitize_boolean($boolean));
        }

        /**
         * Com operador e coluna definidos, sanitizamos tudo
         */
        $column   = $this->sanitize_identifier($column);
        $operator = $this->sanitize_operator($operator);
        $boolean  = $this->sanitize_boolean($boolean);

        /**
         * @property array $wheres
         * @property array $bindings
         */
        $this->wheres[] = [
            'type'     => 'basic',
            'column'   => $column,
            'operator' => $operator,
            'boolean'  => $boolean,
        ];

        $this->bindings[] = $value;

        return $this;
    }

    /**
     * Adiciona uma condição "OR WHERE" à query.
     *
     * Aceita os mesmos parâmetros do método `where`, mas une as condições usando 'OR'.
     *
     * @param string|array|Closure $column O nome da coluna, array de condições ou callback de subquery.
     * @param mixed $operator O operador de comparação (opcional, assume '=' se $value não for informado).
     * @param mixed $value O valor para comparação.
     * @return builder
     */
    public function or_where($column, $operator = null, $value = null): builder
    {
        return $this->where($column, $operator, $value, 'OR');
    }

    /**
     * Adiciona uma condição "WHERE IN" à query.
     *
     * @param string $column O nome da coluna a ser filtrada.
     * @param array $values Array com os valores permitidos para a coluna.
     * @param string $boolean O operador lógico booleano ('AND' ou 'OR').
     * @return builder
     */
    public function where_in(string $column, array $values, string $boolean = 'AND'): builder
    {
        /**
         * Limpeza rigorosa: remove nulos, vazios e garante que são strings
         */
        $values = array_filter($values, function ($value) {
            return !is_null($value) && $value !== '';
        });

        /**
         * Se o array estiver vazio após o filtro, evitamos a query quebrada
         */
        if (empty($values)) {
            // Array vazio: usa raw SQL '1 = 0' (sempre falso) — sem binding orfão.
            $this->wheres[] = [
                'type'    => 'raw',
                'sql'     => '1 = 0',
                'boolean' => $boolean,
            ];

            return $this;
        }

        $column = $this->sanitize_identifier($column);

        /**
         * Adicionamos ao array de wheres
         */
        $this->wheres[] = [
            'type'    => 'in',
            'column'  => $column,
            'values'  => $values,
            'boolean' => $boolean,
        ];

        /**
         * Alimentamos os bindings
         */
        foreach ($values as $value) {
            $this->bindings[] = $value;
        }

        return $this;
    }

    /**
     * Adiciona uma condição para comparar duas colunas da tabela.
     *
     * @param string $first O nome da primeira coluna.
     * @param string $second O nome da segunda coluna para comparação.
     * @param string $boolean O operador lógico booleano ('AND' ou 'OR').
     * @return builder
     */
    public function where_column($first, $second, $boolean = 'AND'): builder
    {
        $this->wheres[] = [
            'type'    => 'column',
            'first'   => $this->sanitize_identifier($first),
            'second'  => $this->sanitize_identifier($second),
            'boolean' => $this->sanitize_boolean($boolean),
        ];

        return $this;
    }

    /**
     * Adiciona uma cláusula INNER JOIN à query.
     *
     * @param string $table A tabela a ser juntada.
     * @param string $first A primeira coluna de comparação (ex: 'users.id').
     * @param string $operator O operador da relação (ex: '=').
     * @param string $second A segunda coluna de comparação (ex: 'posts.user_id').
     * @return builder
     */
    public function join(string $table, string $first, string $operator, string $second): self
    {
        $table    = $this->sanitize_identifier($table);
        $first    = $this->sanitize_identifier($first);
        $second   = $this->sanitize_identifier($second);
        $operator = $this->sanitize_operator($operator);

        $this->joins[] = "INNER JOIN {$table} ON {$first} {$operator} {$second}";

        return $this;
    }

    /**
     * Adiciona uma cláusula LEFT JOIN à query.
     *
     * @param string $table A tabela a ser juntada à esquerda.
     * @param string $first A primeira coluna de comparação.
     * @param string $operator O operador da relação.
     * @param string $second A segunda coluna de comparação.
     * @return builder
     */
    public function left_join(string $table, string $first, string $operator, string $second): self
    {
        $table    = $this->sanitize_identifier($table);
        $first    = $this->sanitize_identifier($first);
        $second   = $this->sanitize_identifier($second);
        $operator = $this->sanitize_operator($operator);

        $this->joins[] = "LEFT JOIN {$table} ON {$first} {$operator} {$second}";

        return $this;
    }

    /**
     * Agrupa os resultados da query por uma ou mais colunas (GROUP BY).
     *
     * @param string|array $columns O nome da(s) coluna(s) a agrupar. Pode ser um array, string com vírgulas ou múltiplos argumentos.
     * @return builder
     */
    public function group_by($columns): self
    {
        // Se passar uma string com vírgulas, transformamos em array
        if (is_string($columns) && str_contains($columns, ',')) {
            $columns = explode(',', $columns);
        }

        $columns     = is_array($columns) ? $columns : func_get_args();
        $finalGroups = [];

        foreach ($columns as $column) {
            $finalGroups[] = $this->sanitize_identifier(trim($column));
        }

        // Monta a string final com as vírgulas e espaços corretos
        $this->group = " GROUP BY " . implode(", ", $finalGroups);

        return $this;
    }

    /**
     * Define a ordenação (ORDER BY) dos resultados.
     *
     * Chamadas múltiplas acumulam colunas separadas por vírgula:
     *   ->order_by('name')->order_by('id', 'DESC')
     *   → ORDER BY [name] ASC, [id] DESC
     *
     * @param string $column O nome da coluna para ordenar.
     * @param string $direction A direção da ordenação ('ASC' ou 'DESC').
     * @return builder
     */
    public function order_by(string $column, string $direction = 'ASC'): self
    {
        $column = $this->sanitize_identifier($column);

        $direction = in_array(strtoupper($direction), ['ASC', 'DESC'])
            ? strtoupper($direction)
            : 'ASC';

        if (empty($this->order)) {
            $this->order = " ORDER BY {$column} {$direction}";
        } else {
            // Acumula: substitui o prefixo e adiciona a nova coluna com vírgula
            $this->order .= ", {$column} {$direction}";
        }

        return $this;
    }

    /**
     * Atalho para orderBy($column, 'ASC').
     *
     * @param string $column
     * @return builder
     */
    public function asc(string $column): self
    {
        return $this->order_by($column, 'ASC');
    }

    /**
     * Atalho para orderBy($column, 'DESC').
     *
     * @param string $column
     * @return builder
     */
    public function desc(string $column): self
    {
        return $this->order_by($column, 'DESC');
    }

    /**
     * Limita a quantidade de registros retornados (LIMIT).
     *
     * @param int $value O limite numérico de linhas.
     * @return builder
     */
    public function limit(int $value): self
    {
        $this->limit = (int) $value;

        return $this;
    }

    /**
     * Define o offset de início da query (OFFSET), para uso em paginações.
     *
     * @param int $value O número de registros para ignorar antes de iniciar o retorno.
     * @return builder
     */
    public function offset(int $value): self
    {
        $this->offset = (int) $value;

        return $this;
    }

    /**
     * Compila e retorna a query SQL bruta gerada pelo builder.
     *
     * @return string A string da query SQL compilada (sem os bindings injetados).
     */
    public function to_sql(): string
    {
        return $this->grammar->compile_select($this) . $this->grammar->compile_lock($this);
    }

    /**
     * Obtém os valores vinculados (bindings) da query atual.
     *
     * @return array Array contendo todos os valores dos parâmetros da query.
     */
    public function get_bindings(): array
    {
        return $this->bindings;
    }

    /**
     * Adiciona uma cláusula EXISTS à query utilizando uma subquery.
     *
     * @param builder $subquery A subquery a ser avaliada.
     * @param string $boolean O operador lógico booleano ('AND' ou 'OR').
     * @param bool $not Determina se deve ser NOT EXISTS (true) ou EXISTS (false).
     * @return builder
     */
    public function where_exists(builder $subquery, string $boolean = 'and', bool $not = false): self
    {
        $type = $not ? 'NotExists' : 'Exists';

        $this->wheres[] = [
            'type'    => $type,
            'query'   => $subquery,
            'boolean' => $this->sanitize_boolean($boolean),
        ];

        return $this;
    }

    /**
     * Adiciona um grupo de condições aninhadas (nested).
     *
     * @param \Closure $callback Função que recebe o sub-builder.
     * @param string $boolean O operador lógico booleano ('AND' ou 'OR').
     * @return builder
     */
    protected function add_nested_where(Closure $callback, string $boolean): builder
    {
        $query = new static($this->db, $this->table, $this->modelClass);
        $callback($query);

        $this->wheres[] = [
            'type'    => 'nested',
            'query'   => $query,
            'boolean' => $boolean,
        ];

        foreach ($query->bindings as $binding) {
            $this->bindings[] = $binding;
        }

        return $this;
    }

}
