# Configuração — MUCRM V4

## Arquivos em `config/`

```
config/
├── app.php          # Servidor, plugins ativos, admin, VIP
├── system.php       # Tema, ambiente, banco, mail
├── auth.php         # Tokens API
├── user.php         # Moedas do painel
├── character.php    # Classes, resets
├── gate.php         # Gate
├── webshop.php      # Shop
├── events.php       # Eventos
├── map.php          # Mapas
└── rankings.php     # Rankings
```

Cada arquivo retorna um **array PHP**. Acesse com dot notation:

```php
config('app.server.name');
config('system.environment');        // local | production
config('app.plugins.market_items.active');
config('system.database.default');
```

## Arquivos mais usados

### `config/app.php`

| Seção | Exemplo |
|-------|---------|
| `server` | Nome, season, exp, level max |
| `plugins` | Ligar/desligar módulos (`market_items`, `shopping`…) |
| `admin` | Login do painel admin |
| `vip` | Tipos de VIP |

### `config/system.php`

| Seção | Exemplo |
|-------|---------|
| `theme` | Tema ativo (`default`) |
| `environment` | `local` ou `production` |
| `debug` | Erros detalhados on/off |
| `database` | Conexão sqlsrv / mysql / pgsql |
| `mail` | SMTP |

### `config/user.php`

Moedas do painel (`coins`), opções do jogador logado.

### `config/auth.php`

Tokens da API — ver [auth.md](auth.md).

## Chaves especiais

Resolvidas automaticamente (não precisa definir manualmente):

| Chave | Uso |
|-------|-----|
| `app.base_url` | URL base do site |
| `app.domain` | Domínio |

## Plugins ativos

```php
if (!config('app.plugins.market_items.active')) {
    res()->back('home');
}

// Ou no construtor do handler / início do routes.php
authorize_plugin('webshop');
```

## Ambiente

```php
config('system.environment');  // local | production
config('system.debug');
```

Em **produção**, ao salvar config pelo admin, o sistema otimiza cache de rotas automaticamente.

## Banco de dados

```php
config('system.database.default');
config('system.database.sqlsrv.connection.host');
config('system.database.sqlsrv.connection.database');
```

## Tema e assets

```php
config('system.theme');  // default
theme_src('css/style.css');  // themes/{tema}/css/style.css
```

## Mail

```php
config('system.mail.host');
config('system.mail.from.address');
```

## Alterar config pelo código (admin)

Usado pelos handlers de configuração do painel:

```php
use MUCRM\engine\support\config\config_write;

config_write::set('app.server.name', 'Meu Servidor');

config_write::set_many([
    'app.admin.username' => 'admin',
    'system.environment' => 'production',
]);
```

## Criar nova config

1. Adicione `config/meu_arquivo.php` retornando um array
2. Leia com `config('meu_arquivo.chave')`
3. Se for editável no admin, use `config_write::set('meu_arquivo.chave', $valor)`

## Convenção de chaves

| Arquivo | Prefixo |
|---------|---------|
| `app.php` | `app.*` |
| `system.php` | `system.*` |
| `auth.php` | `auth.*` |
| `user.php` | `user.*` |
