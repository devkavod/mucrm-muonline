<?php
// Menu no formato do modelo DarkStyle: links brancos e seta verde nos itens com submenu.
$rankingLinks = [];

foreach ((array) config('rankings.geral_stats.rankings') as $button) {
    if (!empty($button['slug'])) {
        $rankingLinks[] = ['label' => $button['title'] ?? $button['slug'], 'url' => to('rankings.show', ['slug' => $button['slug']])];
    }
}

$extras = [['label' => 'Notícias', 'url' => to('posts.all')]];

if (config('app.plugins.market_items.active')) {
    $extras[] = ['label' => 'Mercado de Itens', 'url' => to('plugins.market.item')];
}

if (config('app.plugins.market_character.active')) {
    $extras[] = ['label' => 'Mercado de Personagens', 'url' => to('plugins.market.character')];
}

if (config('app.plugins.roulette.active')) {
    $extras[] = ['label' => 'Roleta', 'url' => to('plugins.roulette')];
}

if (config('app.plugins.auction.active')) {
    $extras[] = ['label' => 'Leilões', 'url' => to('plugins.auction')];
}

if (config('app.plugins.packages')) {
    $extras[] = ['label' => 'Pacotes', 'url' => to('plugins.packages')];
}

if (config('app.plugins.shop_guardian')) {
    $extras[] = ['label' => 'Pacotes Promocionais', 'url' => to('guardian.packages.index')];
}

$menu = [
    ['label' => 'Home', 'url' => to('home')],
    ['label' => 'Informações', 'url' => to('info'), 'sub' => [
        ['label' => 'Jogadores Online', 'url' => to('players.online')],
        ['label' => 'Eventos', 'url' => to('events')],
    ]],
    ['label' => 'Cadastro', 'url' => to('register')],
    ['label' => 'Downloads', 'url' => to('download')],
    ['label' => 'Rankings', 'url' => to('rankings'), 'sub' => $rankingLinks],
    ['label' => 'Extras', 'url' => '#', 'sub' => $extras],
    ['label' => 'VIPs / Cash', 'url' => to('donation')],
];

if (config('app.plugins.shopping')) {
    $menu[] = ['label' => 'Shop', 'url' => to('shoppings')];
}
?>

<div id="menu" class="ds-menu" style="background-image: url('<?= e(theme_src('images/topnav_bg.gif')) ?>');" x-data="{ open: false }">

    <button type="button" class="ds-menu__toggle" @click="open = true" :aria-expanded="open">
        <span class="ds-burger" aria-hidden="true"><i></i><i></i><i></i></span> Menu
    </button>

    <ul class="topnav">
        <?php foreach ($menu as $item): ?>
            <li>
                <a href="<?= e((string) $item['url']) ?>"><?= e($item['label']) ?></a>
                <?php if (!empty($item['sub'])): ?>
                    <span aria-hidden="true" style="background-image: url('<?= e(theme_src('images/subnav_btn.gif')) ?>');"></span>
                    <ul class="subnav">
                        <?php foreach ($item['sub'] as $sub): ?>
                            <li><a href="<?= e((string) $sub['url']) ?>" style="background-image: url('<?= e(theme_src('images/dropdown_linkbg.gif')) ?>');"><?= e($sub['label']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>


    <!-- Menu mobile: gaveta em tela cheia que desliza da esquerda -->
    <div class="ds-drawer" :class="open && 'is-open'" x-cloak
        x-effect="document.documentElement.style.overflow = open ? 'hidden' : ''"
        @keydown.escape.window="open = false">

        <div class="ds-drawer__head">
            <a href="<?= e(to('home')) ?>" class="ds-drawer__brand"><?= e(config('app.server.name')) ?></a>
            <button type="button" class="ds-drawer__close" @click="open = false" aria-label="Fechar menu">&times;</button>
        </div>

        <nav class="ds-drawer__nav" aria-label="Menu">
            <?php foreach ($menu as $item): ?>
                <?php if (!empty($item['sub'])): ?>
                    <div x-data="{ sub: false }" class="ds-drawer__group">
                        <button type="button" class="ds-drawer__item" @click="sub = !sub" :aria-expanded="sub">
                            <span><?= e($item['label']) ?></span>
                            <span class="ds-drawer__arrow" :class="sub && 'is-open'" aria-hidden="true">&rsaquo;</span>
                        </button>
                        <div class="ds-drawer__sub" x-show="sub">
                            <?php if ((string) $item['url'] !== '#'): ?>
                                <a href="<?= e((string) $item['url']) ?>">&raquo; Ver <?= e($item['label']) ?></a>
                            <?php endif; ?>
                            <?php foreach ($item['sub'] as $sub): ?>
                                <a href="<?= e((string) $sub['url']) ?>">&raquo; <?= e($sub['label']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= e((string) $item['url']) ?>" class="ds-drawer__item"><span><?= e($item['label']) ?></span></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <p class="ds-drawer__foot">&copy; <?= e(date('Y')) ?> <?= e(config('app.server.name')) ?></p>

    </div>

</div>
