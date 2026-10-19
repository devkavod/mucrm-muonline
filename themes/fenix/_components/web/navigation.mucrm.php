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
?>

<header class="fixed inset-x-0 top-0 z-50 border-b border-[#403024] bg-[#100D0B] font-sans select-none">

    <div class="mx-auto flex h-[76px] max-w-6xl items-center justify-between gap-6 px-5 lg:px-8">

        <a href="<?= e(to('home')) ?>"
            class="group flex shrink-0 items-center gap-3">
            <div class="flex flex-col">
                <span class="font-serif text-lg font-bold uppercase leading-none tracking-widest text-[#E9D6B8]">
                    Valhalla
                </span>

                <span class="mt-1.5 text-xs font-semibold uppercase tracking-widest text-[#A77C51]">
                    Mu Online
                </span>
            </div>
        </a>

        <nav class="hidden h-full items-center gap-1 lg:flex" aria-label="Navegação principal">

            <?php foreach ($mainMenu as $item): ?>
                <?php $active = to($item['route'])->is_route(); ?>

                <a href="<?= e(to($item['route'])) ?>"
                    <?= $active ? 'aria-current="page"' : '' ?>
                    class="relative flex h-full items-center border-b-2 px-3 text-xs font-semibold uppercase tracking-[0.08em] transition-colors duration-200
                    <?= $active
                        ? 'border-[#C28A4A] text-[#E9BB7D]'
                        : 'border-transparent text-[#A99B8B] hover:text-[#F0D8B5]' ?>">

                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>

            <?php if (!empty($extraMenu)): ?>
                <details class="group relative flex h-full items-center">

                    <summary class="flex h-full cursor-pointer list-none items-center gap-2 border-b-2 px-3 text-xs font-semibold uppercase tracking-[0.08em] transition-colors [&::-webkit-details-marker]:hidden
                    <?= $extraActive
                        ? 'border-[#C28A4A] text-[#E9BB7D]'
                        : 'border-transparent text-[#A99B8B] hover:text-[#F0D8B5] group-open:text-[#E9BB7D]' ?>">

                        <span>Explorar</span>

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="13" height="13" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="transition-transform duration-200 group-open:rotate-180">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>

                    <div class="absolute right-0 top-full z-50 w-64 border border-[#493428] bg-[#17110E] p-2 shadow-2xl shadow-black/50">

                        <div class="border-b border-[#3E2D22] px-3 py-3">
                            <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#C28A4A]">
                                Serviços do servidor
                            </span>
                        </div>

                        <div class="mt-2 space-y-1">
                            <?php foreach ($extraMenu as $item): ?>
                                <?php $active = to($item['route'])->is_route(); ?>

                                <a href="<?= e(to($item['route'])) ?>"
                                    <?= $active ? 'aria-current="page"' : '' ?>
                                    class="flex items-center justify-between px-3 py-3 text-xs font-semibold uppercase tracking-[0.05em] transition-colors
                                    <?= $active
                                        ? 'bg-[#2D2017] text-[#E9BB7D]'
                                        : 'text-[#AD9D8D] hover:bg-[#241A14] hover:text-[#E9BB7D]' ?>">

                                    <span><?= e($item['label']) ?></span>

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        width="13" height="13" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="opacity-50">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </details>
            <?php endif; ?>

        </nav>

        <div class="hidden shrink-0 items-center gap-4 lg:flex">

            <a href="<?= e(to('donation')) ?>"
                class="inline-flex h-10 items-center justify-center gap-2 border border-[#B98549] bg-[#A56C32] px-5 text-xs font-bold uppercase tracking-[0.1em] text-[#FFF4E5] transition-colors duration-200 hover:border-[#D6A05F] hover:bg-[#B78043]">

                Doações VIP
            </a>
        </div>

        <details class="group relative lg:hidden">

            <summary class="flex size-10 cursor-pointer list-none items-center justify-center border border-[#60432E] bg-[#211710] text-[#E1BA85] transition-colors hover:bg-[#302116] [&::-webkit-details-marker]:hidden"
                aria-label="Abrir menu">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="21" height="21" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round"
                    class="group-open:hidden">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="21" height="21" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round"
                    class="hidden group-open:block">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </summary>

            <nav class="absolute right-0 top-[calc(100%+18px)] z-50 max-h-[calc(100dvh-90px)] w-[min(340px,calc(100vw-40px))] overflow-y-auto border border-[#493428] bg-[#17110E] p-3 shadow-2xl shadow-black/60"
                aria-label="Navegação mobile">

                <div class="mb-2 px-3 py-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#B98549]">
                    Navegação
                </div>

                <?php foreach ($mainMenu as $item): ?>
                    <?php $active = to($item['route'])->is_route(); ?>

                    <a href="<?= e(to($item['route'])) ?>"
                        <?= $active ? 'aria-current="page"' : '' ?>
                        class="mb-1 flex items-center border-l-2 px-3 py-3 text-xs font-semibold uppercase tracking-wider transition-colors
                        <?= $active
                            ? 'border-[#C28A4A] bg-[#2C2017] text-[#E9BB7D]'
                            : 'border-transparent text-[#B5A494] hover:bg-[#241A14] hover:text-[#F0D8B5]' ?>">

                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>

                <?php if (!empty($extraMenu)): ?>

                    <div class="my-3 border-t border-[#3E2D22]"></div>

                    <div class="mb-2 px-3 py-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#B98549]">
                        Outros serviços
                    </div>

                    <?php foreach ($extraMenu as $item): ?>
                        <?php $active = to($item['route'])->is_route(); ?>

                        <a href="<?= e(to($item['route'])) ?>"
                            <?= $active ? 'aria-current="page"' : '' ?>
                            class="mb-1 flex items-center border-l-2 px-3 py-3 text-xs font-semibold uppercase tracking-wider transition-colors
                            <?= $active
                                ? 'border-[#C28A4A] bg-[#2C2017] text-[#E9BB7D]'
                                : 'border-transparent text-[#B5A494] hover:bg-[#241A14] hover:text-[#F0D8B5]' ?>">

                            <?= e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>

                <?php endif; ?>

                <div class="mt-3 border-t border-[#3E2D22] pt-3">

                    <a href="<?= e(to('donation')) ?>"
                        class="flex h-11 items-center justify-center bg-[#A56C32] text-xs font-bold uppercase tracking-widest text-[#FFF4E5] transition-colors hover:bg-[#B78043]">
                        Doações VIP
                    </a>

                </div>
            </nav>
        </details>

    </div>

    <div class="h-px w-full bg-gradient-to-r from-transparent via-[#8C5A30]/70 to-transparent"></div>

</header>