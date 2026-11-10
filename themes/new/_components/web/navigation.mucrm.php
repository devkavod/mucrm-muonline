<?php
$weosNav = [
    ['route' => 'home', 'label' => 'Home'],
    [
        'label'    => 'Começar',
        'desc'     => 'Comece a jogar em poucos cliques',
        'children' => array_values(array_filter([
            !logged() ? ['route' => 'register', 'label' => 'Criar Conta', 'icon' => 'user-plus'] : null,
            ['route' => 'download', 'label' => 'Downloads', 'icon' => 'download'],
            ['route' => 'info', 'label' => 'Informações', 'icon' => 'info'],
        ])),
    ],
    [
        'label'    => 'Estatísticas',
        'desc'     => 'Estatísticas detalhadas do servidor',
        'children' => [
            ['route' => 'rankings', 'label' => 'Rankings', 'icon' => 'trophy'],
            ['route' => 'events', 'label' => 'Calendário de Eventos', 'icon' => 'calendar-clock'],
            ['route' => 'players.online', 'label' => 'Jogadores Online', 'icon' => 'users'],
        ],
    ],
    [
        'label'    => 'Loja',
        'children' => array_values(array_filter([
            config('app.plugins.shopping') ? ['route' => 'shoppings', 'label' => 'Shoppings'] : null,
            config('app.plugins.packages') ? ['route' => 'plugins.packages', 'label' => 'Pacotes'] : null,
            config('app.plugins.shop_guardian') ? ['route' => 'guardian.packages.index', 'label' => 'Pacotes Promocionais'] : null,
            config('app.plugins.roulette.active') ? ['route' => 'plugins.roulette', 'label' => 'Roleta'] : null,
        ])),
    ],
    [
        'label'    => 'Mercado',
        'children' => array_values(array_filter([
            config('app.plugins.market_items.active') ? ['route' => 'plugins.market.item', 'label' => 'Mercado de Itens'] : null,
            config('app.plugins.market_character.active') ? ['route' => 'plugins.market.character', 'label' => 'Mercado de Personagens'] : null,
        ])),
    ],
    ['route' => 'donation', 'label' => 'Doação', 'desc' => 'Ajude no desenvolvimento do servidor'],
];

$weosNavLink  = 'flex items-center gap-1.5 whitespace-nowrap text-sm font-medium transition-colors hover:text-brand-400 max-lg:h-11 max-lg:w-full max-lg:px-3 lg:h-full';
$weosCtaClass = 'inline-flex h-10 items-center gap-2 whitespace-nowrap rounded bg-zinc-200 px-3 text-sm font-semibold text-zinc-950 transition-colors hover:bg-white sm:px-4';
?>
<nav x-data="{ open: false }" class="fixed inset-x-0 top-0 z-40 flex h-[72px] items-stretch justify-between border-b border-zinc-900 bg-surface lg:inset-x-2 lg:top-2 lg:mx-auto lg:max-w-7xl lg:rounded-lg lg:border lg:shadow-nav">
    <a href="<?= e(to('home')) ?>" class="flex shrink-0 items-center bg-black/20 px-4 lg:rounded-l-lg" title="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>">
        <img src="<?= e(src('images/logo.png')) ?>" alt="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" class="h-12 w-auto object-contain" />
    </a>

    <ul class="flex-1 max-lg:absolute max-lg:inset-x-0 max-lg:top-full max-lg:hidden max-lg:max-h-[calc(100vh-72px)] max-lg:flex-col max-lg:overflow-y-auto max-lg:border-b max-lg:border-zinc-900 max-lg:bg-surface max-lg:p-2 lg:flex lg:items-stretch lg:justify-center lg:gap-7 lg:px-6" :class="open ? 'max-lg:!flex' : ''">
        <?php foreach ($weosNav as $item): ?>
            <?php if (isset($item['children'])): ?>
                <?php if (empty($item['children'])) continue; ?>
                <?php
                $childActive = false;
                foreach ($item['children'] as $child) {
                    if (to($child['route'])->is_route()) {
                        $childActive = true;
                    }
                }
                ?>
                <?php if (count($item['children']) === 1): ?>
                    <?php $child = $item['children'][0]; ?>
                    <li>
                        <a href="<?= e(to($child['route'])) ?>" class="<?= e($weosNavLink) ?> <?= $childActive ? 'text-brand-400' : 'text-zinc-200' ?>"><?= e($item['label']) ?></a>
                    </li>
                <?php else: ?>
                    <li x-data="{ sub: false }" class="group relative">
                        <button type="button" @click="sub = !sub" class="<?= e($weosNavLink) ?> <?= $childActive ? 'text-brand-400' : 'text-zinc-200' ?>">
                            <span><?= e($item['label']) ?></span>
                            <i data-lucide="chevron-down" class="h-3 w-3 opacity-60"></i>
                        </button>
                        <div class="max-lg:hidden max-lg:pb-1.5 max-lg:pl-4 lg:invisible lg:absolute lg:left-1/2 lg:top-full lg:z-50 lg:min-w-[230px] lg:-translate-x-1/2 lg:translate-y-2 lg:rounded-lg lg:border lg:border-zinc-800 lg:bg-zinc-950 lg:p-1.5 lg:opacity-0 lg:shadow-nav lg:transition lg:group-focus-within:visible lg:group-focus-within:translate-y-0 lg:group-focus-within:opacity-100 lg:group-hover:visible lg:group-hover:translate-y-0 lg:group-hover:opacity-100" :class="sub ? 'max-lg:!block' : ''">
                            <?php if (!empty($item['desc'])): ?>
                                <p class="px-3 pb-1.5 pt-1 text-[11px] text-zinc-500 max-lg:hidden"><?= e($item['desc']) ?></p>
                            <?php endif; ?>
                            <?php foreach ($item['children'] as $child): ?>
                                <a href="<?= e(to($child['route'])) ?>" class="flex items-center gap-2.5 whitespace-nowrap rounded px-3 py-2 text-sm font-medium transition-colors hover:bg-zinc-800 hover:text-brand-400 <?= to($child['route'])->is_route() ? 'bg-zinc-800 text-brand-400' : 'text-zinc-300' ?>">
                                    <?php if (!empty($child['icon'])): ?><i data-lucide="<?= e($child['icon']) ?>" class="h-4 w-4 shrink-0 text-bronze-300"></i><?php endif; ?>
                                    <span><?= e($child['label']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </li>
                <?php endif; ?>
            <?php else: ?>
                <li>
                    <a href="<?= e(to($item['route'])) ?>"<?= !empty($item['desc']) ? ' title="' . e($item['desc']) . '"' : '' ?> class="<?= e($weosNavLink) ?> <?= to($item['route'])->is_route() ? 'text-brand-400' : 'text-zinc-200' ?>"><?= e($item['label']) ?></a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>

    <div class="flex shrink-0 items-center gap-2 px-3 lg:px-4">
        <?php if (logged()): ?>
            <a href="<?= e(to('user.panel')) ?>" class="<?= e($weosCtaClass) ?>"><i data-lucide="user" class="h-4 w-4"></i><span>Minha Conta</span></a>
        <?php else: ?>
            <a href="<?= e(to('register')) ?>" class="<?= e($weosCtaClass) ?>"><i data-lucide="user-plus" class="h-4 w-4"></i><span>Criar Conta</span></a>
        <?php endif; ?>
        <button type="button" class="flex h-10 w-10 items-center justify-center text-zinc-100 lg:hidden" @click="open = !open" aria-label="Menu">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>
    </div>
</nav>
