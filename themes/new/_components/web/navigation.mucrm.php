<?php
/*
 * Menu principal: todos os itens no mesmo nível (sem submenus).
 * 'badge' mostra um selo ao lado do item; 'external' abre em nova aba.
 * Itens de módulo só aparecem com o módulo ativo. O Fórum usa config('app.forum_url').
 */
$weosNav = array_values(array_filter([
    ['url' => to('home'), 'route' => 'home', 'label' => 'Início'],
    ['url' => to('register'), 'route' => 'register', 'label' => 'Cadastro'],
    ['url' => to('download'), 'route' => 'download', 'label' => 'Download'],
    ['url' => to('info'), 'route' => 'info', 'label' => 'Informações'],
    ['url' => to('rankings'), 'route' => 'rankings', 'label' => 'Rankings'],
    ['url' => to('info') . '#vip', 'route' => null, 'label' => 'Vip'],
    config('app.plugins.shopping') ? ['url' => to('shoppings'), 'route' => 'shoppings', 'label' => 'Shopping'] : null,
    config('app.plugins.roulette.active') ? ['url' => to('plugins.roulette'), 'route' => 'plugins.roulette', 'label' => 'Roleta', 'badge' => 'Novo'] : null,
    config('app.plugins.auction.active') ? ['url' => to('plugins.auction'), 'route' => 'plugins.auction', 'label' => 'Leilões'] : null,
    config('app.plugins.packages') ? ['url' => to('plugins.packages'), 'route' => 'plugins.packages', 'label' => 'Pacotes'] : null,
    ['url' => to('donation'), 'route' => 'donation', 'label' => 'Comprar'],
    ['url' => (string) (config('app.forum_url') ?: '#'), 'route' => null, 'label' => 'Fórum', 'external' => (bool) config('app.forum_url')],
]));

$weosNavLink  = 'relative flex items-center gap-1.5 whitespace-nowrap text-sm font-medium transition-colors hover:text-brand-400 max-xl:h-11 max-xl:w-full max-xl:px-3 xl:h-full';
$weosCtaClass = 'inline-flex h-10 items-center gap-2 whitespace-nowrap rounded bg-zinc-200 px-3 text-sm font-semibold text-zinc-950 transition-colors hover:bg-white sm:px-4';
?>
<nav x-data="{ open: false }" class="fixed inset-x-0 top-0 z-40 flex h-[72px] items-stretch justify-between border-b border-zinc-900 bg-surface lg:inset-x-2 lg:top-2 lg:mx-auto lg:max-w-7xl lg:rounded-lg lg:border lg:shadow-nav">
    <a href="<?= e(to('home')) ?>" class="flex shrink-0 items-center bg-black/20 px-4 lg:rounded-l-lg" title="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>">
        <img src="<?= e(src('images/logo.png')) ?>" alt="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" class="h-12 w-auto object-contain" />
    </a>

    <ul class="flex-1 max-xl:absolute max-xl:inset-x-0 max-xl:top-full max-xl:hidden max-xl:max-h-[calc(100vh-72px)] max-xl:flex-col max-xl:overflow-y-auto max-xl:border-b max-xl:border-zinc-900 max-xl:bg-surface max-xl:p-2 xl:flex xl:items-stretch xl:justify-center xl:gap-5 xl:px-4" :class="open ? 'max-xl:!flex' : ''">
        <?php foreach ($weosNav as $item): ?>
            <?php $active = $item['route'] && to($item['route'])->is_route(); ?>
            <li>
                <a href="<?= e($item['url']) ?>" class="<?= e($weosNavLink) ?> <?= $active ? 'text-brand-400' : 'text-zinc-200' ?>"<?= !empty($item['external']) ? ' target="_blank" rel="noopener"' : '' ?>>
                    <span><?= e($item['label']) ?></span>
                    <?php if (!empty($item['badge'])): ?>
                        <span class="rounded-sm bg-bronze-500 px-1.5 py-0.5 text-[10px] font-bold leading-none text-bronze-50 xl:-translate-y-2"><?= e($item['badge']) ?></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="flex shrink-0 items-center gap-2 px-3 lg:px-4">
        <?php if (logged()): ?>
            <a href="<?= e(to('user.panel')) ?>" class="<?= e($weosCtaClass) ?>"><i data-lucide="user" class="h-4 w-4"></i><span>Minha Conta</span></a>
        <?php else: ?>
            <a href="<?= e(to('register')) ?>" class="<?= e($weosCtaClass) ?>"><i data-lucide="user-plus" class="h-4 w-4"></i><span>Criar Conta</span></a>
        <?php endif; ?>
        <button type="button" class="flex h-10 w-10 items-center justify-center text-zinc-100 xl:hidden" @click="open = !open" aria-label="Menu">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>
    </div>
</nav>
