<?php

namespace MUCRM\engine\eloquent\concerns;

use Closure;
use Exception;

/**
 * Trait queries_relationships
 *
 * Responsável pelas operações de Eager Loading e restrições de query baseadas
 * em relacionamentos entre models:
 *
 * - with(): carregamento ávido de relações (has_one, has_many, belongs_to, belongs_to_many).
 * - withCount(): contagem de registros relacionados sem carregar os dados.
 * - whereHas(): filtra resultados que possuem uma relação satisfazendo condições.
 * - whereDoesntHave(): filtra resultados que NÃO possuem uma relação.
 * - whereRaw(): cláusula WHERE com SQL bruto (com proteção contra injeção).
 * - eagerLoadRelations(): resolve e injeta os relacionamentos nos models.
 * - applyCounts(): injeta as contagens nos models via GROUP BY otimizado.
 *
 * Utilizado exclusivamente por {@see \MUCRM\engine\eloquent\builder}.
 *
 * ── Propriedades herdadas de builder ──────────────────────────────────────────
 * @property array  $with        Relações registradas para Eager Loading.
 * @property array  $withCounts  Relações registradas para contagem.
 * @property array  $wheres      Condições WHERE da query.
 * @property array  $bindings    Bindings de parâmetros da query.
 * @property mixed  $db          Conexão PDO ativa.
 * @property string $table       Nome da tabela principal.
 * @property string $modelClass  FQCN do model sendo consultado.
 *
 * ── Métodos herdados de builder / builds_queries ─────────────────────────────
 * @method \MUCRM\engine\eloquent\builder whereExists(\MUCRM\engine\eloquent\builder $sub, string $boolean, bool $not) Adiciona EXISTS.
 * @method \MUCRM\engine\eloquent\builder whereColumn(string $first, string $second, string $boolean) Compara duas colunas.
 * @method string sanitizeBoolean(string $boolean)            Valida e padroniza 'AND'/'OR'.
 * @method string sanitizeIdentifier(string $value)           Escapa um identificador SQL.
 *
 * ── Métodos herdados de builder ──────────────────────────────────────────────
 * @method \MUCRM\engine\eloquent\model getModel()            Retorna instância do model para introspecção.
 */
trait queries_relationships
{
    /**
     * Define relações para Eager Loading.
     * @param mixed $relations
     * @return \MUCRM\engine\eloquent\builder
     */
    public function with($relations): self
    {
        if (is_string($relations)) {
            $relations = func_get_args();
        }
        $this->with = array_merge($this->with, (array) $relations);

        return $this;
    }

    /**
     * Define relações para Eager Loading com contagem.
     * @param string|array $relations
     * @return \MUCRM\engine\eloquent\builder
     */
    public function with_count(string|array $relations): \MUCRM\engine\eloquent\builder
    {
        $this->withCounts = array_merge($this->withCounts, (array) $relations);

        return $this;
    }

    /**
     * Adiciona uma restrição à query baseada na existência de uma relação.
     *
     * Este método permite filtrar resultados da query principal apenas para aqueles
     * que possuem uma relação específica que satisfaça as condições do callback.
     *
     * @param string $relation Nome do método de relacionamento no model.
     * @param Closure $callback Função de callback para adicionar condições à query da relação.
     * @return \MUCRM\engine\eloquent\builder
     * @throws Exception Se a relação não estiver definida no model.
     */
    public function where_has(string $relation, Closure $callback): \MUCRM\engine\eloquent\builder
    {

        $model = $this->get_model();

        if (!method_exists($model, $relation)) {
            throw new Exception("Relação {$relation} não existe em " . get_class($model));
        }

        $relationInstance = $model->$relation();

        $relatedQuery = $relationInstance->get_query();

        // callback do usuário
        $callback($relatedQuery);

        // vínculo entre tabelas
        $relatedQuery->where_column(
            $relationInstance->get_qualified_owner_key_name(),
            $relationInstance->get_qualified_foreign_key_name()
        );

        return $this->where_exists($relatedQuery);
    }

    /**
     * Adiciona uma restrição WHERE bruta à query.
     *
     * @param string $sql String SQL com placeholders (?).
     * @param array $bindings Array com os valores para os placeholders.
     * @param string $boolean Operador lógico booleano ('AND' ou 'OR').
     * @return \MUCRM\engine\eloquent\builder
     */
    public function where_raw(string $sql, array $bindings = [], string $boolean = 'AND')
    {
        if (empty($bindings) && (str_contains($sql, '$') || str_contains($sql, "' ."))) {
            throw new Exception(
                "MUCRM Game Framework Security: O método whereRaw não permite variáveis diretas. " .
                "Utilize '?' e passe os valores via array de bindings para evitar SQL Injection."
            );
        }

        $this->wheres[] = [
            'type'    => 'raw',
            'sql'     => $sql,
            'boolean' => $this->sanitize_boolean($boolean),
        ];

        foreach ($bindings as $binding) {
            $this->bindings[] = $binding;
        }

        return $this;
    }

    /**
     * Adiciona uma restrição à query baseada na ausência de uma relação.
     *
     * Este método permite filtrar resultados da query principal apenas para aqueles
     * que NÃO possuem uma relação específica, ou cuja relação não satisfaça
     * as condições do callback.
     *
     * @param string $relation Nome do método de relacionamento no model.
     * @param Closure|null $callback Função de callback opcional para adicionar condições à query da relação.
     * @return \MUCRM\engine\eloquent\builder
     * @throws Exception Se a relação não estiver definida no model.
     */
    public function where_doesnt_have(string $relation, ?Closure $callback = null): \MUCRM\engine\eloquent\builder
    {
        $model = $this->get_model();

        if (!method_exists($model, $relation)) {
            throw new Exception("Relação {$relation} não existe em " . get_class($model));
        }

        $relationInstance = $model->$relation();

        $relatedQuery = $relationInstance->get_query();

        if ($callback) {
            $callback($relatedQuery);
        }

        // vínculo entre tabelas
        $relatedQuery->where_column(
            $relationInstance->get_qualified_owner_key_name(),
            $relationInstance->get_qualified_foreign_key_name()
        );

        return $this->where_exists($relatedQuery, 'and', true);
    }

    /**
     * Resolve e carrega os relacionamentos definidos previamente via `with()`.
     *
     * Suporta carregamento ávido (eager loading) aninhado (e.g. "items.proto").
     *
     * @param array $models Array de instâncias do model pai.
     * @return array Os modelos atualizados com as relações injetadas em suas instâncias.
     * @throws Exception Se algum relacionamento solicitado não estiver presente no model.
     */
    protected function eager_load_relations(array $models)
    {
        foreach ($this->with as $name => $constraints) {
            if (is_int($name)) {
                $name        = $constraints;
                $constraints = null;
            }

            //  Tratamento para Nested Relations (items.proto)
            $progress            = explode('.', $name); // ['items', 'proto']
            $currentRelationName = array_shift($progress); // 'items'
            $nestedPath          = implode('.', $progress); // 'proto'

            $model = $models[0];

            if (!method_exists($model, $currentRelationName)) {
                throw new Exception("MUCRM Error: Relação [{$currentRelationName}] não definida.");
            }

            $relation = $model->$currentRelationName();

            // get_query() limpa o WHERE do parent único (ex.: Name = ? do 1º model).
            // Só depois monta o WHERE IN de todos os pais — se inverter, o reset apaga o IN
            // e vira SELECT * na tabela inteira (timeout no Character).
            $query = $relation->get_query();
            $relation->add_eager_constraints($models);

            // Se sobrou caminho (ex: 'proto'), passamos para a próxima query
            if (!empty($nestedPath)) {
                $query->with($nestedPath);
            }

            // Aplica constraints customizadas do nível atual, se houver
            if ($constraints instanceof Closure) {
                $constraints($query);
            }

            $relatedModels = $query->get();

            // Casamento dos modelos na memória
            $models = $this->match($models, $relatedModels, $currentRelationName, $relation);
        }

        return $models;
    }

    /**
     * Associa (faz o "casamento" em memória) dos modelos relacionados aos seus respectivos pais.
     *
     * Utiliza dicionários indexados para realizar o pareamento em tempo O(N) em vez de O(N^2).
     *
     * @param array $models Array com as instâncias dos modelos pais.
     * @param array $relatedModels Array com as instâncias dos modelos relacionados (já carregados do DB).
     * @param string $name O nome da propriedade dinâmica onde o relacionamento será alocado.
     * @param mixed $relation A instância da classe de Relacionamento (has_many, belongs_to, etc).
     * @return array Os modelos pais com seus relacionamentos devidamente setados.
     */
    protected function match(array $models, \MUCRM\engine\eloquent\relations\collection $relatedModels, string $name, $relation)
    {
        if ($relatedModels instanceof \MUCRM\engine\eloquent\relations\collection) {
            $relatedModels = $relatedModels->getArrayCopy();
        }

        $dictionary  = [];
        $isBelongsTo = $relation instanceof \MUCRM\engine\eloquent\relations\belongs_to;
        $isMany      = $relation instanceof \MUCRM\engine\eloquent\relations\has_many
            || $relation instanceof \MUCRM\engine\eloquent\relations\belongs_to_many;

        $getAttr = fn ($model, $key) => is_object($model) ? ($model->$key ?? null) : null;

        foreach ($relatedModels as $related) {

            if (isset($related->mucrm_pivot_key)) {
                $key = $related->mucrm_pivot_key;
            } else {
                $key = $isBelongsTo
                    ? $getAttr($related, $relation->get_local_key())
                    : $getAttr($related, $relation->get_foreign_key());
            }

            if ($key === null) {
                continue;
            }

            if ($isMany) {
                $dictionary[$key][] = $related;
            } else {
                $dictionary[$key] = $related;
            }
        }

        foreach ($models as &$model) {

            $lookupKey = $isBelongsTo
                ? $getAttr($model, $relation->get_foreign_key())
                : $getAttr($model, $relation->get_local_key());

            $value = $dictionary[$lookupKey] ?? ($isMany ? [] : null);

            $model->set_relation($name, $value);
        }

        return $models;
    }

    /**
     * Aplica contagens de relacionamentos nos resultados.
     *
     * Para cada relação registrada no withCount(), instancia a relação
     * a partir do model, configura o WHERE IN com todas as chaves dos
     * resultados e faz uma única query agrupada (COUNT + GROUP BY).
     *
     * Resultado: cada model recebe a propriedade {relacao}_count.
     * Exemplo: $post->comments_count = 15
     *
     * @param array $models Lista de models já hidratados.
     * @return array Os mesmos models com as contagens injetadas.
     */
    protected function apply_counts(array $models): array
    {
        if (empty($models)) {
            return $models;
        }

        foreach ($this->withCounts as $relationName) {
            $firstModel = $models[0];

            // Verifica se o model possui o método da relação
            if (!method_exists($firstModel, $relationName)) {
                continue;
            }

            // Instancia a relação a partir do primeiro model para pegar FK e LK
            $relation   = $firstModel->$relationName();
            $foreignKey = $relation->get_foreign_key();
            $localKey   = $relation->get_local_key();

            // Coleta todas as chaves locais dos models pais
            $keys = array_filter(array_map(fn ($m) => $m->$localKey, $models));
            $keys = array_values(array_unique($keys));

            if (empty($keys)) {
                foreach ($models as $model) {
                    $model->{"{$relationName}_count"} = 0;
                }

                continue;
            }

            // Monta uma única query: SELECT foreign_key, COUNT(*) FROM tabela WHERE FK IN (...) GROUP BY FK
            $relatedTable = $relation->get_query()->get_table();
            $safeFk       = $this->sanitize_identifier($foreignKey);
            $safeTable    = $this->sanitize_identifier($relatedTable);

            $placeholders = implode(',', array_fill(0, count($keys), '?'));
            $sql          = "SELECT {$safeFk}, COUNT(*) as mucrm_count FROM {$safeTable} WHERE {$safeFk} IN ({$placeholders}) GROUP BY {$safeFk}";

            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($keys);
                $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                // Mapeia FK => count para acesso O(1)
                $countMap = [];

                foreach ($rows as $row) {
                    $countMap[$row[$foreignKey]] = (int) $row['mucrm_count'];
                }

                // Injeta a contagem em cada model
                foreach ($models as $model) {
                    $model->{"{$relationName}_count"} = $countMap[$model->$localKey] ?? 0;
                }
            } catch (\Throwable $e) {
                \MUCRM\engine\support\log::error('builder@applyCounts falhou', [
                    'relation' => $relationName,
                    'table'    => $relatedTable,
                    'message'  => $e->getMessage(),
                ]);

                // Em caso de erro, seta 0 para não quebrar a view
                foreach ($models as $model) {
                    $model->{"{$relationName}_count"} = 0;
                }
            }
        }

        return $models;
    }

}
