# Documentação MUCRM Game Framework

Guia para desenvolver no site: rotas, handlers, módulos, banco, auth e helpers.

## V4 — Referência

| Documento | Conteúdo |
|-----------|----------|
| [v4/README.md](v4/README.md) | **Comece aqui** — visão geral e guia por tarefa |
| [v4/helpers.md](v4/helpers.md) | Todos os helpers globais |
| [v4/routing.md](v4/routing.md) | Rotas, `uri`, middleware, CSRF |
| [v4/handlers.md](v4/handlers.md) | Handlers, request, responder, validação |
| [v4/modules.md](v4/modules.md) | Plugins em `app/modules/` |
| [v4/eloquent.md](v4/eloquent.md) | ORM, relations, queries |
| [v4/auth.md](v4/auth.md) | Sessão, login, API tokens |
| [v4/config.md](v4/config.md) | Arquivos `config/` e `config()` |
| [v4/conventions.md](v4/conventions.md) | Namespaces e nomenclatura |
| [views.md](views.md) | Templates `.mucrm.php` |

## Estrutura do projeto (o que você edita)

```
website/
├── routes/                # Rotas globais (web, admin, user, api)
├── app/
│   ├── http/              # Handlers do site e admin
│   ├── modules/           # Seus plugins (shop, market, …)
│   └── shared/services/   # Serviços compartilhados (vault, pagamentos)
├── config/                # Configuração (config('app.server.name'))
├── themes/                # Temas e layouts
├── public/                # CSS, JS, imagens públicas
└── bootstrap/helpers.php  # Helpers de itens, avatar, tooltip
```

## Versão

**MUCRM Web 4.0** · PHP ^8.1 · PSR-4 `MUCRM\` → `app/`
