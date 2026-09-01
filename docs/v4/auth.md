# Autenticação — MUCRM V4

O framework suporta **dois modos** de autenticação:

1. **Sessão web** — jogador e admin (cookies + `$_SESSION`)
2. **API Bearer token** — Sanctum-lite para rotas `/api/*`

---

## Sessão do jogador

### Login

```php
use MUCRM\engine\support\auth\auth;
use MUCRM\modules\account\models\user;

$user = user::where('memb___id', $login)->first();

if ($user && $senhaValida) {
    auth::login($user, 'user');
}
```

### Verificar usuário logado

| Helper | Equivalente | Retorno |
|--------|-------------|---------|
| `logged()` | `auth::check('user')` | `bool` |
| `account()` | `auth::user('user')` | `user\|null` |
| `auth()` | `auth::user('user')` | `user\|null` (legado) |
| `auth_check()` | `logged()` | `bool` |

```php
if (logged()) {
    echo auth()->memb_name;
    echo auth()->get_coins();
}
```

### Logout

```php
auth::logout('user');
// ou
auth::logout(); // guard padrão: user
```

### Middleware `user`

Arquivo: `app/http/middlewares/user_auth.php`  
Alias: `user` (em grupos de rota)

```php
uri::group(['middleware' => ['user']], function () {
    uri::get('/panel', [panel_handler::class, 'index']);
});
```

Redireciona para `/` se não autenticado.

---

## Sessão do admin (guard `admin`)

Admin usa **sessão separada**, não o guard `user`.

### Middleware `admin`

Arquivo: `app/http/middlewares/admin_auth.php`  
Alias: `admin`

Verifica `session::has('admin_session')`. Redireciona para rota `admin.auth` se ausente.

```php
uri::group(['prefix' => 'admin', 'middleware' => ['admin']], function () {
    // rotas protegidas
});
```

### Credenciais

Definidas em `config/app.php`:

```php
'admin' => [
    'username' => 'admin',
    'password' => '...',
],
```

---

## API — Bearer tokens (Sanctum-lite)

### Configuração

`config/auth.php`:

| Chave | Descrição |
|-------|-----------|
| `token_prefix` | Prefixo do token (`mcrm_`) |
| `token_bytes` | Entropia (40 bytes → 80 hex) |
| `login_token_name` | Nome do token de login (`login`) |
| `login_token_ttl_days` | Expiração do login API (30 dias) |
| `tokenable_model` | Model que recebe tokens (`user`) |
| `cache_store` | Store de cache (`api_tokens`) |
| `allowed` | Allowlist IP/Origin para `/api/*` |

### Trait no model

```php
use MUCRM\engine\auth\concerns\has_api_tokens;

class user extends schema
{
    use has_api_tokens;
}
```

### Criar token de login

```php
$token = $user->create_login_token(['*']);
// Retorna new_access_token com plainTextToken (só uma vez)
echo $token->plainTextToken;
```

Revoga token anterior com mesmo nome (1 sessão API por usuário).

### Criar token nomeado

```php
$token = $user->create_token('mobile-app', ['read', 'write']);
```

### Logout API

```php
request()->user()->logout();
// Revoga token de login pelo nome configurado
```

### Middleware `auth:api`

Protege rotas da API com Bearer token:

```php
uri::group(['prefix' => 'api', 'middleware' => ['auth:api']], function () {
    uri::get('/me', [api_handler::class, 'me']);
});
```

1. Cliente envia `Authorization: Bearer mcrm_...`
2. Middleware valida o token
3. Usuário disponível em `request()->user()`

Resposta não autenticado: **401** JSON.

### Allowlist da API

Middleware `api.allow` (`ensure_api_allowed`) aplica `config('auth.allowed')` em todas as rotas `/api/*` automaticamente no dispatch.

```php
// Aberto
'allowed' => ['*'],

// Restrito
'allowed' => ['127.0.0.1', 'meudominio.com', '*.meudominio.com'],
```

---

## CSRF (formulários web)

Independente de auth — protege POST/PUT/PATCH/DELETE:

```html
<form method="POST">
  <?= csrf() ?>
</form>
```

Token em `$_SESSION` via `session::token()`. Falha → HTTP **419**.

Rotas webhook: `->without_csrf()`.

---

## Fluxo resumido

```
┌─────────────────────────────────────────────────────────┐
│  Request HTTP                                            │
├─────────────────────────────────────────────────────────┤
│  /user/*     → middleware user  → auth::user('user')     │
│  /admin/*    → middleware admin → session admin_session  │
│  /api/*      → api.allow + auth:api → Bearer + user()    │
│  POST forms  → CSRF _token                               │
└─────────────────────────────────────────────────────────┘
```

---

## Boas práticas

1. Use `logged()` / `account()` em código novo
2. API: envie `Authorization: Bearer mcrm_...`
3. Rotas sensíveis: sempre middleware explícito (`user`, `admin`, `auth:api`)
4. Formulários POST: sempre `<?= csrf() ?>`
