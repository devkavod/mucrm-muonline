# Módulos (Plugins) — MUCRM V4

## Estrutura de um módulo

```
app/modules/{plugin}/
├── routes.php              # Rotas (obrigatório para HTTP)
├── handlers/
│   ├── web_handler.php     # Páginas públicas
│   ├── admin/              # Admin do plugin
│   └── user/               # Área logada
├── models/
│   └── *.php               # Eloquent models
├── views/
│   └── **/*.mucrm.php      # Templates do módulo
└── support/                # Policies, services locais (opcional)
```

## Módulos incluídos

| Plugin | Descrição |
|--------|-----------|
| `account` | Models de conta, personagem, warehouse, tickets |
| `shop` | Loja de itens, combos, admin de produtos |
| `market` | Mercado de itens e personagens |
| `donate` | Doações / Mercado Pago |
| `post` | Notícias e categorias |
| `package` | Pacotes VIP/combo |
| `roulette` | Roleta de prêmios |
| `recycle` | Reciclagem de itens |
| `exchange` | Troca de moedas/joias |
| `hall_fame` | Rankings |
| `castle_siege` | Castle Siege |
| `slider` | Slider da home |
| `shop_guardian` | Shop Guardian |

## Namespace

```php
namespace MUCRM\modules\{plugin}\handlers;
namespace MUCRM\modules\{plugin}\models;
```

## Rotas do módulo

`app/modules/shop/routes.php`:

```php
use MUCRM\engine\support\facades\uri;
use MUCRM\modules\shop\handlers\web_handler;

uri::get('/shop', [web_handler::class, 'index'])->name('shoppings.index');
```

Carregado automaticamente no boot (junto com `routes/*.php`).

## Views do módulo

Notação: `{Plugin}.{path}` (PascalCase no prefixo é convenção, resolução é case-insensitive no Windows).

```php
$this->view('Shop.show', $data);
$this->view('Market.item.index', $data);
```

Arquivo: `app/modules/shop/views/show.mucrm.php`

### Override por tema

`themes/{theme}/modules/{plugin}/views/...` tem prioridade sobre `app/modules/`.

## Models

```php
namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;

class shop_item extends schema
{
    protected string $table = 'mucrm_shop_items';
    protected string $primaryKey = 'id';

    public function proto()
    {
        return $this->belongs_to(shop_offer::class, 'offer_id', 'id');
    }
}
```

Tabelas de domínio ficam em `modules/{plugin}/models/` — por exemplo `customer` em `modules/account/models/`.

## Serviços compartilhados

Lógica reutilizável entre módulos → `app/shared/services/`:

| Serviço | Uso |
|---------|-----|
| `vault\vault_service` | Leitura/escrita do baú |
| `vault\item_presenter` | Decode hex + tooltip |
| `vault\tooltip\*` | Builder/renderer de tooltip |
| `mercado_pago_service` | Pagamentos |

## Plugin habilitado

Se o módulo depende de um recurso do plano, proteja no `routes.php` ou no construtor do handler:

```php
authorize_plugin('webshop');
```

## plug() para widgets

Handlers que retornam **dados** (não view):

```php
// handlers/home_handler.php
public function items()
{
    $items = market_item::query()->limit(8)->get();
    return compact('items');
}
```

```php
// themes/default/home.mucrm.php
<?php $data = plug('market::home@items'); ?>
<?php if ($data['items']): ?>
```

Formato: `{plugin}::{subpath}@{method}` em snake_case.

## Criar um módulo novo

1. Criar `app/modules/meu_plugin/`
2. `handlers/web_handler.php` com namespace `MUCRM\modules\meu_plugin\handlers`
3. `routes.php` com `uri::get(...)`
4. `views/` com templates `.mucrm.php`
5. (Opcional) `models/`, `config` em `config/` global
6. `composer dump-autoload -o` se adicionar classes novas

## Config do plugin

Preferir chaves em `config/app.php` ou arquivo dedicado:

```php
// config/app.php
'plugins' => [
    'market_items' => [
        'active' => true,
        'coin' => 'gold',
    ],
],

config('app.plugins.market_items.active');
```

## Assets do módulo

Colocar em `app/modules/{plugin}/assets/` e referenciar:

```php
plugin_src('Shop', 'js/shop.js');
// → app/modules/shop/assets/js/shop.js (via .htaccess ou symlink público)
```

Ver regra em `.htaccess` para assets de plugins.
