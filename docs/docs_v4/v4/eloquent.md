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
    protected string $table = 'shop_items';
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

### Exemplo: model de cliente

```php
namespace MUCRM\modules\account\models;

class customer extends schema
{
    protected string $table = 'customers';
    protected string $primaryKey = 'id';
    protected array $fillable = ['name', 'email', 'active'];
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
$item = shop_item::create(['name' => 'Notebook', 'price' => 500]);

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
Classes em lowercase: `customer::class`, não `Customer::class`.

| Método | Tipo | Uso típico |
|--------|------|------------|
| `has_one()` | 1:1 | customer → billing_profile |
| `has_many()` | 1:N | customer → order_items |
| `belongs_to()` | N:1 | order → customer |
| `belongs_to_many()` | N:N | post → tags |

### has_one

```php
public function billing_profile()
{
    return $this->has_one(
        billing_profile::class,
        'customer_id',  // FK na tabela relacionada
        'id'            // PK local
    );
}

// Uso
$customer->billing_profile;
```

### has_many

```php
public function order_items()
{
    return $this->has_many(
        order_item::class,
        'customer_id',
        'id'
    );
}

$customer->order_items;           // collection
$customer->order_items()->count();
```

### belongs_to

```php
public function customer()
{
    return $this->belongs_to(
        customer::class,
        'customer_id',  // FK nesta tabela
        'id'             // PK do relacionado
    );
}
```

### belongs_to_many

```php
public function tags()
{
    return $this->belongs_to_many(
        tag::class,
        'post_tag',   // tabela pivot
        'post_id',
        'tag_id'
    );
}
```

## Eager loading

Evita N+1 queries:

```php
$customer = customer::with(['billing_profile', 'order_items'])->find($id);

// Múltiplos
shop_item::with(['category', 'images'])->paginate(20);

// Contagem de relação
customer::with_count('order_items')->get();
```

### Lazy loading

Por padrão, relações carregam na primeira leitura:

```php
$customer = customer::find($id);
$profile = $customer->billing_profile;  // query extra
```

Use `with()` em listagens para evitar isso.

## Query em relações

```php
// Filtrar por relação
customer::where_has('order_items', function ($q) {
    $q->where('status', 'paid');
})->get();

// Onde não tem relação
post::where_doesnt_have('comments')->get();
```

## Paginação

```php
$items = shop_item::where('active', 1)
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
    $customer->decrement('balance', 100);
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
        $model->uuid = str::uuid();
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
2. **Classes lowercase**: `customer::class`, `shop_item::class`
3. **Eager load** em listagens (`with()`)
4. Estender **`schema`**, não `model` direto
5. Em services namespaced, models com FQCN: `\MUCRM\modules\account\models\customer`

## Legado removido

| Antigo | V4 |
|--------|-----|
| `attach_one()` | `has_one()` |
| `attach_many()` | `has_many()` |
| `related_to()` | `belongs_to()` |
| `related_to_many()` | `belongs_to_many()` |
| `accountPlan` | `account_plan()` |
| `marketItems` | `market_items()` |
