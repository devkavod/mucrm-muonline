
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

$donationActive = to('donation')->is_route();
?>

<header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-[#111215] font-sans select-none">

    <div class="mx-auto flex h-[72px] w-full max-w-7xl items-center justify-between gap-5 px-4 sm:px-6">

        <a href="<?= e(to('home')) ?>"
            class="group flex shrink-0 items-center gap-3">

            <div class="h-9 w-0.5 bg-[#C49B6B]"></div>

            <div class="flex flex-col">

                <span class="text-lg font-extrabold uppercase leading-none tracking-tight text-[#F2EFEB] transition-colors group-hover:text-[#E8C294]">
                    <?= config('app.server.name') ?>
                </span>

                <span class="mt-1 text-xs font-semibold uppercase tracking-widest text-[#B89B7A]">
                    MU ONLINE
                </span>

            </div>

        </a>

        <nav class="hidden h-full min-w-0 items-center gap-0 lg:flex xl:gap-1"
            aria-label="Navegação principal">

            <?php foreach ($mainMenu as $item): ?>

                <?php $active = to($item['route'])->is_route(); ?>

                <a href="<?= e(to($item['route'])) ?>"
                    <?= $active ? 'aria-current="page"' : '' ?>
                    class="relative flex h-full shrink-0 items-center border-b-2 px-2.5 text-xs font-semibold uppercase tracking-wide transition-colors duration-200 xl:px-3.5
                    <?= $active
                        ? 'border-[#C49B6B] bg-white/[0.03] text-[#E9C59A]'
                        : 'border-transparent text-[#AAA6A5] hover:bg-white/[0.03] hover:text-[#F3EFEB]' ?>">

                    <?= e($item['label']) ?>

                </a>

            <?php endforeach; ?>

            <?php if (!empty($extraMenu)): ?>

                <details class="group relative h-full shrink-0">

                    <summary class="flex h-full cursor-pointer list-none items-center border-b-2 px-2.5 text-xs font-semibold uppercase tracking-wide transition-colors duration-200 xl:px-3.5 [&::-webkit-details-marker]:hidden
                        <?= $extraActive
                            ? 'border-[#C49B6B] text-[#E9C59A]'
                            : 'border-transparent text-[#AAA6A5] hover:bg-white/[0.03] hover:text-white' ?>
                        group-open:border-[#C49B6B] group-open:text-[#E9C59A]">

                        Explorar

                    </summary>

                    <div class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-lg border border-[#343438] bg-[#1A1B1F] p-2 shadow-2xl shadow-black/60">

                        <div class="border-b border-white/10 px-3 py-3">

                            <p class="text-xs font-bold uppercase tracking-wider text-[#C6A27B]">
                                Explorar <?= config('app.server.name') ?>
                            </p>

                            <p class="mt-1 text-xs text-[#858185]">
                                Serviços e funcionalidades
                            </p>

                        </div>

                        <div class="mt-2 space-y-1">

                            <?php foreach ($extraMenu as $item): ?>

                                <?php $active = to($item['route'])->is_route(); ?>

                                <a href="<?= e(to($item['route'])) ?>"
                                    <?= $active ? 'aria-current="page"' : '' ?>
                                    class="flex min-h-10 items-center rounded-md px-3 py-2.5 text-xs font-semibold transition-colors
                                    <?= $active
                                        ? 'bg-[#30281F] text-[#E8C294]'
                                        : 'text-[#BBB7B6] hover:bg-white/[0.05] hover:text-white' ?>">

                                    <?= e($item['label']) ?>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </details>

            <?php endif; ?>

        </nav>

        <div class="hidden shrink-0 items-center lg:flex">

            <a href="<?= e(to('donation')) ?>"
                <?= $donationActive ? 'aria-current="page"' : '' ?>
                class="inline-flex h-10 items-center justify-center rounded-md border px-4 text-xs font-bold uppercase tracking-wide transition-colors duration-200
                <?= $donationActive
                    ? 'border-[#E0B986] bg-[#D2AC7A] text-[#171411]'
                    : 'border-[#C49B6B] bg-[#B78C59] text-[#171411] hover:border-[#E0B986] hover:bg-[#D2AC7A]' ?>">

                Doações VIP

            </a>

        </div>

        <details class="group relative ml-auto lg:hidden">

            <summary
                class="flex h-10 min-w-20 cursor-pointer list-none items-center justify-center rounded-md border border-white/15 bg-[#202125] px-4 text-xs font-bold uppercase tracking-wider text-[#E8D3B9] transition-colors hover:border-[#B58D60] [&::-webkit-details-marker]:hidden"
                aria-label="Alternar menu">

                <span class="group-open:hidden">
                    Menu
                </span>

                <span class="hidden group-open:inline">
                    Fechar
                </span>

            </summary>

            <nav class="absolute right-0 top-full z-50 mt-3 max-h-[calc(100dvh-100px)] w-[min(350px,calc(100vw-32px))] overflow-y-auto rounded-lg border border-[#343438] bg-[#191A1E] p-3 shadow-2xl shadow-black/70"
                aria-label="Navegação mobile">

                <div class="px-3 pb-3 pt-2">

                    <p class="text-xs font-bold uppercase tracking-wider text-[#C6A27B]">
                        Navegação
                    </p>

                    <p class="mt-1 text-xs text-[#898589]">
                        <?= config('app.server.name') ?> Mu Online
                    </p>

                </div>

                <div class="space-y-1 border-t border-white/10 pt-3">

                    <?php foreach ($mainMenu as $item): ?>

                        <?php $active = to($item['route'])->is_route(); ?>

                        <a href="<?= e(to($item['route'])) ?>"
                            <?= $active ? 'aria-current="page"' : '' ?>
                            class="flex min-h-11 items-center rounded-md border-l-2 px-3 py-3 text-xs font-semibold uppercase tracking-wide transition-colors
                            <?= $active
                                ? 'border-[#C49B6B] bg-[#30281F] text-[#E9C59A]'
                                : 'border-transparent text-[#B8B4B3] hover:border-[#7F6648] hover:bg-white/[0.05] hover:text-white' ?>">

                            <?= e($item['label']) ?>

                        </a>

                    <?php endforeach; ?>

                </div>

                <?php if (!empty($extraMenu)): ?>

                    <div class="my-4 border-t border-white/10"></div>

                    <div class="px-3 pb-3">

                        <p class="text-xs font-bold uppercase tracking-wider text-[#C6A27B]">
                            Explorar
                        </p>

                    </div>

                    <div class="space-y-1">

                        <?php foreach ($extraMenu as $item): ?>

                            <?php $active = to($item['route'])->is_route(); ?>

                            <a href="<?= e(to($item['route'])) ?>"
                                <?= $active ? 'aria-current="page"' : '' ?>
                                class="flex min-h-11 items-center rounded-md border-l-2 px-3 py-3 text-xs font-semibold uppercase tracking-wide transition-colors
                                <?= $active
                                    ? 'border-[#C49B6B] bg-[#30281F] text-[#E9C59A]'
                                    : 'border-transparent text-[#B8B4B3] hover:border-[#7F6648] hover:bg-white/[0.05] hover:text-white' ?>">

                                <?= e($item['label']) ?>

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <div class="mt-4 border-t border-white/10 pt-4">

                    <a href="<?= e(to('donation')) ?>"
                        <?= $donationActive ? 'aria-current="page"' : '' ?>
                        class="flex min-h-11 items-center justify-center rounded-md border border-[#C49B6B] bg-[#B78C59] px-4 py-3 text-xs font-bold uppercase tracking-wide text-[#171411] transition-colors hover:bg-[#D2AC7A]">

                        Doações VIP

                    </a>

                </div>

            </nav>

        </details>

    </div>

</header>
