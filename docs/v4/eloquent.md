# Eloquent ORM — MUCRM V4

## O que é

ORM para consultar e salvar dados no banco — models, relations e query builder.

## Hierarquia de classes

```
model                    ← base abstrata (atributos, relations, events)
  └── schema             ← convenção V4 para models de domínio
```

**Prefira estender `schema`** em models novos:

```php
namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;

class shop_item extends schema
{
    protected string $table = 'mucrm_shop_items';
    protected string $primaryKey = 'id';
    protected array $fillable = ['name', 'price', 'active'];
}
```

## Definindo um model

| Propriedade | Descrição | Padrão |
|-------------|-----------|--------|
| `$table` | Nome da tabela | obrigatório |
| `$primaryKey` | Chave primária | `'id'` |
| `$fillable` | Colunas permitidas em mass assignment | `[]` |
| `$guarded` | Colunas bloqueadas | `['*']` (bloqueia tudo) |
| `$timestamps` | `created_at` / `updated_at` automáticos | `true` |
| `$createdAt` / `$updatedAt` | Nomes das colunas de data | `created_at`, `updated_at` |

### Tabelas do jogo (MEMB_INFO, Character)

Ficam em `app/modules/account/models/`:

```php
class user extends schema
{
    protected string $table = 'MEMB_INFO';
    protected string $primaryKey = 'memb___id';
    protected bool $timestamps = false;
}
```

## Consultas básicas

```php
// Buscar todos
shop_item::query()->get();

// Atalho
shop_item::all();

// Por ID
$item = shop_item::find($id);
$item = shop_item::find_or_fail($id);  // exceção se não existir

// Where
shop_item::where('active', 1)->order_by('name')->get();
shop_item::where('price', '>=', 100)->first();

// In / Raw
shop_item::where_in('id', [1, 2, 3])->get();
shop_item::where_raw('price > ? AND active = 1', [50])->get();

// Contagem / agregação
shop_item::count();
shop_item::where('active', 1)->count();
```

## Criar, atualizar, deletar

```php
// Criar
$item = shop_item::create(['name' => 'Sword', 'price' => 500]);

// Atualizar instância
$item->price = 600;
$item->save();

// Atualizar via query
shop_item::where('id', $id)->update(['active' => 0]);

// Deletar
$item->delete();
shop_item::where('id', $id)->delete();
```

### Mass assignment

Com `$guarded = ['*']`, só campos em `$fillable` são aceitos em `create()` / `fill()`.

```php
protected array $fillable = ['name', 'price'];
```

## Relacionamentos (V4)

Métodos em **snake_case**. Acesso via propriedade mágica (lazy load) ou eager load.

| Método | Tipo | Uso típico |
|--------|------|------------|
| `has_one()` | 1:1 | User → cash_shop_data |
| `has_many()` | 1:N | User → characters |
| `belongs_to()` | N:1 | Order → user |
| `belongs_to_many()` | N:N | Post → categories |

### has_one

```php
public function cash_shop_data()
{
    return $this->has_one(
        cash_shop_data::class,
        'AccountID',    // FK na tabela relacionada
        'memb___id'     // PK local
    );
}

// Uso
$user->cash_shop_data;
```

### has_many

```php
public function characters()
{
    return $this->has_many(
        character::class,
        'AccountID',
        'memb___id'
    );
}

$user->characters;           // collection
$user->characters()->count();
```

### belongs_to

```php
public function user()
{
    return $this->belongs_to(
        user::class,
        'user_id',   // FK nesta tabela
        'memb___id'  // PK do relacionado
    );
}
```

### belongs_to_many

```php
public function categories()
{
    return $this->belongs_to_many(
        category::class,
        'post_category',  // tabela pivot
        'post_id',
        'category_id'
    );
}
```

## Eager loading

Evita N+1 queries:

```php
$user = user::with(['cash_shop_data', 'characters'])->find($id);

// Múltiplos
market_item::with(['user', 'proto'])->paginate(20);

// Contagem de relação
user::with_count('characters')->get();
```

### Lazy loading

Por padrão, relações carregam na primeira leitura:

```php
$user = user::find($id);
$coins = $user->cash_shop_data->WCoinC;  // query extra
```

`auth::user()` já faz eager load de `cash_shop_data`, `pc_point_data`, `characters`.

## Query em relações

```php
// Filtrar por relação
user::where_has('characters', function ($q) {
    $q->where('cLevel', '>=', 400);
})->get();

// Onde não tem relação
post::where_doesnt_have('comments')->get();
```

## Paginação

```php
$items = market_item::where('active', 1)
    ->order_by('created_at', 'DESC')
    ->paginate(15);

// Na view
<?php foreach ($items as $item): ?>
<?= $items->links() ?>
```

Objeto de paginação com método `links()` para usar na view.

## Coleções

`get()` retorna `MUCRM\engine\eloquent\relations\collection`:

```php
$items = shop_item::all();
$items->pluck('name');
$items->filter(fn ($i) => $i->active);
```

Helper: `collect($array)` cria a mesma collection.

## Transações

```php
\DB::transaction(function () {
    $user->decrement_coins(100);
    shop_order::create([...]);
    return true;
});
```

Facade `DB` → `MUCRM\engine\database\connection`.

## Conexão e drivers

Config em `config/system.php` → `database.default` e conexões `sqlsrv`, `mysql`, `pgsql`.

Gramáticas SQL em `app/engine/eloquent/query/`:
- `mysql_grammar.php`
- `postgre_grammar.php`
- SQL Server usa grammar padrão

## Eventos de model

```php
protected static function booted(): void
{
    static::creating(function ($model) {
        $model->uuid = uuid_create();
    });
}
```

Eventos: `creating`, `created`, `updating`, `updated`, `deleting`, `deleted`.

## UUIDs

Trait `has_uuids` em `app/engine/eloquent/concerns/has_uuids.php` para PK UUID automática.

## API do builder (referência)

| Método | Descrição |
|--------|-----------|
| `select($cols)` | Colunas |
| `where($col, $op, $val)` | Condição |
| `where_in($col, $arr)` | IN (...) |
| `where_column($a, $b)` | Compara colunas |
| `where_raw($sql, $bindings)` | SQL bruto |
| `join(...)` | Inner join |
| `left_join(...)` | Left join |
| `order_by($col, $dir)` | ORDER BY |
| `group_by($col)` | GROUP BY |
| `limit($n)` / `offset($n)` | Paginação manual |
| `first()` | Primeiro registro ou null |
| `get()` | Collection de models |
| `paginate($perPage)` | Paginação |
| `with($relations)` | Eager load |
| `with_count($rel)` | Contagem de relação |

## Boas práticas V4

1. **snake_case** em métodos de relação e propriedades mágicas
2. **Eager load** em listagens (`with()`)
3. Estender **`schema`**, não `model` direto
4. Tabelas do jogo: `$timestamps = false` quando não houver colunas de data
5. Em services namespaced, models com FQCN: `\MUCRM\modules\account\models\user`

## Legado removido

| Antigo | V4 |
|--------|-----|
| `attach_one()` | `has_one()` |
| `attach_many()` | `has_many()` |
| `related_to()` | `belongs_to()` |
| `related_to_many()` | `belongs_to_many()` |
| `accountPlan` | `account_plan()` |
| `marketItems` | `market_items()` |
