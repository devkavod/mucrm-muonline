<p align="center">
  <a href="https://mucrm.com.br">
    <img src="https://cdn.mucrm.com.br/logo-grande.png" alt="MUCRM Game Framework" width="520">
  </a>
</p>

<h1 align="center">MUCRM MU Online</h1>

<p align="center">
  Plataforma web completa para servidores de MU Online: site, painel do jogador,<br>
  loja, doações, fórum, rankings e painel administrativo, tudo em um só projeto.
</p>

<p align="center">
  <a href="https://packagist.org/packages/devkavod/mucrm-framework"><img src="https://img.shields.io/badge/feito%20com-MUCRM%20Framework%202.x-0a6cff?style=flat-square" alt="Feito com MUCRM Framework"></a>
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777bb4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/SQL%20Server%20%C2%B7%20MySQL%20%C2%B7%20PostgreSQL-suportados-334155?style=flat-square" alt="Bancos suportados">
  <img src="https://img.shields.io/badge/licen%C3%A7a-propriet%C3%A1ria-334155?style=flat-square" alt="Licença proprietária">
</p>

<p align="center">
  <a href="https://mucrm.com.br">Site</a> ·
  <a href="https://mucrm.com.br/docs">Documentação</a> ·
  <a href="https://github.com/devkavod/mucrm-framework">MUCRM Framework</a>
</p>

---

## Sobre

O **MUCRM MU Online** é o site e o sistema de gestão para servidores de MU Online da
[MUCRM](https://mucrm.com.br). Ele se conecta direto ao banco do servidor do jogo e entrega,
pronto para usar, tudo o que um servidor precisa na web: cadastro e painel do jogador,
rankings, eventos, loja de itens, doações com pagamento automático, fórum e um painel
administrativo completo.

Cada recurso é um módulo independente em `app/modules`, com rotas, handlers e views próprios,
e a aparência é trocada por temas.

## Feito com o MUCRM Framework

Este projeto é construído sobre o **[MUCRM Game Framework](https://github.com/devkavod/mucrm-framework)**
([`devkavod/mucrm-framework`](https://packagist.org/packages/devkavod/mucrm-framework)), o framework
PHP da MUCRM para aplicações de jogos online. O engine fica em `vendor/` e entrega a base de tudo
o que está aqui:

- roteamento, middlewares, CSRF e rate limiting;
- ORM com relacionamentos, query builder e migrations para SQL Server, MySQL e PostgreSQL;
- views `.mucrm.php` com layouts e temas;
- filas com jobs assinados, agendador por cron e envio de e-mails;
- autenticação, tokens de API, cache, logs e a CLI `php mucrm`.

Quer criar o seu próprio projeto com o framework?

```bash
composer global require devkavod/mucrm-installer
mucrm new meu-projeto
```

## Recursos

### Para o jogador

- **Conta:** cadastro, login, recuperação de senha, troca de e-mail, senha e Personal ID.
- **Personagens:** perfil, avatar, troca de nick, troca de classe e mover personagem.
- **Suporte:** abertura e acompanhamento de tickets.
- **VIP:** status do plano na conta, com opção de remover o VIP.
- **Launcher:** endpoints de API para o launcher do jogo.

### Comunidade e conteúdo

- **Rankings** configuráveis e **Hall da Fama**.
- **Eventos** e seus horários.
- **Castle Siege:** página da guerra e da guild dona do castelo.
- **Notícias e posts** com categorias, e **slider** na página inicial.
- **Fórum completo:** categorias, tópicos, curtidas, tags, perfis, cargos, moderação e banimentos.
- **Guias** com portal, categorias e páginas.
- **Streamers:** vitrine e painel para criadores de conteúdo.
- **Downloads** do jogo.

### Economia e monetização

- **Loja (WebShop):** itens com opções Excellent, Ancient, Harmony, Socket, Refine 380 e Fenrir,
  combos, pacotes, itens únicos e categorias.
- **Doações** com **Mercado Pago** e **InfinitePay**, entrega automática e promoções.
- **Mercado e leilão** entre jogadores.
- **Câmbio** de moedas e joias, **reciclagem** de itens e **pacotes**.
- **Roleta**, **sorteios** e **prêmios**.
- **Editor de itens** e **Workshop**.

### Administração

- **Painel administrativo** e **painel de sub-administrador** com dashboard.
- Gestão de contas, personagens, downloads e tickets.
- Configurações do sistema, rankings, eventos, mapas e da loja pelo painel.

### Aparência

- Temas prontos: **Castle**, **Warrior**, **Darkstyle**, **Sakura**, **Seraph**, **Technology**,
  **Umbra** e **Default**.
- Temas próprios para os painéis, a tela de entrada (gate) e os e-mails.

## Requisitos

- PHP 8.1 ou superior
- Composer 2
- Extensões PHP: `pdo`, `curl`, `json`, `openssl` e o driver do banco do servidor
  (`pdo_sqlsrv` ou `pdo_dblib` para SQL Server, `pdo_mysql`, `pdo_pgsql`)
- Apache com `mod_rewrite` (ex.: XAMPP)

## Instalação

```bash
git clone https://github.com/devkavod/mucrm-muonline.git
cd mucrm-muonline
composer install
```

O domínio deve apontar para a pasta `public/` do projeto (como no Laravel). Em hospedagem que não
deixa trocar a pasta, ou no XAMPP em `htdocs/projeto`, o `.htaccess` da raiz já desvia tudo para
`public/`. No nginx, use `root /caminho/do/projeto/public;` e
`try_files $uri $uri/ /index.php?$query_string;`.

Depois, acesse `/install` no navegador e siga o instalador web: ele valida o ambiente, grava a
configuração do banco e cria as tabelas. Ao final, o instalador cria `public/install/install.lock`;
para reinstalar, remova esse arquivo.

Ao atualizar um servidor que já estava instalado, rode `php mucrm migrate` uma vez: ele renomeia
as tabelas antigas do framework (`mucrm_jobs`, `mucrm_failed_jobs`, `mucrm_api_tokens`,
`mucrm_migrations`) para os nomes atuais e roda as migrations novas.

Para tarefas agendadas e filas, configure o cron do servidor:

```cron
* * * * * cd /caminho/do/projeto && php mucrm cron:run && php mucrm jobs:run
```

## Estrutura

```
app/
  http/          Handlers do site, do painel do jogador, do admin e da API
  modules/       Módulos (loja, doações, fórum, leilão, roleta...)
  shared/        Models e jobs compartilhados
config/          Sistema, rankings, eventos, mapas, loja e autenticação
database/        Migrations
public/          Raiz do site: index.php, imagens, js, css e o instalador web (public/install)
routes/          Rotas do site, do jogador, do admin e da API
themes/          Temas do site, painéis, gate e e-mails
mucrm            CLI (php mucrm)
```

## Testes

```bash
vendor/bin/phpunit
```

## Créditos

Desenvolvido por **[André Junior de Souza](https://github.com/devkavod)**, criador do
MUCRM Framework e fundador da **Devkavod**.

Construído com o **[MUCRM Game Framework](https://github.com/devkavod/mucrm-framework)**.

---

<p align="center">
  <sub>© MUCRM · Todos os direitos reservados.</sub>
</p>
