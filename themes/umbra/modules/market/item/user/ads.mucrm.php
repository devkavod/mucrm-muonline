
<?php
$coinName = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas';
?>

<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <?= view('Market.item.tooltip-loader') ?>

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <div class="min-w-0 flex-1">

            <?= view('_components.web.title', ['title' => 'Meus Anúncios']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                Gerencie os itens que você colocou à venda no mercado.
            </p>

        </div>

        <a href="<?= e(to('plugins.market.item.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#361e4c] bg-[#241432] px-4 py-2 text-xs font-semibold text-[#D5C3E6] transition-colors hover:border-[#873BEF] hover:bg-[#291639] hover:text-[#EFE7F7]">
            Voltar ao mercado
        </a>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <?php if (!empty($items) && count($items) > 0): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">

                <?php foreach ($items as $item): ?>

                    <?php
                    $details = $item->details ?? [];

                    $isExcellent = (bool) ($details['is_excellent'] ?? false);
                    $isAncient = (bool) ($details['is_ancient'] ?? false);
                    $isFenrir = (bool) ($details['is_fenrir'] ?? false);
                    $isStackable = (bool) ($details['is_stackable'] ?? false);

                    $itemQuantity = (int) ($details['quantity'] ?? 1);
                    $displayName = item_display_name($item->proto->name, $details);

                    $nameClass = $isFenrir
                        ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                            'golden' => 'text-[#F5C542]',
                            'black' => 'text-[#C8B3DC]',
                            'blue' => 'text-[#873BEF]',
                            default => 'text-[#FF6B6B]',
                        }
                        : ($isAncient
                            ? 'text-[#F5C542]'
                            : ($isExcellent ? 'text-[#873BEF]' : 'text-[#EFE7F7]'));

                    $cardBorder = match (true) {
                        $isFenrir => 'border-orange-500/40 hover:border-orange-400',
                        $isAncient => 'border-yellow-500/40 hover:border-yellow-400',
                        $isExcellent => 'border-blue-500/40 hover:border-blue-400',
                        default => 'border-[#361e4c] hover:border-[#873BEF]',
                    };

                    $itemBorder = match (true) {
                        $isFenrir => 'border-orange-500/40',
                        $isAncient => 'border-yellow-500/40',
                        $isExcellent => 'border-blue-500/40',
                        default => 'border-[#361e4c]',
                    };

                    $tooltipBorder = match (true) {
                        $isFenrir => 'border-orange-500/50',
                        $isAncient => 'border-yellow-500/50',
                        $isExcellent => 'border-blue-500/50',
                        default => 'border-[#873BEF]',
                    };
                    ?>

                    <article x-data="marketItemTooltip()"
                        class="group flex min-w-0 flex-col border bg-[#1a0e25] transition-colors duration-200 hover:bg-[#12081A] <?= $cardBorder ?>">

                        <div class="flex min-w-0 flex-1 items-start gap-3 p-3 sm:p-4">

                            <div class="relative flex size-20 shrink-0 cursor-help items-center justify-center border bg-[#20112D] p-2 sm:size-24 <?= $itemBorder ?>"
                                @mouseenter="showItemTooltip()"
                                @mouseleave="showTooltip = false"
                                @mousemove="updatePos($event)">

                                <img
                                    src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($displayName) ?>"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain" />

                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                    <span class="absolute -right-2 -top-2 flex min-h-6 min-w-6 items-center justify-center border border-[#4e2676] bg-[#6707E7] px-1.5 text-xs font-bold tabular-nums text-[#17032F]">
                                        x<?= e($itemQuantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <div class="flex min-w-0 flex-1 flex-col items-start">

                                <p class="mb-2 text-xs font-bold uppercase text-[#873BEF]">
                                    Item anunciado
                                </p>

                                <h2 class="line-clamp-2 w-full break-words text-sm font-bold leading-5 <?= $nameClass ?>"
                                    title="<?= e($displayName) ?>">
                                    <?= e($displayName) ?>
                                </h2>

                                <span class="mt-2 inline-flex max-w-full items-center border border-[#2E1940] bg-[#1a0e25] px-2 py-1 text-xs font-medium text-[#9C82B2]">

                                    <span class="truncate">
                                        <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                                    </span>

                                </span>

                                <p class="mt-3 text-xs text-[#9C82B2]">

                                    <?php if ($isStackable): ?>

                                        Quantidade:
                                        <span class="font-bold text-[#EFE7F7]">
                                            <?= e($itemQuantity) ?>
                                        </span>

                                    <?php else: ?>

                                        Level:
                                        <span class="font-bold text-[#EFE7F7]">
                                            +<?= e($details['level'] ?? 0) ?>
                                        </span>

                                    <?php endif; ?>

                                </p>

                            </div>

                        </div>

                        <?php if (!$isStackable && !empty($item->tooltip_html)): ?>

                            <details class="mx-3 mb-3 border border-[#2E1940] bg-[#20112D] lg:hidden">

                                <summary class="cursor-pointer px-3 py-2.5 text-center text-xs font-semibold text-[#873BEF]">
                                    Detalhes do item
                                </summary>

                                <div class="border-t border-[#2E1940] px-3 py-4 text-center text-xs leading-5 text-[#C8B3DC]">
                                    <?= $item->tooltip_html ?>
                                </div>

                            </details>

                        <?php endif; ?>

                        <div class="mt-auto border-t border-[#361e4c] bg-[#20112D] p-3 sm:p-4">

                            <div class="mb-4 flex min-w-0 flex-wrap items-center justify-between gap-3">

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#9C82B2]">
                                        Preço anunciado
                                    </p>

                                    <div class="mt-2 inline-flex max-w-full items-center gap-1.5 border border-[#2E1940] bg-[#241432] px-3 py-2">

                                        <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#EFE7F7]">
                                            <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                        </span>

                                        <span class="shrink-0 text-xs font-semibold uppercase text-[#873BEF]">
                                            <?= e($coinName) ?>
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <form action="<?= e(to('plugins.market.item.delete', ['id' => $item->id])) ?>"
                                method="POST">

                                <?= csrf() ?>
                                <?= method('DELETE') ?>

                                <button type="submit"
                                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center border border-[#6B3029] bg-[#291A19] px-4 py-2.5 text-xs font-bold uppercase text-[#FF6B6B] transition-colors duration-200 hover:border-[#A64235] hover:bg-[#421F1B] hover:text-[#FF6B6B]">

                                    Remover anúncio

                                </button>

                            </form>

                        </div>

                        <template x-teleport="body">

                            <div x-show="showTooltip"
                                x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                :style="`left: ${posX}px; top: ${posY}px;`"
                                x-ref="tooltip" class="um-tooltip pointer-events-none fixed z-50 w-max min-w-56 max-w-xs border bg-[#20112D] p-4 text-[#C8B3DC] shadow-2xl shadow-black/80 <?= $tooltipBorder ?>">

                                <div class="mb-3 flex flex-col items-center border-b border-[#2E1940] pb-3 text-center">

                                    <div class="mb-3 flex size-20 items-center justify-center border border-[#2E1940] bg-[#1D1029] p-2">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($displayName) ?>"
                                            class="size-full object-contain" />

                                    </div>

                                    <h3 class="text-xs font-bold leading-5 <?= $nameClass ?>">
                                        <?= e($displayName) ?>
                                    </h3>

                                    <p class="mt-2 text-xs text-[#9C82B2]">

                                        <?php if ($isStackable): ?>

                                            Quantidade: <?= e($itemQuantity) ?>

                                        <?php else: ?>

                                            Level: +<?= e($details['level'] ?? 0) ?>

                                        <?php endif; ?>

                                    </p>

                                </div>

                                <?php if (!$isStackable && !empty($item->tooltip_html)): ?>

                                    <div class="space-y-1 text-center text-xs font-medium leading-5">
                                        <?= $item->tooltip_html ?>
                                    </div>

                                <?php endif; ?>

                            </div>

                        </template>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#361e4c] bg-[#1a0e25] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#C8B3DC]">
                    Nenhum anúncio encontrado
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#9C82B2]">
                    Você não possui itens à venda no mercado neste momento.
                </p>

                <a href="<?= e(to('plugins.market.item.index')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center bg-[#6707E7] px-5 py-2.5 text-xs font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF]">

                    Acessar mercado

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>
