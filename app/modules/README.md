# Módulos

Cada pasta aqui é um módulo do site: uma funcionalidade com suas próprias rotas, telas e
tabelas. O que é comum a todos (base dos handlers, middlewares, páginas fixas do site) fica em
`app/http`, e os serviços usados por vários módulos (baú, moedas, pagamentos) ficam em
`app/shared`.

## Estrutura de um módulo

```
app/modules/{módulo}/
├── routes.php          rotas do módulo (carregadas sozinhas, não precisa registrar)
├── handlers/
│   ├── admin/          telas do painel admin (/admin/...)
│   ├── web/ ou user/   páginas do site e da área do jogador
├── models/             tabelas do módulo
├── support/            regras de negócio (services, validações)
└── views/              telas (.mucrm.php)
```

Todo `app/modules/*/routes*.php` é lido automaticamente junto com `routes/*.php`. Em produção as
rotas e a configuração ficam em cache: depois de criar ou mudar rotas, rode
`php mucrm cache:compile` (ou `php mucrm cache:clear` para voltar a ler os arquivos).

Cada classe tem um docblock explicando o que faz; os handlers trazem a rota de cada método.

## Ligar e desligar

Os módulos opcionais têm uma chave em `config/app.php`, em `plugins`. A maioria pode ser ligada
pelo próprio painel admin (a tela grava a config). Com o módulo desligado, as páginas do site
voltam para a home ou para o painel do jogador.

Para mudar direto no arquivo, edite `config/app.php`, por exemplo:

```php
'plugins' => [
    'roulette' => ['active' => false, 'cost' => 5, 'coin' => 0],
    'shop_guardian' => false,
],
```

e, em produção, rode `php mucrm cache:compile`.

## Índice

| Módulo | O que faz | Painel admin | Liga/desliga |
|---|---|---|---|
| `account` | Modelos do jogo: conta (MEMB_INFO), personagem, guild, baú, status de conexão, saldos e tickets de suporte. | - | sempre ativo |
| `auction` | Leilão de itens: o jogador dá lances com moeda do site; o vencedor recebe na Central de Prêmios. | `/admin/auction` | `plugins.auction.active` (só pelo arquivo) |
| `castle_siege` | Dono atual do Castle Siege para o bloco do castelo no site. | `/admin/config/website` (aba Castle) | `castle_siege.active` |
| `donate` | Doações via Mercado Pago e InfinitePay, faixas de promoção com bônus e brindes. | `/admin/donate/promotions` e `/admin/config/website` (aba Doação) | gateways em `user.donation` |
| `exchange` | Câmbio entre duas moedas do servidor na área do jogador. | `/admin/config/user` (Câmbio) | `user.exchange.active` |
| `forum` | Fórum com seções, categorias, cargos, permissões, tags, curtidas e moderação. | `/admin/forum` | sempre ativo |
| `guide` | Guia do jogo (`/guia`): páginas organizadas em categorias, com busca. | `/admin/guide` | sempre ativo |
| `hall_fame` | Rankings e campeões de eventos da home. | `/admin/config/rankings` | `rankings.home_stats.enable` |
| `item_editor` | Editor de baú do admin: adiciona e remove itens de uma conta, com auditoria. | `/admin/item-editor` | sempre ativo |
| `market` | Mercado entre jogadores: venda de personagens e de itens do baú, com taxa. | `/admin/config/plugin` | `plugins.market_character.active`, `plugins.market_items.active` |
| `package` | Loja de pacotes: moedas, dias de VIP ou combo dos dois. | `/admin/packages` | `plugins.packages` (botão no painel) |
| `post` | Notícias do site, com categorias e comentários. | `/admin/posts` | sempre ativo |
| `prizes` | Central de Prêmios: itens ganhos esperam o resgate para o baú. | `/admin/prizes` | sempre ativo |
| `raffle` | Sorteios de moeda, VIP ou item entre as contas online. | `/admin/raffles` | sempre ativo |
| `recycle` | Reciclagem: troca itens do baú por moedas conforme regras. | `/admin/recycle` | `plugins.recycle.active` (botão no painel) |
| `roulette` | Roleta paga com prêmios por peso (moeda, VIP, item ou nada). | `/admin/roulette` | `plugins.roulette.active` (botão no painel) |
| `shop` | Loja de itens (com opções e taxas) e loja de combos; catálogo e importação do Item.txt. | `/admin/shoppings`, `/admin/shopping/combo` | `plugins.shopping`, `plugins.shopping_combo` |
| `shop_guardian` | Pacotes entregues pelo NPC do jogo por código de resgate. | `/admin/guardian/packages` | `plugins.shop_guardian` |
| `slider` | Banners do site: carrossel da home e janela de aviso (modal). | `/admin/sliders` | sempre ativo |
| `streamer` | Streamers parceiros: código de indicação nas doações, comissão e saques. | `/admin/streamers` | por conta (`streamer_active`) |
| `studio` | MUCRM Studio: editor de arquivos e terminal do site dentro do painel. | `/studio` | sempre ativo (só admin) |
| `workshop` | Workshop: o jogador paga para melhorar itens do baú (nível, opções, excellent…). | `/admin/workshop` | `plugins.workshop.active` (botão no painel) |

As chaves sem prefixo ficam em `config/app.php` (`plugins.x` = `app.plugins.x`), exceto
`user.*` (`config/user.php`) e `rankings.*` (`config/rankings.php`).

## Criando um módulo

1. Crie `app/modules/{nome}/` com `routes.php` e `handlers/`.
2. Handlers estendem `MUCRM\http\handler` (`$layout` escolhe o layout do site ou do painel).
3. Proteja as rotas com os middlewares de `app/http/middlewares`: `admin_auth` para o painel e
   `user_auth` (ou `auth:user`) para a área do jogador.
4. Se o módulo for opcional, leia uma chave em `config('app.plugins.{nome}')` no `__construct`
   dos handlers públicos, como os módulos acima.
5. Tabelas novas vão em `database/migrations`.
