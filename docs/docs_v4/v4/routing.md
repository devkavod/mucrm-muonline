# Rotas — MUCRM V4

## Visão geral

O roteamento usa a facade **`uri`**.

```php
use MUCRM\engine\support\facades\uri;
```

URLs amigáveis passam pelo `.htaccess`:

```
RewriteRule ^(.*)$ index.php?route=/$1 [L,QSA]
```

O router lê `$_GET['route']` e normaliza o path.

## Definindo rotas

```php
use MUCRM\engine\support\facades\uri;
use MUCRM\modules\shop\handlers\web_handler;

// GET simples
uri::get('/', [web_handler::class, 'index'])->name('home');

// Parâmetros tipados
uri::get('/item/{id}', [web_handler::class, 'show'])->name('item.show');
uri::get('/category/{slug:string}', [handler::class, 'show'])->name('category.show');

// POST + nome
uri::post('/buy/{id}', [web_handler::class, 'buy'])->name('item.buy');

// PUT / PATCH / DELETE (com method spoof no form)
uri::delete('/ads/{id}', [user_handler::class, 'remove'])->name('ads.delete');
```

## Grupos

```php
uri::group(['prefix' => 'admin', 'middleware' => ['admin']], function () {
    uri::get('/dashboard', [dashboard_handler::class, 'index'])->name('admin.dashboard');
});

uri::group(['prefix' => 'user', 'middleware' => ['user']], function () {
    uri::get('/panel', [panel_handler::class, 'index'])->name('user.panel');
});
```

Atributos de grupo:

| Chave | Efeito |
|-------|--------|
| `prefix` | Prefixo na URI |
| `middleware` | string ou array de aliases |

## Rotas nomeadas e URLs

```php
to('home');                                    // /
to('plugins.market.item.tooltip', ['id' => $uuid]);
route('user.panel');                             // alias de to()
```

## Onde registrar rotas

| Local | Escopo |
|-------|--------|
| `routes/web.php` | Site público |
| `routes/admin.php` | Painel admin |
| `routes/user.php` | Área logada do jogador |
| `routes/api.php` | API REST |
| `app/modules/{plugin}/routes.php` | Plugin (auto-descoberto) |
| `app/modules/{plugin}/routes*.php` | Variações (ex: `routes_admin.php`) |

Rotas de módulos em `app/modules/{plugin}/routes.php` são carregadas automaticamente.

## O que acontece ao acessar uma URL

1. **CSRF** — POST/PUT/PATCH/DELETE exigem `_token` (exceto `without_csrf()`)
2. **Match** — primeira rota que bater com a URL
3. **Middlewares** — login, admin, API, etc.
4. **Handler** — seu método é executado
5. **Resposta** — view HTML ou JSON

## Parâmetros da rota

No handler:

```php
public function tooltip(request $req, responder $res): void
{
    $id = $req->route('id');  // ou $req->to('id')
}
```

Parâmetros são mesclados em `request` via `set_params()`.

## CSRF

Formulários:

```html
<form method="POST">
  <?= csrf() ?>
  ...
</form>
```

Webhook (sem CSRF):

```php
uri::post('/webhook/mp', [service::class, 'handle'])
    ->name('webhook.mp')
    ->without_csrf();
```

Falha CSRF → HTTP **419**.

## Middleware

Aliases registrados em `app/http/middlewares/`:

| Alias | Classe | Função |
|-------|--------|--------|
| `user` | `user_auth` | Sessão jogador |
| `admin` | `admin_auth` | Sessão admin |
| `auth:api` | `authenticate_api` | Bearer token |
| `api.allow` | `ensure_api_allowed` | IP/Origin allowlist |

Middlewares ficam em `app/http/middlewares/` e são registrados automaticamente pelo alias da classe.

## Produção

Com `system.environment` em `production`, ao salvar config no admin o sistema gera cache de rotas para melhor performance. Não é necessário fazer nada manualmente.

## Erros de rota

| Código | Situação |
|--------|----------|
| 404 | Nenhuma rota casou |
| 405 | Método HTTP não permitido |
| 419 | CSRF inválido |

Renderizados como páginas de erro padrão do tema.

## Exemplo completo (módulo market)

```php
// app/modules/market/routes.php
use MUCRM\engine\support\facades\uri;
use MUCRM\modules\market\handlers\item\web_handler as item_web_handler;

uri::get('/market/items', [item_web_handler::class, 'index'])
    ->name('plugins.market.item');

uri::get('/market/item/{id}/tooltip', [item_web_handler::class, 'tooltip'])
    ->name('plugins.market.item.tooltip');
```
