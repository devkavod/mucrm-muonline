<?php
$mainMenu = [
    ['label' => 'Início', 'route' => 'home'],
    ['label' => 'Cadastrar', 'route' => 'register'],
    ['label' => 'Downloads', 'route' => 'download'],
    ['label' => 'Informações', 'route' => 'info'],
    ['label' => 'Rankings', 'route' => 'rankings'],
];

$extraMenu = [];

if (config('app.plugins.market_items.active')) {
    $extraMenu[] = ['label' => 'Mercado de Itens', 'route' => 'plugins.market.item'];
}

if (config('app.plugins.shopping')) {
    $mainMenu[] = ['label' => 'Shoppings', 'route' => 'shoppings'];
}

if (config('app.plugins.roulette.active')) {
    $extraMenu[] = ['label' => 'Roleta', 'route' => 'plugins.roulette'];
}

if (config('app.plugins.auction.active')) {
    $extraMenu[] = ['label' => 'Leilões', 'route' => 'plugins.auction'];
}

if (config('app.plugins.packages')) {
    $extraMenu[] = ['label' => 'Pacotes', 'route' => 'plugins.packages'];
}

if (config('app.plugins.shop_guardian')) {
    $extraMenu[] = ['label' => 'Pacotes Promocionais', 'route' => 'guardian.packages.index'];
}

if (config('app.plugins.market_character.active')) {
    $extraMenu[] = ['label' => 'Mercado de Personagens', 'route' => 'plugins.market.character'];
}

$extraActive = false;

foreach ($extraMenu as $item) {
    if (to($item['route'])->is_route()) {
        $extraActive = true;
        break;
    }
}

$donationActive = to('donation')->is_route();

// Metade dos links de cada lado do centro do menu.
$split = (int) ceil(count($mainMenu) / 2);
$left  = array_slice($mainMenu, 0, $split);
$right = array_slice($mainMenu, $split);

$chevron = '<svg class="wr-nav__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>';

$link = static function (array $item): string {
    $active = to($item['route'])->is_route();

    return '<a href="' . e(to($item['route'])) . '"' . ($active ? ' aria-current="page"' : '') . ' class="wr-nav__link' . ($active ? ' is-active' : '') . '">'
        . '<span>' . e($item['label']) . '</span></a>';
};
?>

<div class="wr-nav" x-data="{ open: false }" @keydown.escape.window="open = false">

    <div class="wr-nav__bar">

        <a href="<?= e(to('home')) ?>" class="wr-nav__brand lg:hidden"><?= e(config('app.server.name')) ?></a>

        <nav class="wr-nav__side wr-nav__side--left" aria-label="Navegação principal">
            <?php foreach ($left as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>
        </nav>

        <nav class="wr-nav__side wr-nav__side--right" aria-label="Mais páginas">

            <?php foreach ($right as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>

            <?php if (!empty($extraMenu)): ?>

                <details class="wr-nav__more group">

                    <summary class="wr-nav__link<?= $extraActive ? ' is-active' : '' ?>">
                        <span>Explorar</span><?= $chevron ?>
                    </summary>

                    <div class="wr-nav__dropdown">

                        <p class="wr-nav__dropdown-title"><?= e(config('app.server.name')) ?></p>
                        <p class="wr-nav__dropdown-sub">Serviços e funcionalidades</p>

                        <?php foreach ($extraMenu as $item): ?>
                            <?php $active = to($item['route'])->is_route(); ?>
                            <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?> class="<?= $active ? 'is-active' : '' ?>">
                                <?= e($item['label']) ?>
                            </a>
                        <?php endforeach; ?>

                    </div>

                </details>

            <?php endif; ?>

            <a href="<?= e(to('donation')) ?>" class="wr-btn wr-btn--gold wr-btn--sm wr-nav__shop<?= $donationActive ? ' is-active' : '' ?>">Loja</a>

        </nav>

        <button type="button" class="wr-nav__toggle lg:hidden" @click="open = !open" :aria-expanded="open" aria-label="Abrir menu">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path x-show="!open" d="M4 7h16M4 12h16M4 17h16" /><path x-show="open" x-cloak d="M6 6l12 12M18 6 6 18" /></svg>
        </button>

    </div>

    <!-- Menu mobile -->
    <div class="wr-nav__mobile lg:hidden" x-show="open" x-cloak x-transition.opacity @click.outside="open = false">

        <p class="wr-nav__dropdown-title">Navegação</p>

        <?php foreach ($mainMenu as $item): ?>
            <?= $link($item) ?>
        <?php endforeach; ?>

        <?php if (!empty($extraMenu)): ?>
            <p class="wr-nav__dropdown-title mt-3">Explorar</p>
            <?php foreach ($extraMenu as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <a href="<?= e(to('donation')) ?>" class="wr-btn wr-btn--gold mt-4 w-full">Loja</a>

    </div>

</div>
