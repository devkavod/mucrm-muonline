# MUCRM v3 — Migration Guide

Guia de migração da arquitetura **Maker Universe Core Runtime (MUCRM) v2 → v3**: facade `URI`, helpers concisos e diretivas de template para spoofing HTTP.

> **Compatibilidade:** código v2 continua funcionando. `Router`, `route()` e `:method('PUT')` permanecem válidos.

---

## Sumário

1. [Facade URI (ex-Router)](#1-facade-uri-ex-router)
2. [Helpers de URL](#2-helpers-de-url)
3. [Helpers de Request / Response](#3-helpers-de-request--response)
4. [Diretivas de view](#4-diretivas-de-view)
5. [Checklist de migração](#5-checklist-de-migração)

---

## 1. Facade URI (ex-Router)

A facade oficial passou a ser `URI`. A classe `Router` é um **alias de runtime** (`class_alias`) — plugins e `router.php` antigos não quebram.

| | v2 | v3 |
| --- | --- | --- |
| Import | `use MUCRM\Engine\Support\Facades\Router;` | `use MUCRM\Engine\Support\Facades\URI;` |
| Registro de rota | `Router::get(...)` | `URI::get(...)` |

### Lado a lado

```php
// v2
use MUCRM\Engine\Support\Facades\Router;

Router::get('/settings', [SettingsController::class, 'index'], 'user.settings');
Router::post('/settings/update', [SettingsController::class, 'update'], 'user.settings.update');
```

```php
// v3
use MUCRM\Engine\Support\Facades\URI;

URI::get('/settings', [SettingsController::class, 'index'], 'user.settings');
URI::post('/settings/update', [SettingsController::class, 'update'], 'user.settings.update');
```

```php
// Ainda válido em v3 (alias)
use MUCRM\Engine\Support\Facades\Router;

Router::get('/settings', [SettingsController::class, 'index'], 'user.settings');
```

Métodos estáticos inalterados: `get`, `post`, `put`, `patch`, `delete`, `group`, `dispatch`.

---

## 2. Helpers de URL

| Helper | Papel |
| --- | --- |
| `to($name, $params = [])` | Oficial v3 — URL de rota nomeada (Stringable; `->is_route()`) |
| `route($name, $params = [])` | Legado — string via `(string) to()` |
| `src($path)` | Asset em `/public` (alias de `asset`) |
| `theme_src($path)` | Asset do tema: `resources/views/{theme}/assets/...` |
| `plugin_src($plugin, $path)` | Asset do plugin: `app/Plugins/{Plugin}/assets/...` |

### Lado a lado

```php
// v2
$url = route('user.profile.show', ['id' => $user->id]);
<a href="{{ route('home') }}">Início</a>
<link href="{{ theme_asset('css/style.css') }}">
```

```php
// v3
$url = to('user.profile.show', ['id' => $user->id]);
<a href="{{ to('user.panel') }}">Painel</a>
<link href="{{ theme_src('css/style.css') }}">
<script src="{{ plugin_src('Profile', 'js/profile.js') }}"></script>
<img src="{{ plugin_src('Profile', 'images/avatar.png') }}">

// legado ainda funciona
$url = route('user.profile.show', ['id' => $user->id]);
```

### Link ativo no front

`to()` continua servindo de href. Encadeie `is_route()` para marcar ativo — várias rotas no mesmo call, sem `if`s.

```html
<a href="{{ to('shoppings') }}" class="{{ to('shoppings')->is_route() ? 'active' : '' }}">Shop</a>

<!-- esta URL e filhos (/shop/items; não casa /shopping) -->
<a href="{{ to('shoppings') }}" class="{{ to('shoppings')->is_route('*') ? 'active' : '' }}">Shop</a>

<!-- esta + outras rotas (ou prefixo nome.*) -->
<a href="{{ to('admin.posts') }}"
   class="{{ to('admin.posts')->is_route('admin.categories', 'admin.posts.*') ? 'active' : '' }}">

<?php $url = to('rankings.show', ['slug' => $slug]); ?>
<a href="<?= e($url) ?>" class="<?= $url->is_route() ? 'active' : '' ?>">
```

Estrutura esperada nos plugins:

```
app/Plugins/Profile/assets/css/profile.css
app/Plugins/Profile/assets/js/profile.js
app/Plugins/Profile/assets/images/avatar.png
```

---

## 3. Helpers de Request / Response

| Helper | Equivalente / uso |
| --- | --- |
| `req(?$key, $default)` | Atalho de `request()` — input ou objeto `Request` |
| `res()` | Builder fluente: JSON, flash e redirects |
| `json($data, $status = 200)` | JSON imediato e encerra a request |

### Request

```php
// v2
$email = request('email');
$page  = request()->input('page', 1);
```

```php
// v3
$email = req('email');
$page  = req('page', 1);
$all   = req(); // objeto Request (igual request())
```

### Validação — `check()` (v3) / `validate()` (legado)

`check()` é o método oficial v3 e **substitui** `validate()`. Os dois retornam o mesmo `array` filtrado pelas regras. Em falha: redirect back (web) ou JSON 422 (API).

```php
// v2
$validate = $req->validate([
    'nickname' => 'required|min:4|max:10',
], [
    'nickname.required' => 'O nickname é obrigatório.',
]);

// v3 — mesmo retorno (array)
$validate = $req->check([
    'nickname' => 'required|min:4|max:10',
], [
    'nickname.required' => 'O nickname é obrigatório.',
]);

$character->Name = $validate['nickname'];

// Pode acrescentar chaves no array depois
$validate['extra'] = 'valor';
$validate['coin']  = config('user.coins.0');
```

`validate()` continua existindo como alias de `check()` para compatibilidade.

---

### Response — JSON

```php
// v2
return request()->json(['ok' => true], 200);
return request()->json(['error' => 'Forbidden'], 403);
```

```php
// v3 — atalho
return json(['ok' => true]);
return json(['error' => 'Forbidden'], 403);

// v3 — fluente
return res()->status(201)->json(['created' => true]);
return res()->header('X-Cache', 'HIT')->json(['items' => $list]);
```

### Response — Flash + Redirect

`res()` espelha o contrato de `Request` (`message` / `type` na sessão `__flash_message`) e reutiliza `redirect()` / `back()` (incluindo proteção de Referer).

| Método | Papel |
| --- | --- |
| `message($text, $type = 'success')` | Flash genérico |
| `success($text)` / `error($text)` / `warning($text)` | Atalhos de tipo |
| `to($route, $params = [])` | Redirect 302 para rota nomeada (ou path) |
| `back(?$route = null, $params = [])` | Volta ao Referer seguro (ou rota) |
| `json($data, ?$status)` | JSON e exit |
| `status($code)` / `header($k, $v)` | Status e headers antes do término |

```php
// v2
return request()->message('Salvo com sucesso!')->redirect('dashboard');
return request()->messageError('Erro ao processar')->back();
```

```php
// v3
return res()->success('Salvo com sucesso!')->to('dashboard');
return res()->error('Erro ao processar')->back();
return res()->warning('Atenção')->to('user.settings');
return res()->message('Info custom', 'info')->back();
```

`res()` retorna `MUCRM\Engine\Support\Responder`.

### Leitura de Flash — `flash_message()`

Helper para **ler** a mensagem flash da sessão nos templates (sem precisar chamar a classe diretamente).

| Helper | Retorno |
| --- | --- |
| `flash_message()` | `array{type: string, message: string}` ou `null` |

```php
// v2 — direto no template
<?php if ($flash = \MUCRM\engine\support\request::get_flash_message()): ?>
    <div><?= e($flash['message']) ?></div>
<?php endif; ?>
```

```php
// v3 — helper limpo
<?php if ($flash = flash_message()): ?>
    <div><?= e($flash['message']) ?></div>
<?php endif; ?>
```

Os tipos retornados em `$flash['type']` são: `success`, `error`, `warning`.

> **Por que `Responder` e não `Response`?**  
> Já existe `MUCRM\Engine\Http\Response` — ela representa a **resposta de um cliente HTTP** (cURL/`PendingRequest`).  
> `Responder` é o **builder de saída** do seu controller (JSON, flash, redirect). Nomes diferentes evitam colisão e confusão de IDE/DI.

### Injeção no controller (DI)

O `dispatch` resolve `Request` e `Responder` automaticamente:

```php
public function index(Request $request, Responder $res, string $name)
{
    if (!$ok) {
        return $res->error('Falhou')->back();
    }

    return $this->view('...');
}
```

Equivalente sem injeção (helper):

```php
public function index(Request $request, string $name)
{
    if (!$ok) {
        return res()->error('Falhou')->back();
    }
}
```

---

## 4. Diretivas de view

Estruturas de controle **não mudam**: `:if`, `:foreach`, `:for`, `:empty`, etc.

### Formulário (HTTP spoofing + CSRF)

| Diretiva | Compila para |
| --- | --- |
| `:csrf` | `<input type="hidden" name="_token" value="...">` |
| `:put` | `<input type="hidden" name="_method" value="PUT">` |
| `:patch` | `<input type="hidden" name="_method" value="PATCH">` |
| `:delete` | `<input type="hidden" name="_method" value="DELETE">` |

### Layout — conteúdo e assets

| Diretiva | Papel |
| --- | --- |
| `:slot` | Legado — injeta o HTML da view no layout |
| `:content` | v3 — mesmo que `:slot` |
| `:styles` … `:endstyles` | Empilha CSS da view |
| `:scripts` … `:endscripts` | Empilha JS da view |
| `:include_styles` | No layout (`<head>`) — despeja a stack de styles |
| `:include_scripts` | No layout (antes de `</body>`) — despeja a stack de scripts |

```html
<!-- layout (raiz) -->
<head>
    ...
    :include_styles
</head>
<body>
    <main>:content</main>
    :include_scripts
</body>
```

```html
<!-- view do plugin / página -->
<div>...conteúdo...</div>

:styles
<link rel="stylesheet" href="{{ plugin_src('Profile', 'css/profile.css') }}">
:endstyles

:scripts
<script src="{{ plugin_src('Profile', 'js/profile.js') }}"></script>
:endscripts
```

O conteúdo dentro de `:styles` / `:scripts` **não** aparece no meio da página — só no ponto do layout onde está `:include_*`.

### Formulário — lado a lado

```html
<!-- v2 -->
<form method="POST" action="{{ route('admin.users.update', ['id' => $user->id]) }}">
    :csrf
    :method('PUT')
    ...
</form>
```

```html
<!-- v3 -->
<form method="POST" action="{{ to('admin.users.update', ['id' => $user->id]) }}">
    :csrf
    :put
    ...
</form>
```

---

## 5. Checklist de migração

- [ ] Novos `router.php` / rotas: preferir `use ...\URI` em vez de `Router`
- [ ] Controllers e views novas: preferir `to()` em vez de `route()`
- [ ] APIs JSON: preferir `json()` ou `res()->status()->json()`
- [ ] Controllers web: preferir `res()->success()->to()` / `res()->error()->back()` em vez de encadear no `Request`
- [ ] Inputs: preferir `req()` onde fizer sentido
- [ ] Formulários PUT/DELETE: preferir `:put` / `:delete` (junto com `:csrf`)
- [ ] **Não** remova imports `Router` nem `route()` de código legado sem necessidade — o alias garante BC
- [ ] Após alterar templates, limpe cache de views compiladas em `storage/` se estiver em produção

### Cheat sheet

```php
URI::get('/x', $handler, 'x.name');
to('x.name');
to('x.name', ['id' => 1]);
theme_src('css/style.css');
plugin_src('Profile', 'js/profile.js');
req('email');
$validate = $req->check(['name' => 'required']);
$validate['extra'] = 1;
json(['ok' => true], 200);
res()->status(422)->json(['errors' => $bag]);
res()->success('OK')->to('home');
res()->error('Falhou')->back();
res()->warning('Atenção')->to('user.settings');
```

```html
:csrf :put
:csrf :patch
:csrf :delete
:content
:include_styles
:include_scripts
:styles ... :endstyles
:scripts ... :endscripts
```
