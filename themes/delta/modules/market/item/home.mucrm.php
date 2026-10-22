
<?php
$market_data = plug('market::home@items');
$items = $market_data['items'] ?? null;
$coin_key = config('app.plugins.market_items.coin');
$coin_name = config('user.coins')[$coin_key]['name'] ?? 'Moedas';
?>

<?php if ($items && $items->is_not_empty()): ?>

    <section class="overflow-hidden rounded-lg border border-white/10 bg-[#151619] font-sans select-none">

        <?= view('Market.item.tooltip-loader') ?>

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#1C1D21] px-4 py-3.5">

            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#F0ECE7]">
                    Mercado de Itens
                </h2>

                <p class="mt-1 text-xs text-[#88868A]">
                    Equipamentos disponíveis no mercado
                </p>
            </div>

            <a href="<?= e(to('plugins.market.item')) ?>"
                class="rounded-md border border-white/10 bg-white/[0.04] px-3 py-2 text-xs font-semibold text-[#D2B089] transition-colors hover:border-[#A68055] hover:bg-[#29241F] hover:text-white">
                Ver todos
            </a>

        </div>

        <div class="p-3 sm:p-4">

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

                <?php foreach ($items as $item): ?>

                    <?php
                    $details = $item->details ?? [];

                    $is_excellent = (bool) ($details['is_excellent'] ?? false);
                    $is_ancient = (bool) ($details['is_ancient'] ?? false);
                    $is_fenrir = (bool) ($details['is_fenrir'] ?? false);
                    $is_stackable = (bool) ($details['is_stackable'] ?? false);

                    $item_quantity = (int) ($details['quantity'] ?? 1);
                    $display_name = item_display_name($item->proto->name, $details);

                    $border_color = match (true) {
                        $is_fenrir => 'border-orange-500/40 hover:border-orange-400/70',
                        $is_ancient => 'border-yellow-500/40 hover:border-yellow-400/70',
                        $is_excellent => 'border-stone-500/40 hover:border-stone-400/70',
                        default => 'border-white/10 hover:border-[#A68055]',
                    };

                    $name_class = $is_fenrir
                        ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                            'golden' => 'text-yellow-400',
                            'black' => 'text-zinc-300',
                            'stone' => 'text-stone-400',
                            default => 'text-red-400',
                        }
                        : ($is_ancient
                            ? 'text-yellow-400'
                            : ($is_excellent ? 'text-stone-400' : 'text-[#EEEAE5]'));

                    $modal_border = match (true) {
                        $is_fenrir => 'border-orange-500/50',
                        $is_ancient => 'border-yellow-500/50',
                        $is_excellent => 'border-stone-500/50',
                        default => 'border-[#514338]',
                    };
                    ?>

                    <div x-data="marketItemTooltip()"
                        class="group flex min-w-0 flex-col overflow-hidden rounded-lg border bg-[#1C1D21] transition-colors hover:bg-[#222327] <?= $border_color ?>">

                        <div class="flex flex-1 flex-col items-center px-2.5 pb-3 pt-4">

                            <div class="relative mb-3 flex size-20 items-center justify-center rounded-lg border border-white/5 bg-[#111215] p-2 transition-colors group-hover:border-white/10">

                                <div class="relative flex size-full cursor-help items-center justify-center"
                                    @mouseenter="showItemTooltip()"
                                    @mouseleave="showTooltip = false"
                                    @mousemove="updatePos($event)">

                                    <img src="<?= e(item_image($item->proto->image)) ?>"
                                        alt="<?= e($display_name) ?>"
                                        class="size-full object-contain transition-transform duration-200 group-hover:scale-110" />

                                    <?php if ($is_stackable && $item_quantity > 1): ?>

                                        <span class="absolute -right-3 -top-3 rounded border border-[#725735] bg-[#CDA46E] px-1.5 py-0.5 text-xs font-bold text-[#151210]">
                                            x<?= e($item_quantity) ?>
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <h3 class="line-clamp-2 min-h-10 w-full text-center text-xs font-semibold leading-5 <?= $name_class ?>"
                                title="<?= e($display_name) ?>">
                                <?= e($display_name) ?>
                            </h3>

                            <span class="mt-2 max-w-full truncate rounded border border-white/10 bg-[#28292D] px-2 py-1 text-xs font-medium text-[#A8A4A5]">
                                <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                            </span>

                        </div>

                        <template x-teleport="body">

                            <div x-show="showTooltip"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                :style="`left: ${posX}px; top: ${posY}px;`"
                                class="pointer-events-none fixed z-50 w-max min-w-56 max-w-xs rounded-lg border bg-[#111215] p-4 shadow-2xl <?= $modal_border ?>">

                                <div class="mb-3 flex flex-col items-center border-b border-white/10 pb-3 text-center">

                                    <div class="mb-3 flex size-20 items-center justify-center rounded-lg border border-white/10 bg-[#1D1E22] p-2">

                                        <img src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($display_name) ?>"
                                            class="size-full object-contain" />

                                    </div>

                                    <h3 class="text-xs font-bold leading-5 <?= $name_class ?>">
                                        <?= e($display_name) ?>
                                    </h3>

                                    <p class="mt-2 text-xs font-medium text-[#AAA5A7]">

                                        <?php if ($is_stackable): ?>

                                            Quantidade: <?= e($item_quantity) ?>

                                        <?php else: ?>

                                            Level: +<?= e($details['level'] ?? 0) ?>

                                        <?php endif; ?>

                                    </p>

                                </div>

                                <?php if (!$is_stackable && !empty($item->tooltip_html)): ?>

                                    <div class="space-y-1 text-center text-xs font-medium leading-5 text-[#D6D0CA]">
                                        <?= $item->tooltip_html ?>
                                    </div>

                                <?php endif; ?>

                            </div>

                        </template>

                        <div class="border-t border-white/10 bg-[#17181B] p-2.5">

                            <form action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>"
                                method="POST">

                                <?= csrf() ?>

                                <div class="flex min-w-0 items-center justify-center gap-1.5 rounded-md border border-[#3C3329] bg-[#24211D] px-2 py-2.5">

                                    <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#F0E4D5]">
                                        <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                    </span>

                                    <span class="shrink-0 text-xs font-bold uppercase text-[#D4A675]">
                                        <?= e($coin_name) ?>
                                    </span>

                                </div>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

<?php endif; ?>
