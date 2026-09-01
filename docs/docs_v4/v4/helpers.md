# Helpers globais — MUCRM V4

Todos os helpers disponíveis no projeto, quando carregam e para que servem.

## Onde ficam e quando carregam

| Arquivo | Disponível em |
|---------|---------------|
| `bootstrap/helpers.php` | Todo o projeto (itens, avatar, tooltip) |
| `app/engine/core/helpers.php` | Handlers, views, services (helpers do framework) |

O arquivo do framework inclui o de domínio — **todos os helpers** estão disponíveis no seu código.

---

## Paths e sistema de arquivos

### `base_path(string $path = ''): string`

Raiz absoluta do projeto.

```php
base_path();           // C:\xampp\htdocs\website
base_path('config');   // .../config
```

---

### `app_path(string $path = ''): string`

Caminho da pasta `app/`.

```php
app_path('modules/shop/handlers');
```

---

### `public_path(string $path = ''): string`

Caminho absoluto no disco para `public/`.

---

### `safe_public_path(string $path, bool $asDirectory = true, bool $createDir = false): string`

Resolve caminho **dentro** de `public/` com proteção contra path traversal (`..`, paths absolutos, null bytes).

```php
$dir = safe_public_path('platform/avatar', true, true);
```

Lança `InvalidArgumentException` se o destino sair de `public/`.

---

### `base_url(string $path = ''): string`

URL base HTTP(S) com barra final opcional no path.

```php
base_url('api/status'); // https://site.com/api/status
```

---

### `mucrm_class_from_file(string $file): ?string`

Lê um arquivo PHP e retorna o FQCN (`Namespace\class_name`) ou `null`.

Usado por `module()` para descobrir handlers dinamicamente.

---

## Configuração

### `config(?string $key = null, mixed $default = null): mixed`

Usa os arquivos em `config/*.php`.

```php
config('app.server.name');
config('user.coins');
config(); // array completo
```

**Chaves especiais:** `app.base_url` e `app.domain` são resolvidas automaticamente.

Use sempre `config()` no seu código — handlers, models, views e services.

---

## Request e Response

### `request(?string $key = null, mixed $default = null)`

Singleton de `MUCRM\engine\support\request`.

```php
$req = request();           // objeto completo
$email = request('email');  // input GET/POST/JSON
```

**Métodos úteis no objeto:**

| Método | Descrição |
|--------|-----------|
| `input($key, $default)` | GET/POST/JSON com dot notation |
| `route($key, $default)` | Parâmetro da rota `{id}` |
| `to($key, $default)` | Alias de `route()` |
| `json($data, $status)` | Resposta JSON e `exit` |
| `redirect($url)` | Redirect |
| `check($rules)` | Validação (validator) |

---

### `req(?string $key, mixed $default = null)`

Atalho idêntico a `request()`.

---

### `res(): MUCRM\engine\support\responder`

Builder fluente de resposta HTTP.

```php
return res()->success('Salvo!')->back();
return res()->warning('Erro')->back();
return res()->json(['ok' => true], 200);
```

---

### `json(array $data, int $status = 200): never`

Atalho para `request()->json()` — encerra a execução.

---

## Autenticação

### `logged(string $guard = 'user'): bool`

Verifica se há sessão ativa no guard. **API V4 preferida.**

```php
if (logged()) { ... }
```

---

### `account(string $guard = 'user'): ?object`

Retorna o usuário autenticado ou `null`. **API V4 preferida.**

---

### `auth(string $guard = 'user'): ?user`

Alias legado — retorna `MUCRM\modules\account\models\user` ou `null`.

```php
auth()->email;
auth()->name;
```

---

### `auth_check(string $guard = 'user'): bool`

Alias legado de `logged()`.

---

## Validação e formulários

### `e(mixed $value): string`

Escape HTML (`htmlspecialchars` ENT_QUOTES). **Obrigatório** em outputs de usuário.

```php
<?= e($user->name) ?>
```

---

### `error(?string $field = null): string`

Primeira mensagem de validação (campo específico ou geral).

---

### `validation_errors(): array`

Todas as mensagens `['campo' => 'mensagem']`.

---

### `old(string $field, mixed $default = ''): mixed`

Valor anterior do POST após falha de validação (flash em sessão).

```php
<input value="<?= e(old('email')) ?>">
```

---

## Sessão e CSRF

### `session(?string $key = null, mixed $default = null)`

- Com chave: `session('foo')` → valor
- Sem chave: objeto com `get`, `set`, `has`, `forget`, `token`, `regenerate`, `destroy`

---

### `csrf_token(): string`

Token CSRF da sessão atual.

---

### `csrf(): string`

HTML `<input type="hidden" name="_token" ...>` pronto para formulários.

---

### `method(string $verb): string`

Spoof de método HTTP (`_method` hidden) para PUT/PATCH/DELETE.

```php
<form method="POST">
  <?= csrf() ?>
  <?= method('DELETE') ?>
```

---

## Views

### `view(string $path, array $data = []): string`

Renderiza template `.mucrm.php` e retorna HTML string.

```php
echo view('components.web.title', ['title' => 'Loja']);
```

Ver [views.md](../views.md) para resolução de paths, layouts e módulos.

---

### `layout(string $name, array $data = []): void`

Define layout padrão para próximas renderizações via `view::layout()`.

---

### Stacks de assets

| Helper | Uso |
|--------|-----|
| `stack_styles()` | No layout — imprime CSS empilhado |
| `stack_scripts()` | No layout — imprime JS empilhado |
| `push_style($html)` | Na view — adiciona CSS à pilha |
| `push_script($html)` | Na view — adiciona JS à pilha |
| `plug_style($plugin, $path)` | CSS de módulo via `plugin_src()` |
| `plug_script($plugin, $path)` | JS de módulo via `plugin_src()` |

```php
// No layout:
<?= stack_styles() ?>
<?= stack_scripts() ?>

// Na view do módulo:
plug_style('Shop', 'css/shop.css');
plug_script('Shop', 'js/shop.js');
```

---

## Rotas e URLs

### `to(string $name, array $params = []): string`

URL de rota nomeada.

```php
to('home');
to('plugins.market.item.tooltip', ['id' => $item->id]);
```

---

### `route(string $name, array $params = []): string`

Alias de `to()`.

---

### `redirect(string $url, int $status = 302): never`

Header `Location` + `exit`.

---

## Assets

| Helper | Descrição | Exemplo |
|--------|-----------|---------|
| `asset($path)` | URL em `/public/` | `asset('css/mucrm.css')` |
| `src($path)` | Igual a `asset()` | `src('images/logo.png')` |
| `resource($path)` | URL em `/public/assets/` | `resource('fonts/...')` |
| `theme_src($path)` | Asset do tema ativo | `theme_src('css/style.css')` |
| `theme_asset($path)` | Alias de `theme_src()` | |
| `plugin_src($plugin, $path)` | Asset de módulo | `plugin_src('Shop', 'js/app.js')` |

Implementação dos assets: helpers `asset()`, `src()`, `theme_src()` — ver [helpers.md](helpers.md).

---

## SEO (meta tags)

| Helper | Uso |
|--------|-----|
| `title(?string $title)` | Texto do `<title>` (escapado) |
| `description(?string $desc)` | Meta description |
| `image(?string $url)` | OG image URL |

Handlers podem definir via `->title('Página')` no `f_controller`.

---

## Módulos e plugins

### `plug(string $target, array $args = []): mixed`

Executa método de handler de módulo **sem** renderizar view completa.

**Formato:** `module::handler@method` (snake_case)

```php
$rankings = plug('hall_fame::home@rankings');
$data = plug('market::home@items');
```

Resolve classes em `MUCRM\modules\{module}\handlers\...`.

> **Importante:** `plug()` retorna o **retorno do método** (array, collection, etc.). Não use para handlers que retornam `$this->view()` — use variáveis passadas pelo handler à view.

---

### `module(string $target, array $params = []): mixed`

Dispatcher V4 com três formatos:

| Formato | Exemplo | Comportamento |
|---------|---------|---------------|
| `modulo@acao` | `shop@index` | Chama handler do módulo |
| `modulo:view.path` | `shop:admin.index` | Renderiza view do módulo |
| `dot.path` | `user.panel` | Renderiza view global |

---

### `authorize_plugin(string $pluginName, array $messages = []): void`

Bloqueia acesso se o plugin não estiver habilitado no seu plano.

```php
authorize_plugin('webshop');
```

---

## Cache e coleções

### `cache(?string $store = null): file_cache`

Acesso ao cache em arquivo (`storage/framework/cache/{store}/`).

```php
cache()->put('key', $value, 3600);
cache('api_tokens')->get($key);
```

---

### `collect(mixed $items = []): collection`

Cria `MUCRM\engine\eloquent\relations\collection`.

---

## Helpers de domínio (`bootstrap/helpers.php`)

Carregados pelo Composer — disponíveis em views e services.

| Função | Descrição |
|--------|-----------|
| `avatar(?string $imagem)` | URL do avatar ou default |
| `mark(string $hexa, int $size)` | Emblema de guild (imagem) |
| `item_image(?string $imagem)` | URL da imagem do item no shop |
| `item_display_name(?string $baseName, array $details)` | Nome exibido com sufixos/opções |
| `item_tooltip_line(string $text, string $key, bool $isExcellent)` | Linha HTML colorida do tooltip |
| `get_staffs()` | Lista staff online/offline |
| `get_accounts_online()` | Contagem por servidor |

**Em código namespaced**, use prefixo `\` para funções globais:

```php
\item_tooltip_line($line, $key, $isExcellent);
\item_display_name($name, $details);
```

---

## Facades úteis

Além dos helpers, você pode usar estas facades em rotas e services:

| Facade | Uso |
|--------|-----|
| `uri` | Definir rotas (`uri::get`, `uri::post`, grupos) |
| `DB` | Query raw e transações (`\DB::transaction(...)`) |
| `Cache` | Cache em arquivo (`\cache::store('default')->get('key')`) |

Para rotas, prefira `uri` — ver [routing.md](routing.md).

---

## Referência rápida por contexto

| Preciso… | Use |
|----------|-----|
| URL de rota | `to('nome.rota', ['id' => 1])` |
| Escapar HTML | `e($valor)` |
| Usuário logado | `auth()` ou `account()` |
| Verificar login | `logged()` ou `auth_check()` |
| Form POST seguro | `csrf()` |
| Input do request | `request('campo')` |
| Parâmetro `{id}` na rota | `request()->route('id')` |
| Flash de formulário | `old('campo')` |
| Renderizar partial | `view('modulo.partial', $data)` |
| Handler em view home | `plug('modulo::handler@metodo')` |
| Config | `config('chave.sub')` |
| Asset público | `src('js/mucrm.js')` |
| Asset do tema | `theme_src('css/style.css')` |
