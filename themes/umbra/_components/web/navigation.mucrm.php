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

$icons = [
    'home'      => '<path d="M3 11 12 4l9 7M5 10v10h5v-6h4v6h5V10" />',
    'register'  => '<circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" />',
    'download'  => '<path d="M12 3v12m0 0-4-4m4 4 4-4M5 21h14" />',
    'info'      => '<circle cx="12" cy="12" r="9" /><path d="M12 11v6M12 7.5v.5" />',
    'rankings'  => '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4ZM7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4" />',
    'shoppings' => '<path d="M5 8h14l-1 13H6L5 8Zm4 0V6a3 3 0 0 1 6 0v2" />',
    'more'      => '<circle cx="12" cy="12" r="9" /><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z" />',
];

$icon = static fn (string $route): string => '<svg viewBox="0 0 24 24" aria-hidden="true">' . ($icons[$route] ?? $icons['more']) . '</svg>';

$chevron = '<svg class="um-nav__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>';

$link = static function (array $item): string {
    $active = to($item['route'])->is_route();

    return '<a href="' . e(to($item['route'])) . '"' . ($active ? ' aria-current="page"' : '') . ' class="um-nav__link' . ($active ? ' is-active' : '') . '">'
        . '<span>' . e($item['label']) . '</span></a>';
};
?>

<div class="um-nav" x-data="{ open: false }" @keydown.escape.window="open = false">

    <div class="um-nav__bar">

        <!-- Emblema à esquerda -->
        <a href="<?= e(to('home')) ?>" class="um-nav__emblem" aria-label="<?= e(config('app.server.name')) ?>">
            <span class="um-nav__brand"><?= e(config('app.server.name')) ?></span>
        </a>

        <nav class="um-nav__links" aria-label="Navegação principal">

            <?php foreach ($mainMenu as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>

            <?php if (!empty($extraMenu)): ?>
                <details class="um-nav__more">
                    <summary class="um-nav__link<?= $extraActive ? ' is-active' : '' ?>">
                        <span>Explorar</span><?= $chevron ?>
                    </summary>
                    <div class="um-nav__dropdown">
                        <p class="um-nav__dropdown-title"><?= e(config('app.server.name')) ?></p>
                        <p class="um-nav__dropdown-sub">Serviços e funcionalidades</p>
                        <?php foreach ($extraMenu as $item): ?>
                            <?php $active = to($item['route'])->is_route(); ?>
                            <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?> class="<?= $active ? 'is-active' : '' ?>"><?= e($item['label']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
            <?php endif; ?>

        </nav>

        <!-- Botão vermelho à direita, como no layout de referência -->
        <?php if (logged()): ?>
            <a href="<?= e(to('user.panel')) ?>" class="um-signin">Minha conta</a>
        <?php else: ?>
            <button type="button" class="um-signin" @click="login = true">Entrar</button>
        <?php endif; ?>

        <button type="button" class="um-nav__toggle" @click="open = !open" :aria-expanded="open" aria-label="Abrir menu">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path x-show="!open" d="M4 7h16M4 12h16M4 17h16" /><path x-show="open" x-cloak d="M6 6l12 12M18 6 6 18" /></svg>
        </button>

    </div>

    <!-- Menu mobile -->
    <div class="um-nav__mobile" x-show="open" x-cloak x-transition.opacity @click.outside="open = false">

        <?php foreach ($mainMenu as $item): ?>
            <?= $link($item) ?>
        <?php endforeach; ?>

        <?php if (!empty($extraMenu)): ?>
            <p class="um-nav__dropdown-title mt-3">Explorar</p>
            <?php foreach ($extraMenu as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <a href="<?= e(to('donation')) ?>" class="um-nav__link"><span>Loja</span></a>

    </div>

</div>
