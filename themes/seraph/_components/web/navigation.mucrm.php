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

// Links divididos em dois grupos (o segundo inclui o Explorar).
$split = (int) ceil(count($mainMenu) / 2);
$left  = array_slice($mainMenu, 0, $split);
$right = array_slice($mainMenu, $split);

$chevron = '<svg class="sr-nav__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>';

$link = static function (array $item): string {
    $active = to($item['route'])->is_route();

    return '<a href="' . e(to($item['route'])) . '"' . ($active ? ' aria-current="page"' : '') . ' class="sr-nav__link' . ($active ? ' is-active' : '') . '">'
        . '<span>' . e($item['label']) . '</span></a>';
};
?>

<div class="sr-nav" x-data="{ open: false }" @keydown.escape.window="open = false">

    <div class="sr-nav__bar">

        <a href="<?= e(to('home')) ?>" class="sr-nav__brand xl:hidden"><?= e(config('app.server.name')) ?></a>

        <nav class="sr-nav__side sr-nav__side--left" aria-label="Navegação principal">
            <?php foreach ($left as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>
        </nav>

        <nav class="sr-nav__side sr-nav__side--right" aria-label="Mais páginas">

            <?php foreach ($right as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>

            <?php if (!empty($extraMenu)): ?>

                <details class="sr-nav__more group">

                    <summary class="sr-nav__link<?= $extraActive ? ' is-active' : '' ?>">
                        <span>Explorar</span><?= $chevron ?>
                    </summary>

                    <div class="sr-nav__dropdown">

                        <p class="sr-nav__dropdown-title"><?= e(config('app.server.name')) ?></p>
                        <p class="sr-nav__dropdown-sub">Serviços e funcionalidades</p>

                        <?php foreach ($extraMenu as $item): ?>
                            <?php $active = to($item['route'])->is_route(); ?>
                            <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?> class="<?= $active ? 'is-active' : '' ?>">
                                <?= e($item['label']) ?>
                            </a>
                        <?php endforeach; ?>

                    </div>

                </details>

            <?php endif; ?>

        </nav>

        <!-- Dois botões fixos à direita: amarelo e ciano, como no layout de referência -->
        <div class="sr-nav__cta">
            <?php if (logged()): ?>
                <a href="<?= e(to('donation')) ?>" class="sr-cta sr-cta--gold<?= $donationActive ? ' is-active' : '' ?>">Loja</a>
                <a href="<?= e(to('user.panel')) ?>" class="sr-cta sr-cta--cyan">Minha conta</a>
            <?php else: ?>
                <a href="<?= e(to('register')) ?>" class="sr-cta sr-cta--gold">Cadastrar</a>
                <button type="button" class="sr-cta sr-cta--cyan" @click="login = true">Entrar</button>
            <?php endif; ?>
        </div>

        <button type="button" class="sr-nav__toggle xl:hidden" @click="open = !open" :aria-expanded="open" aria-label="Abrir menu">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path x-show="!open" d="M4 7h16M4 12h16M4 17h16" /><path x-show="open" x-cloak d="M6 6l12 12M18 6 6 18" /></svg>
        </button>

    </div>

    <!-- Menu mobile -->
    <div class="sr-nav__mobile xl:hidden" x-show="open" x-cloak x-transition.opacity @click.outside="open = false">

        <p class="sr-nav__dropdown-title">Navegação</p>

        <?php foreach ($mainMenu as $item): ?>
            <?= $link($item) ?>
        <?php endforeach; ?>

        <?php if (!empty($extraMenu)): ?>
            <p class="sr-nav__dropdown-title mt-3">Explorar</p>
            <?php foreach ($extraMenu as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="mt-4 grid grid-cols-2 gap-2">
            <a href="<?= e(to('donation')) ?>" class="sr-cta sr-cta--gold">Loja</a>
            <?php if (logged()): ?>
                <a href="<?= e(to('user.panel')) ?>" class="sr-cta sr-cta--cyan">Minha conta</a>
            <?php else: ?>
                <button type="button" class="sr-cta sr-cta--cyan" @click="open = false; login = true">Entrar</button>
            <?php endif; ?>
        </div>

    </div>

</div>
