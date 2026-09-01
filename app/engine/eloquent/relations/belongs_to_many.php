<?php

namespace MUCRM\engine\eloquent\relations;

use MUCRM\engine\eloquent\{builder, model};

/**
 * class belongs_to_many
 *
 * Representa uma relação de banco de dados "muitos para muitos" através de uma tabela pivô.
 * Exemplo prático: Uma Categoria pertence a muitos Posts e vice-versa (ManyToMany).
 *
 * @package App\mucrm\engine\eloquent\relations
 */
class belongs_to_many extends relation
{
    /**
     * O nome da tabela intermediária / pivô.
     *
     * @var string
     */
    protected string $pivotTable;

    /**
     * O nome da coluna na tabela pivô referente ao model de origem (pai).
     *
     * @var string
     */
    protected string $foreignPivotKey;

    /**
     * O nome da coluna na tabela pivô referente ao model de destino (relacionado).
     *
     * @var string
     */
    protected string $relatedPivotKey;

    /**
     * O nome da chave primária no model relacionado.
     *
     * @var string
     */
    protected string $relatedKey;

    /**
     * Construtor da relação muitos para muitos.
     *
     * Inicializa as propriedades de configuração da tabela pivô e invoca o
     * parent construct.
     *
     * @param builder $query Instância do builder da tabela alvo (relacionada).
     * @param model $parent Instância do model de origem (pai) que define a relação.
     * @param string $table Nome da tabela pivô (intermediária).
     * @param string $foreignPivotKey Coluna de chave estrangeira do model pai na tabela pivô.
     * @param string $relatedPivotKey Coluna de chave estrangeira do model relacionado na tabela pivô.
     * @param string $localKey Coluna de chave primária do model pai.
     * @param string $relatedKey Coluna de chave primária do model alvo.
     */
    public function __construct(builder $query, model $parent, string $table, string $foreignPivotKey, string $relatedPivotKey, string $localKey, string $relatedKey)
    {
        $this->pivotTable      = $table;
        $this->foreignPivotKey = $foreignPivotKey;
        $this->relatedPivotKey = $relatedPivotKey;
        $this->relatedKey      = $relatedKey;

        // Repassamos para a relation base
        parent::__construct($query, $parent, $relatedPivotKey, $localKey);

        // O SEGREDO: Verificamos se o pai tem a LOCAL KEY (ex: id ou memb___id)
        // Se tentarmos acessar a foreignPivotKey no pai, daria erro de Lazy Loading.
        if (isset($this->parent->{$this->localKey})) {
            $this->add_constraints();
        } else {
            $this->query->where('1', '=', '0');
        }
    }

    /**
     * Retorna a chave estrangeira de origem qualificada pela tabela pivô.
     *
     * @return string O nome da chave qualificada (ex: 'post_tag.post_id').
     */
    public function get_qualified_foreign_key_name(): string
    {
        return $this->pivotTable . '.' . $this->foreignPivotKey;
    }

    /**
     * Retorna a chave primária do model relacionado qualificada.
     *
     * @return string O nome da chave qualificada (ex: 'tags.id').
     */
    public function get_qualified_owner_key_name(): string
    {
        return $this->query->get_table() . '.' . $this->relatedKey;
    }

    /**
     * Define a restrição e vinculação SQL principal para navegação direta no relacionamento.
     *
     * Executa o INNER JOIN dinâmico utilizando a tabela pivô declarada e limita as
     * linhas onde a pivot key associada corresponde ao id primário do model pai atual.
     *
     * @return void
     */
    public function add_constraints(): void
    {
        // JOIN entre a tabela de destino e a pivô
        $this->query->join(
            $this->pivotTable,
            "{$this->query->get_table()}.{$this->relatedKey}",
            "=",
            "{$this->pivotTable}.{$this->relatedPivotKey}"
        );

        $parentKey = $this->parent->{$this->localKey} ?? null;

        if ($parentKey !== null) {
            $this->query->where("{$this->pivotTable}.{$this->foreignPivotKey}", '=', $parentKey);
        }
    }

    /**
     * Efetiva restrições avançadas direcionadas unicamente para Eager Loading.
     *
     * Injeta o JOIN e, ao invés de atrelar a um único parent ID, busca todas as instâncias
     * passadas e efetua um grande WHERE IN contra a pivot table de conexão. Também seleciona
     * implicitamente a chave pivô (como `mucrm_pivot_key`) para possibilitar o pareamento futuro em memória.
     *
     * @param array<int, model> $models Instâncias carregadas do model originário.
     * @return void
     */
    public function add_eager_constraints(array $models): void
    {
        $keys = array_filter(array_map(fn ($model) => $model->{$this->localKey} ?? null, $models));
        $keys = array_values(array_unique($keys));

        $this->query->join(
            $this->pivotTable,
            "{$this->query->get_table()}.{$this->relatedKey}",
            "=",
            "{$this->pivotTable}.{$this->relatedPivotKey}"
        );

        if (!empty($keys)) {
            $this->query->where_in("{$this->pivotTable}.{$this->foreignPivotKey}", $keys);
        } else {
            $this->query->where('1', '=', '0');
        }

        // Selecionamos as colunas e injetamos a pivot_key para o match do Eager Loading
        $this->query->select(
            "{$this->query->get_table()}.*",
            "{$this->pivotTable}.{$this->foreignPivotKey} as mucrm_pivot_key"
        );
    }

    /**
     * Avalia e executa a query final deste builder atrelado, trazendo todos os modelos válidos.
     *
     * @return array<int, model> Coleção/Array de dados da tabela alvo materializados em Models.
     */
    public function get()
    {
        return $this->query->get();
    }

    /**
     * Gera e devolve um raw query builder direcionado exclusivamente à Tabela Pivô.
     *
     * O model class da pivot baseia-se na classe root, alterando no voo sua tabela.
     *
     * @return builder
     */
    protected function new_pivot_query()
    {
        $parentClass = get_class($this->parent);

        return $parentClass::query()->table($this->pivotTable);
    }

    /**
     * Associa um ou múltiplos IDs vinculando a entidade parente à(s) entidade(s) alvo.
     *
     * Efetiva `INSERT`s paralelos na tabela pivô intermediária sem destruir ou remover
     * ligações preexistentes.
     *
     * @param mixed $id Um inteiro representativo de um ID alvo, ou array de IDs.
     * @param array $attributes Opcionalmente injeções nativas para features extra-colunas na pivot table.
     * @return void
     */
    public function attach($id, array $attributes = []): void
    {
        $parentId = $this->parent->{$this->localKey};
        $ids      = is_array($id) ? $id : [$id];

        foreach ($ids as $relatedId) {
            $record = array_merge($attributes, [
                $this->foreignPivotKey => $parentId,
                $this->relatedPivotKey => $relatedId,
            ]);

            $this->new_pivot_query()->insert($record);
        }
    }

    /**
     * Desassocia um ou múltiplos IDs soltando ligações da tabela pivô.
     *
     * Caso nenhum array de IDs seja informado, funcionará como um clear global
     * destruindo toda ligação da pivot table conectada apenas por esse $parentId.
     *
     * @param mixed|null $ids IDs de remoção explícita ou null para hard clear.
     * @return bool Confirmará execução concluída ou falha do delete statement.
     */
    public function detach($ids = null): bool
    {
        $parentId = $this->parent->{$this->localKey};
        $query    = $this->new_pivot_query()->where($this->foreignPivotKey, $parentId);

        if (!is_null($ids)) {
            $ids = is_array($ids) ? $ids : (array) $ids;
            $query->where_in($this->relatedPivotKey, $ids);
        }

        return $query->destroy();
    }

    /**
     * Sincroniza um array definido de IDs à entidade pai.
     *
     * A natureza do Sync garante que a listagem passe a ser exata após a execução,
     * apagando as chaves não informadas e adicionando chaves virgens.
     *
     * @param array $ids Listagem array definitiva dos elementos vinculados à entidade pai.
     * @return array Mapa gerado devolvendo 'attached' (inseridas) e 'detached' (removidas).
     */
    public function sync(array $ids): array
    {
        $parentId = $this->parent->{$this->localKey};

        $currentRecords = $this->new_pivot_query()
            ->select($this->relatedPivotKey)
            ->where($this->foreignPivotKey, $parentId)
            ->get();

        $currentIds = array_map(fn ($r) => $r->{$this->relatedPivotKey}, $currentRecords);

        $detachIds = array_diff($currentIds, $ids);
        $attachIds = array_diff($ids, $currentIds);

        if (!empty($detachIds)) {
            $this->detach($detachIds);
        }

        if (!empty($attachIds)) {
            $this->attach($attachIds);
        }

        return ['attached' => array_values($attachIds), 'detached' => array_values($detachIds)];
    }

    /**
     * Alterna (Toggle) a presença de ligações na pivô usando inteligência lógica de inversão.
     *
     * Desassocia caso a respectiva linha de ponte exista, ou associa / anexa em
     * caso de ausência completa na base.
     *
     * @param array $ids IDs para checagem e inversão paralela de status pivô.
     * @return array Status array relatando o que foi desanexado e anexado após toggle.
     */
    public function toggle(array $ids): array
    {
        $parentId = $this->parent->{$this->localKey};

        $currentRecords = $this->new_pivot_query()
            ->select($this->relatedPivotKey)
            ->where($this->foreignPivotKey, $parentId)
            ->where_in($this->relatedPivotKey, $ids)
            ->get();

        $currentIds = array_map(fn ($r) => $r->{$this->relatedPivotKey}, $currentRecords);

        $detachIds = $currentIds;
        $attachIds = array_diff($ids, $currentIds);

        if (!empty($detachIds)) {
            $this->detach($detachIds);
        }

        if (!empty($attachIds)) {
            $this->attach($attachIds);
        }

        return ['attached' => array_values($attachIds), 'detached' => array_values($detachIds)];
    }
}
