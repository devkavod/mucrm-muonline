# MUCRM V4 — Guia do desenvolvedor

Documentação para quem **cria rotas, handlers, módulos e integrações** no site. Foco em como usar as ferramentas — não em como o framework funciona por dentro.

## O que mudou na V4

- **Namespaces padronizados:** `MUCRM\modules\{plugin}\...`
- **Helpers unificados** em um único lugar — veja [helpers.md](helpers.md)
- **Relacionamentos Eloquent** com nomes padrão: `has_one`, `has_many`, `belongs_to`
- **Rotas e handlers** com a mesma API da V3 (`uri::`, `$this->view()`)

## Como uma página é montada

```
URL → rota → middleware (login, etc.) → handler → view → layout → HTML
```

Exemplo mínimo:

```php
// app/modules/meu_plugin/routes.php
uri::get('/minha-pagina', [web_handler::class, 'index'])->name('minha.pagina');

// app/modules/meu_plugin/handlers/web_handler.php
public function index(request $req, responder $res)
{
    $items = meu_model::query()->get();

    return $this->view('MeuPlugin.index', compact('items'))
        ->title('Minha Página');
}
```

## Onde colocar cada coisa

| Você quer… | Pasta |
|------------|-------|
| Página pública do site | `app/http/web/handlers/` ou `app/modules/{plugin}/handlers/` |
| Painel admin | `app/http/admin/handlers/` ou `app/modules/{plugin}/handlers/admin/` |
| Área logada do jogador | `app/http/web/user/handlers/` ou módulo + middleware `user` |
| Model / tabela | `app/modules/{plugin}/models/` |
| Template | `app/modules/{plugin}/views/` ou `themes/{tema}/` |
| Rotas do plugin | `app/modules/{plugin}/routes.php` |
| Rotas globais | `routes/web.php`, `routes/admin.php`, `routes/user.php`, `routes/api.php` |
| Configuração | `config/*.php` → leia com `config('chave')` |
| Serviço reutilizável | `app/shared/services/` |

## Guia rápido por tarefa

| Quero… | Documento |
|--------|-----------|
| Usar helpers (`config`, `auth`, `to`, `plug`…) | [helpers.md](helpers.md) |
| Criar rota e URL nomeada | [routing.md](routing.md) |
| Criar handler (controller) | [handlers.md](handlers.md) |
| Criar plugin / módulo | [modules.md](modules.md) |
| Consultar e salvar no banco | [eloquent.md](eloquent.md) |
| Login, sessão, API token | [auth.md](auth.md) |
| Ler e alterar config | [config.md](config.md) |
| Template `.mucrm.php`, layouts | [views.md](../views.md) |
| Padrões de código e namespaces | [conventions.md](conventions.md) |

## Constantes úteis

| Constante | Uso |
|-----------|-----|
| `MUCRM_ROOT` | Raiz do projeto |
| `MUCRM_APP_PATH` | Pasta `app/` |

```php
base_path('config/app.php');
app_path('modules/shop/handlers');
```

## Composer / autoload

Classes seguem PSR-4: `MUCRM\` → `app/`

```php
// MUCRM\modules\shop\handlers\web_handler
// → app/modules/shop/handlers/web_handler.php
```

Após criar classes novas: `composer dump-autoload -o`
