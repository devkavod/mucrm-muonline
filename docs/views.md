# Sistema de Views — MUCRM Game Framework V4

Documentação do motor de templates em `MUCRM\engine\template\view`.

O renderizador é **SSR puro (PHP)**, com suporte a **multi-tema**, **views por módulo**, **layouts**, **partials** e **stacks** de assets.

---

## Sumário

1. [Convenções de arquivo](#convenções-de-arquivo)
2. [Notação com ponto](#notação-com-ponto)
3. [Ordem de resolução](#ordem-de-resolução)
4. [Temas](#temas)
5. [Módulos](#módulos)
6. [Layouts](#layouts)
7. [Handlers (controllers)](#handlers-controllers)
8. [Partials e componentes](#partials-e-componentes)
9. [Stacks de assets](#stacks-de-assets)
10. [Páginas de erro](#páginas-de-erro)
11. [Helpers globais](#helpers-globais)
12. [Boas práticas](#boas-práticas)
13. [Referência rápida](#referência-rápida)

---

## Convenções de arquivo

| Item | Padrão |
|------|--------|
| Extensão | `.mucrm.php` |
| Separador lógico | `.` (ponto) vira `/` no disco |
| Exemplo | `user.info` → `user/info.mucrm.php` |

Você pode passar o caminho completo do arquivo quando quiser pular a resolução automática:

```php
view::render(app_path('modules/account/views/home.mucrm.php'), $data);
```

---

## Notação com ponto

A string passada para `view::render()` ou `$this->view()` é convertida em caminho físico:

```
components.web.sidebar  →  components/web/sidebar.mucrm.php
shop.admin.index        →  admin/index.mucrm.php  (dentro do módulo shop)
user.info               →  user/info.mucrm.php    (dentro do tema ativo)
```

O sufixo `.mucrm.php` é opcional na string — o engine adiciona automaticamente.

---

## Ordem de resolução

Quando você chama `view::render('minha.view')`, o engine monta uma lista de candidatos e usa o **primeiro arquivo que existir**.

```
┌─────────────────────────────────────────────────────────────┐
│  1. Prefixo explícito de módulo (ex: shop.admin.index)     │
│     → themes/{tema}/modules/shop/admin/index.mucrm.php      │
│     → app/modules/shop/views/admin/index.mucrm.php          │
├─────────────────────────────────────────────────────────────┤
│  2. Contexto de módulo (herdado da view pai)                │
│     → mesmas pastas acima, usando o slug do módulo ativo    │
├─────────────────────────────────────────────────────────────┤
│  3. Tema ativo (+ fallback default)                         │
│     → themes/{tema}/minha/view.mucrm.php                    │
├─────────────────────────────────────────────────────────────┤
│  4. Módulo detectado pelo arquivo que incluiu a view        │
│     (backtrace em app/modules/{slug}/views/)                │
└─────────────────────────────────────────────────────────────┘
```

### Prefixo explícito de módulo

Se o primeiro segmento da notação corresponde a um módulo com pasta `views/`, ele é tratado como módulo:

```php
// Resolve em app/modules/shop/views/admin/index.mucrm.php
$this->view('shop.admin.index');

// Ou, se existir override no tema:
// themes/default/modules/shop/admin/index.mucrm.php
$this->view('shop.admin.index');
```

### Contexto de módulo automático

Ao renderizar uma view **dentro** de `app/modules/shop/views/`, chamadas internas sem prefixo herdam o contexto `shop`:

```php
// Dentro de app/modules/shop/views/show.mucrm.php
<?= view('partials.socket') ?>
// → app/modules/shop/views/partials/socket.mucrm.php
```

O contexto é definido na **primeira renderização** (`renderDepth === 0`) e restaurado ao final da requisição.

### Tema ativo

Configurado em `config/system.php`:

```php
'theme' => 'default',
```

Com tema customizado `meu-tema`, a ordem de busca no tema é:

1. `themes/meu-tema/...`
2. `themes/default/...` (fallback)

---

## Temas

Estrutura recomendada do tema público:

```
themes/
└── default/
    ├── layouts/
    │   └── app.mucrm.php          ← layout principal
    ├── components/
    │   └── web/
    │       ├── sidebar.mucrm.php
    │       └── navigation.mucrm.php
    ├── user/
    │   └── info.mucrm.php
    └── modules/                   ← overrides opcionais por módulo
        └── shop/
            └── show.mucrm.php
```

### Override de módulo pelo tema

Se existir `themes/{tema}/modules/`, o engine prioriza views do tema antes das views nativas do módulo:

```
themes/default/modules/shop/show.mucrm.php   ← ganha
app/modules/shop/views/show.mucrm.php        ← fallback
```

Isso permite customizar telas de plugins sem alterar o código do módulo.

---

## Módulos

Cada plugin em `app/modules/{slug}/` pode ter views em:

```
app/modules/{slug}/views/
```

Exemplos reais do projeto:

| Notação | Arquivo |
|---------|---------|
| `shop.admin.index` | `app/modules/shop/views/admin/index.mucrm.php` |
| `roulette.home` | `app/modules/roulette/views/home.mucrm.php` |
| `market.item.home` | `app/modules/market/views/item/home.mucrm.php` |

---

## Layouts

Um **layout** envolve o conteúdo da view e recebe a variável `$content` (alias `$content_for_layout`).

### Via handler (recomendado)

```php
class info_handler extends handler
{
    protected string $layout = 'layouts.app';

    public function index()
    {
        return $this->view('user.info')->title('Minhas Informações');
    }
}
```

No `__destruct` do controller, o engine chama:

```php
view::render($viewPath, $viewData, $this->viewLayout);
```

### Layout no tema

`layouts.app` resolve para:

```
themes/{tema}/layouts/app.mucrm.php
```

Exemplo mínimo de layout:

```php
<!DOCTYPE html>
<html>
<head>
    <title><?= e(title()) ?></title>
    <?= \MUCRM\engine\template\view::stack('styles') ?>
</head>
<body>
    <?= $content ?? '' ?>
    <?= \MUCRM\engine\template\view::stack('scripts') ?>
</body>
</html>
```

### Via helper `layout()` (próxima renderização)

```php
layout('layouts.app', ['title' => 'Painel']);

echo view::render('user.dashboard', $data);
// A próxima chamada a render() sem layout explícito usa o layout definido
```

### Terceiro parâmetro direto

```php
view::render('user.info', $data, 'layouts.app');
```

### Resolução de layout

O engine tenta, nesta ordem:

1. Caminho absoluto (se for arquivo)
2. Notação com ponto via `resolve()` (tema / módulo)
3. Alias `layout-default` → `layouts.app`
4. Fallback legado: `app/engine/interval/views/{layout}.mucrm.php`

---

## Handlers (controllers)

Todo handler web estende `MUCRM\http\handler`, que por sua vez estende `f_controller`.

Fluxo típico:

```php
namespace MUCRM\http\web\user\handlers;

use MUCRM\http\handler;

class info_handler extends handler
{
    protected string $layout = 'layouts.app';

    public function index()
    {
        return $this->view('user.info', [
            'extra' => 'dado opcional',
        ])->title('Minhas Informações');
    }
}
```

| Método | Função |
|--------|--------|
| `$this->view($nome, $data)` | Define view + dados (não renderiza ainda) |
| `->title($title)` | Define título da página na sessão |
| `__destruct()` | Dispara `send_response()` e imprime o HTML |

O layout padrão do handler é `layouts.app`. Sobrescreva `$layout` na classe filha para mudar.

---

## Partials e componentes

Dentro de qualquer `.mucrm.php`, use o helper `view()` para incluir outra view **sem layout**:

```php
<?= view('components.web.sidebar') ?>
<?= view('components.web.alert-message') ?>
<?= view('panels.admin.components.input', [
    'label' => 'Email',
    'model' => 'mail_addr',
    'value' => old('mail_addr'),
]) ?>
```

Os dados passados no array ficam disponíveis como variáveis na partial (`extract` com `EXTR_SKIP`).

### Variáveis reservadas — evite colisão

O `render()` usa `extract($data, EXTR_SKIP)`. **Não passe** estas chaves nos dados se puder evitar:

| Chave | Motivo |
|-------|--------|
| `content` | Injetada pelo layout |
| `content_for_layout` | Alias do conteúdo no layout |
| `file` | Usada em páginas de erro |
| `line` | Usada em páginas de erro |
| `message` | Usada em páginas de erro |
| `trace` | Usada em páginas de erro |

---

## Stacks de assets

Empilhe CSS/JS extras por página. O layout imprime com `view::stack()`.

```php
// Em qualquer view durante a renderização
\MUCRM\engine\template\view::push('styles', '<link rel="stylesheet" href="...">');
\MUCRM\engine\template\view::push('scripts', '<script src="..."></script>');
```

No layout:

```php
<?= \MUCRM\engine\template\view::stack('styles') ?>
<?= \MUCRM\engine\template\view::stack('scripts') ?>
```

As stacks são **limpas automaticamente** ao final da requisição (`renderDepth === 0`).

---

## Páginas de erro

Use `view::render_error($code, $data)` — nunca renderize erros com layout da aplicação.

```php
view::render_error(500, [
    'message' => $e->getMessage(),
    'file'    => $e->getFile(),
    'line'    => $e->getLine(),
    'trace'   => $e->getTraceAsString(),
]);
```

Comportamento:

- Renderiza **isolado** (sem layout, sem sidebar, sem contexto de módulo)
- Usa `app/engine/interval/views/errors/{code}.mucrm.php`
- Em falha catastrófica, exibe HTML mínimo com mensagem + arquivo + linha reais

Códigos disponíveis: `403`, `404`, `405`, `419`, `500`.

Com `system.debug = true`, a página `500` exibe stack trace completo.

---

## Helpers globais

| Helper | Retorno | Uso |
|--------|---------|-----|
| `view($path, $data)` | `string` | Renderiza partial/view sem layout |
| `layout($name, $data)` | `void` | Define layout da próxima renderização |
| `title()` | `string` | Título da página (sessão) |
| `description()` | `string` | Meta description |
| `e($value)` | `string` | Escape HTML |

Exemplo em layout:

```php
<title><?= e(title()) ?></title>
<meta name="description" content="<?= e(description()) ?>" />
```

---

## Boas práticas

### 1. Prefira notação com ponto

```php
// ✅ Claro e portável
$this->view('shop.admin.index');

// ⚠️ Funciona, mas acopla ao caminho físico
$this->view(app_path('modules/shop/views/admin/index.mucrm.php'));
```

### 2. Separe layout de partial

- **Layout** → estrutura HTML (`layouts.app`, `layouts.auth`)
- **View** → conteúdo da página
- **Component** → bloco reutilizável (`components.web.sidebar`)

### 3. Dados explícitos no handler

Passe para a view só o que ela precisa. Evite lógica pesada dentro do `.mucrm.php`.

### 4. Use o tema para customização visual

Mantenha lógica nos módulos e aparência em `themes/{tema}/`. Use `themes/{tema}/modules/` para sobrescrever telas de plugins.

### 5. Eager load antes da view

Se a view acessa relações Eloquent (`$user->characters`, `account()->get_coins()`), carregue no handler ou no `auth::user()` com `with()` / `load()` — lazy loading é bloqueado em debug.

### 6. Caminho absoluto quando necessário

Views fora do tema ativo ou fora da árvore de módulos podem ser referenciadas diretamente:

```php
view::render(base_path('themes/panels/admin/account/index.mucrm.php'), $data);
```

---

## Referência rápida

### API da classe `view`

```php
use MUCRM\engine\template\view;

// Render principal
view::render(string $view, array $data = [], ?string $layout = null): string

// Definir layout para próxima render
view::layout(string $path, array $data = []): void

// Erros HTTP
view::render_error(int $code, array $data = []): string

// Stacks
view::push(string $stack, string $content): void
view::stack(string $name): string
```

### Mapa mental

```
Handler
  └── $this->view('user.info')
        └── themes/default/user/info.mucrm.php
              └── layout: themes/default/layouts/app.mucrm.php
                    ├── $content      (HTML da view)
                    ├── view('components.web.navigation')
                    └── view('components.web.sidebar')
```

### Estrutura geral do projeto

```
website/
├── app/
│   ├── engine/template/view.php    ← motor
│   ├── engine/interval/views/      ← erros + layouts legados
│   ├── http/.../handlers/        ← controllers
│   └── modules/{plugin}/views/     ← views de plugins
├── themes/
│   ├── default/                    ← tema público (system.theme)
│   └── panels/admin/               ← views do painel admin
├── config/system.php               ← 'theme' => 'default'
└── docs/views.md                   ← este arquivo
```

---

## Troubleshooting

| Problema | Causa provável | Solução |
|----------|----------------|---------|
| `View [x] não encontrada` | Caminho não bate com nenhum candidato | Verifique notação, tema ativo e se o módulo tem pasta `views/` |
| Erro aponta arquivo errado no 500 | Colisão de variável `file` nos dados | Use chaves diferentes ou confie no `render_error()` |
| Sidebar dispara lazy loading | User sem `with()`/`load()` | Carregue relações no auth ou no handler |
| Layout não aparece | `view()` helper sem terceiro parâmetro e sem `$layout` no handler | Defina `protected string $layout` no handler |
| Override de módulo não funciona | Pasta `themes/{tema}/modules/` não existe | Crie a pasta ou use o nome correto do módulo |

---

**MUCRM Game Framework V4** — motor de views em `app/engine/template/view.php`
