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

$link = static function (array $item): string {
    $active = to($item['route'])->is_route();

    return '<a href="' . e(to($item['route'])) . '"' . ($active ? ' aria-current="page"' : '') . ' class="sk-nav__link' . ($active ? ' is-active' : '') . '">' . e($item['label']) . '</a>';
};
?>

<div class="sk-nav" x-data="{ open: false }" @keydown.escape.window="open = false">

    <div class="sk-nav__bar">

        <a href="<?= e(to('home')) ?>" class="sk-nav__logo" aria-label="<?= e(config('app.server.name')) ?>">
            <img src="<?= e(theme_src('images/logo.png')) ?>" alt="<?= e(config('app.server.name')) ?>" />
        </a>

        <nav class="sk-nav__links" aria-label="Navegação principal">

            <?php foreach ($mainMenu as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>

            <?php if (!empty($extraMenu)): ?>
                <details class="sk-nav__more">
                    <summary class="sk-nav__link<?= $extraActive ? ' is-active' : '' ?>">
                        Explorar
                        <svg class="sk-nav__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                    </summary>
                    <div class="sk-nav__dropdown">
                        <?php foreach ($extraMenu as $item): ?>
                            <?php $active = to($item['route'])->is_route(); ?>
                            <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?> class="<?= $active ? 'is-active' : '' ?>"><?= e($item['label']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
            <?php endif; ?>

            <a href="<?= e(to('donation')) ?>" class="sk-nav__link<?= to('donation')->is_route() ? ' is-active' : '' ?>">Loja</a>

        </nav>

        <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>" class="sk-nav__cta">
            <?= logged() ? 'Minha conta' : 'Criar conta' ?>
        </a>

        <button type="button" class="sk-nav__toggle" @click="open = !open" :aria-expanded="open" aria-label="Abrir menu">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path x-show="!open" d="M4 7h16M4 12h16M4 17h16" /><path x-show="open" x-cloak d="M6 6l12 12M18 6 6 18" /></svg>
        </button>

    </div>

    <div class="sk-nav__mobile" x-show="open" x-cloak x-transition.opacity @click.outside="open = false">

        <?php foreach ($mainMenu as $item): ?>
            <?= $link($item) ?>
        <?php endforeach; ?>

        <?php foreach ($extraMenu as $item): ?>
            <?= $link($item) ?>
        <?php endforeach; ?>

        <a href="<?= e(to('donation')) ?>" class="sk-nav__link">Loja</a>

    </div>

</div>
