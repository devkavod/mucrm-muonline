
<?php
$market_data = plug('market::home@items');
$items = $market_data['items'] ?? null;
$coin_key = config('app.plugins.market_items.coin');
$coin_name = config('user.coins')[$coin_key]['name'] ?? 'Moedas';
?>

<?php if ($items && $items->is_not_empty()): ?>

    <section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] select-none sm:p-4">

        <?= view('Market.item.tooltip-loader') ?>

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

            <div class="min-w-0 flex-1">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Mercado de Itens
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#858585]">
                    Equipamentos disponíveis no mercado.
                </p>

            </div>

            <a href="<?= e(to('plugins.market.item')) ?>"
                class="inline-flex min-h-9 shrink-0 items-center justify-center bg-[#092F4A] px-3 py-2 text-xs font-bold uppercase text-[#BAD8ED] transition-colors hover:bg-[#044573] hover:text-white">

                Ver todos

            </a>

        </div>

        <div class="mt-4 grid min-w-0 grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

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
                    $is_fenrir => 'border-orange-500/40 hover:border-orange-400',
                    $is_ancient => 'border-yellow-500/40 hover:border-yellow-400',
                    $is_excellent => 'border-stone-500/40 hover:border-stone-400',
                    default => 'border-[#403F3F] hover:border-[#0D74BC]',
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
                        : ($is_excellent ? 'text-stone-400' : 'text-white'));

                $modal_border = match (true) {
                    $is_fenrir => 'border-orange-500/50',
                    $is_ancient => 'border-yellow-500/50',
                    $is_excellent => 'border-stone-500/50',
                    default => 'border-[#0D74BC]',
                };
                ?>

                <article x-data="marketItemTooltip()"
                    class="group flex min-w-0 flex-col border bg-[#1A1919] transition-colors duration-200 hover:bg-[#222121] <?= $border_color ?>">

                    <div class="flex min-w-0 flex-1 flex-col items-center p-3 text-center">

                        <div class="relative mb-3 flex size-24 shrink-0 items-center justify-center border border-[#353535] bg-[#101010] p-2">

                            <div class="relative flex size-full cursor-help items-center justify-center"
                                @mouseenter="showItemTooltip()"
                                @mouseleave="showTooltip = false"
                                @mousemove="updatePos($event)">

                                <img
                                    src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($display_name) ?>"
                                    loading="lazy"
                                    class="size-full object-contain transition-transform duration-200 group-hover:scale-110" />

                                <?php if ($is_stackable && $item_quantity > 1): ?>

                                    <span class="absolute -right-3 -top-3 border border-[#244B65] bg-[#044573] px-1.5 py-0.5 text-xs font-bold text-white">
                                        x<?= e($item_quantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                        <h3 class="line-clamp-2 min-h-10 w-full text-xs font-semibold leading-5 <?= $name_class ?>"
                            title="<?= e($display_name) ?>">
                            <?= e($display_name) ?>
                        </h3>

                        <span class="mt-2 inline-block max-w-full truncate border border-[#353535] bg-[#252424] px-2 py-1 text-xs font-medium text-[#9D9D9D]">
                            <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                        </span>

                        <?php if (!$is_stackable && !empty($item->tooltip_html)): ?>

                            <details class="mt-3 w-full border border-[#353535] bg-[#101010] text-left lg:hidden">

                                <summary class="cursor-pointer px-2 py-2 text-center text-xs font-semibold text-[#BAD8ED]">
                                    Detalhes do item
                                </summary>

                                <div class="border-t border-[#353535] px-2 py-3 text-center text-xs leading-5 text-[#D5D5D5]">
                                    <?= $item->tooltip_html ?>
                                </div>

                            </details>

                        <?php endif; ?>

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
                            class="pointer-events-none fixed z-50 w-max min-w-56 max-w-xs border bg-[#101010] p-4 shadow-2xl shadow-black/80 <?= $modal_border ?>">

                            <div class="mb-3 flex flex-col items-center border-b border-[#353535] pb-3 text-center">

                                <div class="mb-3 flex size-24 items-center justify-center border border-[#353535] bg-[#1A1919] p-2">

                                    <img
                                        src="<?= e(item_image($item->proto->image)) ?>"
                                        alt="<?= e($display_name) ?>"
                                        class="size-full object-contain" />

                                </div>

                                <h3 class="text-xs font-bold leading-5 <?= $name_class ?>">
                                    <?= e($display_name) ?>
                                </h3>

                                <p class="mt-2 text-xs font-medium text-[#A3A3A3]">

                                    <?php if ($is_stackable): ?>

                                        Quantidade: <?= e($item_quantity) ?>

                                    <?php else: ?>

                                        Level: +<?= e($details['level'] ?? 0) ?>

                                    <?php endif; ?>

                                </p>

                            </div>

                            <?php if (!$is_stackable && !empty($item->tooltip_html)): ?>

                                <div class="space-y-1 text-center text-xs font-medium leading-5 text-[#D5D5D5]">
                                    <?= $item->tooltip_html ?>
                                </div>

                            <?php endif; ?>

                        </div>

                    </template>

                    <div class="mt-auto border-t border-[#353535] bg-[#171717] p-2.5">

                        <form
                            action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>"
                            method="POST"
                            class="space-y-2">

                            <?= csrf() ?>

                            <div class="flex min-w-0 items-center justify-center gap-1.5 border border-[#353535] bg-[#101010] px-2 py-2.5">

                                <span class="min-w-0 truncate text-sm font-bold tabular-nums text-white"
                                    title="<?= e(number_format((float) $item->price, 0, ',', '.')) ?>">
                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                </span>

                                <span class="shrink-0 text-xs font-semibold uppercase text-[#BAD8ED]">
                                    <?= e($coin_name) ?>
                                </span>

                            </div>

                            <button type="submit"
                                class="flex min-h-9 w-full cursor-pointer items-center justify-center bg-[#044573] px-3 py-2 text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4] disabled:cursor-not-allowed disabled:opacity-50">

                                Comprar

                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

<?php endif; ?>
