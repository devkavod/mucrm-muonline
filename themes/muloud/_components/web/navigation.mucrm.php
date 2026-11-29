<?php
/**
 * Menu superior — mesmas rotas e nomes do tema default.
 */
$mainMenu = [
    ['label' => 'Home', 'route' => 'home'],
    ['label' => 'Cadastrar', 'route' => 'register'],
    ['label' => 'Downloads', 'route' => 'download'],
    ['label' => 'Informações', 'route' => 'info'],
    ['label' => 'Rankings', 'route' => 'rankings'],
    ['label' => 'Fórum', 'route' => 'plugins.forum'],
    ['label' => 'Doações VIP', 'route' => 'donation'],
];

$extraMenu = [];

if (config('app.plugins.market_items.active')) {
    $extraMenu[] = ['label' => 'Mercado', 'route' => 'plugins.market.item'];
}

if (config('app.plugins.shopping')) {
    $extraMenu[] = ['label' => 'Shoppings', 'route' => 'shoppings'];
}

if (config('app.plugins.roulette.active')) {
    $extraMenu[] = ['label' => 'Roleta', 'route' => 'plugins.roulette'];
}

$extraMenu[] = ['label' => 'Sorteios', 'route' => 'plugins.raffles'];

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

$link = static function (array $item, string $class = ''): string {
    $active = to($item['route'])->is_route();
    $classes = trim($class . ($active ? ' is-active' : ''));

    return '<a href="' . e(to($item['route'])) . '"'
        . ($classes !== '' ? ' class="' . e($classes) . '"' : '')
        . ($active ? ' aria-current="page"' : '')
        . '>' . e($item['label']) . '</a>';
};
?>

<header class="ml-top" x-data="{ scrolled: false, open: false }"
    x-init="scrolled = window.scrollY > 40; window.addEventListener('scroll', () => scrolled = window.scrollY > 40, { passive: true })"
    :class="scrolled && 'is-scrolled'">

    <div class="ml-top__inner">
        <a href="<?= e(to('home')) ?>" class="ml-top__brand" aria-label="<?= e(config('app.server.name', 'Início')) ?>">
            <img src="<?= e(theme_src('images/logo.png')) ?>" alt="" />
            <span><?= e(config('app.server.name', 'MUCRM')) ?></span>
        </a>

        <nav class="ml-nav" aria-label="Navegação principal">
            <?php foreach ($mainMenu as $item): ?>
                <?= $link($item) ?>
            <?php endforeach; ?>

            <?php if ($extraMenu): ?>
                <div class="ml-nav__more">
                    <button type="button" class="<?= $extraActive ? 'is-active' : '' ?>" aria-haspopup="true">
                        Loja &amp; Extras
                        <svg viewBox="0 0 12 12" aria-hidden="true"><path d="m3 4.5 3 3 3-3" /></svg>
                    </button>
                    <div class="ml-dropdown">
                        <?php foreach ($extraMenu as $item): ?>
                            <?= $link($item) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </nav>

        <div class="ml-top__actions">
            <?php if (logged()): ?>
                <a href="<?= e(to('user.panel')) ?>" class="ml-btn ml-btn--ghost ml-btn--sm">Minha Conta</a>
            <?php else: ?>
                <a href="<?= e(to('register')) ?>" class="ml-btn ml-btn--sm">Criar Conta</a>
            <?php endif; ?>

            <button type="button" class="ml-burger" @click="open = !open" :aria-expanded="open" aria-label="Abrir menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <div class="ml-drawer" x-show="open" x-transition.opacity x-cloak @click.outside="open = false">
        <?php foreach (array_merge($mainMenu, $extraMenu) as $item): ?>
            <?= $link($item) ?>
        <?php endforeach; ?>
    </div>
</header>
