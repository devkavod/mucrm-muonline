# Handlers (Controllers) — MUCRM V4

## Base do handler

Estenda `MUCRM\http\handler` — ele já traz `view()`, `title()` e layout padrão.

## Handler básico

```php
namespace MUCRM\modules\shop\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class web_handler extends handler
{
    protected string $layout = 'layouts.app';

    public function index(request $req, responder $res)
    {
        $items = shop_item::query()->get();

        return $this->view('Shop.shopping', compact('items'))
            ->title('Shopping', 'Compre itens', asset('images/og-shop.jpg'));
    }
}
```

### O que acontece no retorno

1. `$this->view()` guarda path + data + layout
2. `->title()` define `$_SESSION['__page_title']`, etc.
3. No `__destruct` do controller, `send_response()` chama `view::render()`
4. HTML é enviado ao browser

## Injeção de dependências

O dispatch resolve automaticamente:

| Type-hint | Instância |
|-----------|-----------|
| `MUCRM\engine\support\request` | `request()` singleton |
| `MUCRM\engine\support\responder` | `res()` |
| Subclasses de `model` | Route model binding (quando configurado) |

## Respostas

### Redirect com flash

```php
return $res->success('Conta criada!')->back();
return $res->warning('Senha inválida')->back();
return $res->back('home'); // rota nomeada
```

### JSON (API / AJAX)

```php
public function tooltip(request $req, responder $res): void
{
    $res->json(['html' => $html]);
}

// ou
json(['html' => $html]);
```

### Validação

```php
$req->check([
    'email'    => 'required|email',
    'password' => 'required|min:6',
]);

// Na view:
<?= error('email') ?>
```

Regras disponíveis: `required`, `email`, `min`, `max`, `numeric`, `confirmed`, `unique`.

## Layouts

```php
protected string $layout = 'layouts.app';        // themes/default/layouts/app.mucrm.php
protected string $layout = 'panels.admin.layouts.app'; // admin
```

## Handlers HTTP vs módulos

| Local | Namespace | Uso |
|-------|-----------|-----|
| `app/http/web/handlers/` | `MUCRM\http\web\handlers\` | Páginas core (home, register) |
| `app/http/admin/handlers/` | `MUCRM\http\admin\handlers\` | Admin core |
| `app/modules/{p}/handlers/` | `MUCRM\modules\{p}\handlers\` | Lógica do plugin |

## Subpastas de handlers

```
app/modules/market/handlers/
├── home_handler.php
├── item/
│   ├── web_handler.php      → MUCRM\modules\market\handlers\item\web_handler
│   └── user_handler.php
└── character/
    ├── web_handler.php
    └── user_handler.php
```

Rota plug: `market::item@index` → `handlers\item\*_handler`.

## Construtor

Útil para guards de plugin:

```php
public function __construct()
{
    if (!config('app.plugins.market_items.active')) {
        res()->back('home');
    }
}
```

## Transações

```php
\DB::transaction(function () use ($id) {
    // operações
    return true;
});
```

Facade `DB` → query builder / PDO via container.

## Onde NÃO usar plug() na view

**Errado** — handler retorna view, não array:

```php
// Na view — NÃO faça isso se o handler já passou $items
$items = plug('market::item@index')['items'];
```

**Certo** — use variável do handler:

```php
// Handler
return $this->view('Market.item.index', compact('items', 'coin'));

// View
<?php foreach ($items as $item): ?>
```

`plug()` é para **widgets** cujo método retorna dados (ex: `home_handler::items()` retorna `compact('items')`).
