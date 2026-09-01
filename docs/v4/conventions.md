# Convenções MUCRM V4

Padrões oficiais de namespace, nomenclatura e organização.

## Namespaces (PSR-4)

Composer mapeia `MUCRM\` → `app/`.

| Área | Namespace | Caminho |
|------|-----------|---------|
| Engine | `MUCRM\engine\...` | `app/engine/...` |
| Handlers HTTP | `MUCRM\http\...` | `app/http/...` |
| Módulos | `MUCRM\modules\{plugin}\...` | `app/modules/{plugin}/...` |
| Serviços | `MUCRM\shared\...` | `app/shared/...` |

### Exemplos corretos (V4)

```php
namespace MUCRM\modules\shop\handlers;
namespace MUCRM\modules\market\handlers\item;
namespace MUCRM\modules\account\models;
namespace MUCRM\http\web\handlers;
namespace MUCRM\engine\support\request;
```

### Legado (não usar em código novo)

| Antigo | Novo |
|--------|------|
| `MUCRM\account\models\user` | `MUCRM\modules\account\models\user` |
| `MUCRM\shop\handlers\web_handler` | `MUCRM\modules\shop\handlers\web_handler` |
| `MUCRM\Plugins\...` | `MUCRM\modules\...` |
| `MUCRM\Models\User` | `MUCRM\modules\account\models\user` |

---

## Nomenclatura de arquivos e classes

| Tipo | Padrão | Exemplo |
|------|--------|---------|
| Classe | `snake_case` | `web_handler`, `market_item` |
| Arquivo | igual à classe + `.php` | `web_handler.php` |
| Handler base HTTP | estende `MUCRM\http\handler` | |
| Model | estende `schema` ou `model` | |
| View | `nome.mucrm.php` | `index.mucrm.php` |
| Rota nomeada | dot notation | `plugins.market.item` |

---

## Relacionamentos Eloquent (V4)

Use **snake_case** nos métodos e no acesso:

| V4 | Legado (removido) |
|----|-------------------|
| `has_one()` | `attach_one()` |
| `has_many()` | `attach_many()` |
| `belongs_to()` | `related_to()` |
| `belongs_to_many()` | `related_to_many()` |

```php
// Model
public function cash_shop_data() {
    return $this->has_one(cash_shop_data::class, 'AccountID', 'memb___id');
}

// Uso
$user->cash_shop_data;
auth()->load('cash_shop_data');
```

**Não use** camelCase em propriedades mágicas: `accountPlan` → `account_plan()`, `marketItems` → `market_items()`.

---

## Handlers

```php
namespace MUCRM\modules\shop\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class web_handler extends handler
{
    protected string $layout = 'layouts.app';

    public function index(request $req, responder $res)
    {
        return $this->view('Shop.shopping', compact('items'))
            ->title('Loja');
    }
}
```

- Injeção: `request $req`, `responder $res` (resolvidos pelo dispatch)
- Retorno de página: `$this->view(...)->title(...)` — render no `__destruct` do `f_controller`
- Retorno JSON: `$res->json([...])` ou `json([...])`

---

## Views

Notação com ponto → pasta no disco. Prefixo de módulo opcional:

```php
view('Shop.show', $data);           // app/modules/shop/views/show.mucrm.php
view('components.web.title', $data); // themes/default/components/web/title.mucrm.php
view('Market.item.index', $data);   // módulo market
```

Ver [views.md](../views.md).

---

## Rotas

```php
use MUCRM\engine\support\facades\uri;

uri::get('/shop', [web_handler::class, 'index'])->name('shoppings.index');

uri::group(['prefix' => 'user', 'middleware' => ['user']], function () {
    uri::get('/panel', [panel_handler::class, 'index'])->name('user.panel');
});
```

- Parâmetros: `{id}`, `{slug:string}`
- CSRF: automático em POST; `->without_csrf()` para webhooks
- Method spoof: `method('DELETE')` + POST

---

## Config

Arquivos em `config/` — chave = nome do arquivo:

| Arquivo | Chave base |
|---------|------------|
| `config/app.php` | `app.*` |
| `config/user.php` | `user.*` |
| `config/webshop.php` | `webshop.*` |

```php
config('app.server.name');
config('user.coins');
```

---

## Middleware

Classes em `app/http/middlewares/` com alias:

```php
class user_auth extends middleware
{
    protected string $alias = 'user'; // ou get_alias()

    public function handle(): bool { ... }
}
```

Uso: `->middleware(['user'])` ou grupo `middleware => ['user']`.

---

## plug() vs module()

| | `plug()` | `module()` |
|---|----------|------------|
| Formato | `shop::web@index` | `shop@index` |
| Retorno | Retorno do método | Handler ou view |
| Uso típico | Dados para widgets na home | Dispatch V4 genérico |

---

## Funções globais em namespaces

Dentro de `namespace MUCRM\...`, chame helpers globais com `\`:

```php
\config('webshop.db_version');
\item_tooltip_line($text, $key, $isExcellent);
\auth()->memb___id;
```

Sem `\`, o PHP procura `MUCRM\...\config()` e falha.

---

## Checklist migração V3 → V4

- [ ] Namespace `MUCRM\modules\{plugin}\...`
- [ ] Imports atualizados
- [ ] Relations: `has_one`, `has_many`, `belongs_to`
- [ ] Acesso snake_case: `$user->memb_stat`, `$user->account_plan()`
- [ ] Views com notação `Modulo.view.path`
- [ ] Rotas com facade `uri::`
- [ ] Helpers: `auth()` / `logged()` / `account()` conforme contexto
- [ ] Tooltip: `item_tooltip_line()` (não `itemTooltipLine`)
