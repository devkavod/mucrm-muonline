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
?>

<div class="fixed inset-x-0 top-0 z-50 border-b border-[#252525] bg-[#030202] shadow-[0_0_8px_0_#5B86A1]">

    <div class="mx-auto flex h-[65px] w-full max-w-[1100px] items-center justify-between gap-4 px-4 lg:px-0">

        <a href="<?= e(to('home')) ?>"
            class="min-w-0 truncate text-sm font-bold uppercase tracking-wide text-white lg:hidden">
            <?= e(config('app.server.name')) ?>
        </a>

        <nav class="hidden h-full min-w-0 items-center gap-6 lg:flex" aria-label="Navegação principal">

            <?php foreach ($mainMenu as $item): ?>

                <?php $active = to($item['route'])->is_route(); ?>

                <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?>
                    class="group relative flex h-full shrink-0 items-center text-sm font-semibold uppercase tracking-wide transition-colors duration-200 <?= $active ? 'text-white' : 'text-[#A3A3A3] hover:text-white' ?>">

                    <?= e($item['label']) ?>

                    <span
                        class="absolute inset-x-0 bottom-0 h-[2px] origin-left bg-[#0D74BC] transition-transform duration-200 <?= $active ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' ?>"></span>

                </a>

            <?php endforeach; ?>

            <?php if (!empty($extraMenu)): ?>

                <details class="group relative h-full">

                    <summary
                        class="relative flex h-full cursor-pointer list-none items-center text-sm font-semibold uppercase tracking-wide transition-colors duration-200 [&::-webkit-details-marker]:hidden <?= $extraActive ? 'text-white' : 'text-[#A3A3A3] hover:text-white group-open:text-white' ?>">

                        Explorar

                        <span
                            class="absolute inset-x-0 bottom-0 h-[2px] bg-[#0D74BC] transition-transform duration-200 <?= $extraActive ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100 group-open:scale-x-100' ?>"></span>

                    </summary>

                    <div
                        class="absolute left-0 top-full z-50 w-64 border border-[#3C3C39] bg-[#171717] p-2 shadow-xl shadow-black/60">

                        <div class="border-b border-[#303030] px-3 py-3">

                            <p class="truncate text-xs font-bold uppercase text-[#0D96F1]">
                                <?= e(config('app.server.name')) ?>
                            </p>

                            <p class="mt-1 text-xs text-[#898989]">
                                Serviços e funcionalidades
                            </p>

                        </div>

                        <div class="mt-2 space-y-1">

                            <?php foreach ($extraMenu as $item): ?>

                                <?php $active = to($item['route'])->is_route(); ?>

                                <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?>
                                    class="flex min-h-10 items-center border-l-2 px-3 py-2.5 text-xs font-semibold uppercase transition-colors <?= $active
                                        ? 'border-[#0D74BC] bg-[#252525] text-white'
                                        : 'border-transparent text-[#B5B5B5] hover:border-[#0D74BC] hover:bg-[#252525] hover:text-white' ?>">

                                    <?= e($item['label']) ?>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </details>

            <?php endif; ?>

        </nav>

        <a href="/loja"
            class="hidden min-h-10 shrink-0 items-center justify-center px-4 text-xs font-bold uppercase tracking-wide text-white transition-colors duration-200 lg:inline-flex <?= $donationActive ? 'bg-[#0D74BC]' : 'bg-[#4E5C6E] hover:bg-[#5B779C]' ?>">

            Loja

        </a>

        <details class="group relative ml-auto lg:hidden">

            <summary
                class="flex min-h-10 cursor-pointer list-none items-center justify-center border border-[#3C3C39] bg-[#171717] px-5 text-xs font-bold uppercase tracking-wide text-white transition-colors hover:border-[#0D74BC] hover:bg-[#252525] [&::-webkit-details-marker]:hidden"
                aria-label="Alternar menu">

                <span class="group-open:hidden">
                    Menu
                </span>

                <span class="hidden group-open:inline">
                    Fechar
                </span>

            </summary>

            <nav class="absolute right-0 top-full z-50 mt-3 max-h-[calc(100dvh-90px)] w-[min(350px,calc(100vw-32px))] overflow-y-auto border border-[#3C3C39] bg-[#111111] p-3 shadow-2xl shadow-black/70"
                aria-label="Navegação mobile">

                <div class="border-b border-[#303030] px-3 pb-4 pt-2">

                    <h2 class="text-sm font-bold uppercase text-white">
                        Navegação
                    </h2>

                    <p class="mt-1 truncate text-xs text-[#898989]">
                        <?= e(config('app.server.name')) ?>
                    </p>

                </div>

                <div class="space-y-1 pt-3">

                    <?php foreach ($mainMenu as $item): ?>

                        <?php $active = to($item['route'])->is_route(); ?>

                        <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?>
                            class="flex min-h-11 items-center border-l-2 px-3 py-3 text-xs font-semibold uppercase tracking-wide transition-colors <?= $active
                                ? 'border-[#0D74BC] bg-[#252525] text-white'
                                : 'border-transparent bg-[#1B1B1B] text-[#B5B5B5] hover:border-[#0D74BC] hover:bg-[#252525] hover:text-white' ?>">

                            <?= e($item['label']) ?>

                        </a>

                    <?php endforeach; ?>

                </div>

                <?php if (!empty($extraMenu)): ?>

                    <div class="mt-4 border-t border-[#303030] px-3 pb-3 pt-4">

                        <h3 class="text-xs font-bold uppercase text-[#9D9D9D]">
                            Explorar
                        </h3>

                    </div>

                    <div class="space-y-1">

                        <?php foreach ($extraMenu as $item): ?>

                            <?php $active = to($item['route'])->is_route(); ?>

                            <a href="<?= e(to($item['route'])) ?>" <?= $active ? 'aria-current="page"' : '' ?>
                                class="flex min-h-11 items-center border-l-2 px-3 py-3 text-xs font-semibold uppercase tracking-wide transition-colors <?= $active
                                    ? 'border-[#0D74BC] bg-[#252525] text-white'
                                    : 'border-transparent bg-[#1B1B1B] text-[#B5B5B5] hover:border-[#0D74BC] hover:bg-[#252525] hover:text-white' ?>">

                                <?= e($item['label']) ?>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <div class="mt-4 border-t border-[#303030] pt-4">

                    <a href="/store"
                        class="flex min-h-11 w-full items-center justify-center px-4 py-3 text-xs font-bold uppercase tracking-wide text-white transition-colors <?= $donationActive ? 'bg-[#0D74BC]' : 'bg-[#4E5C6E] hover:bg-[#5B779C]' ?>">

                        Loja

                    </a>

                </div>

            </nav>

        </details>

    </div>

</div>