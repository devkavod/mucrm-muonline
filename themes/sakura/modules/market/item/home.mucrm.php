
<?php
$market_data = plug('market::home@items');
$items = $market_data['items'] ?? null;
$coin_key = config('app.plugins.market_items.coin');
$coin_name = config('user.coins')[$coin_key]['name'] ?? 'Moedas';
?>

<?php if ($items && $items->is_not_empty()): ?>

    <section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] select-none sm:p-4">

        <?= view('Market.item.tooltip-loader') ?>

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

            <div class="min-w-0 flex-1">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#6E7576]">
                    Mercado de Itens
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#7D8485]">
                    Equipamentos disponíveis no mercado.
                </p>

            </div>

            <a href="<?= e(to('plugins.market.item')) ?>"
                class="inline-flex min-h-9 shrink-0 items-center justify-center bg-[#EFF4F5] px-3 py-2 text-xs font-bold uppercase text-[#34989D] transition-colors hover:bg-[#CA3558] hover:text-[#FFFFFF]">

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
                    default => 'border-[#D1D9DA] hover:border-[#34989D]',
                };

                $name_class = $is_fenrir
                    ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                        'golden' => 'text-[#CF3055]',
                        'black' => 'text-[#3D4445]',
                        'stone' => 'text-[#7D8485]',
                        default => 'text-[#D14B66]',
                    }
                    : ($is_ancient
                        ? 'text-[#CF3055]'
                        : ($is_excellent ? 'text-[#7D8485]' : 'text-[#202525]'));

                $modal_border = match (true) {
                    $is_fenrir => 'border-orange-500/50',
                    $is_ancient => 'border-yellow-500/50',
                    $is_excellent => 'border-stone-500/50',
                    default => 'border-[#34989D]',
                };
                ?>

                <article x-data="marketItemTooltip()"
                    class="group flex min-w-0 flex-col border bg-[#F7F9FA] transition-colors duration-200 hover:bg-[#E6ECED] <?= $border_color ?>">

                    <div class="flex min-w-0 flex-1 flex-col items-center p-3 text-center">

                        <div class="relative mb-3 flex size-24 shrink-0 items-center justify-center border border-[#DEE5E6] bg-[#F4F8F8] p-2">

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

                                    <span class="absolute -right-3 -top-3 border border-[#D4DCDD] bg-[#CA3558] px-1.5 py-0.5 text-xs font-bold text-[#FFFFFF]">
                                        x<?= e($item_quantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                        <h3 class="line-clamp-2 min-h-10 w-full text-xs font-semibold leading-5 <?= $name_class ?>"
                            title="<?= e($display_name) ?>">
                            <?= e($display_name) ?>
                        </h3>

                        <span class="mt-2 inline-block max-w-full truncate border border-[#DEE5E6] bg-[#FFFFFF] px-2 py-1 text-xs font-medium text-[#6E7576]">
                            <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                        </span>

                        <?php if (!$is_stackable && !empty($item->tooltip_html)): ?>

                            <details class="mt-3 w-full border border-[#DEE5E6] bg-[#F4F8F8] text-left lg:hidden">

                                <summary class="cursor-pointer px-2 py-2 text-center text-xs font-semibold text-[#34989D]">
                                    Detalhes do item
                                </summary>

                                <div class="sk-tooltip border-t border-[#DEE5E6] px-2 py-3 text-center text-xs leading-5 text-[#3D4445]">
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
                            x-ref="tooltip" class="sk-tooltip pointer-events-none fixed z-50 w-max min-w-56 max-w-xs border bg-[#F4F8F8] p-4 shadow-2xl shadow-black/80 <?= $modal_border ?>">

                            <div class="mb-3 flex flex-col items-center border-b border-[#DEE5E6] pb-3 text-center">

                                <div class="mb-3 flex size-24 items-center justify-center border border-[#DEE5E6] bg-[#F7F9FA] p-2">

                                    <img
                                        src="<?= e(item_image($item->proto->image)) ?>"
                                        alt="<?= e($display_name) ?>"
                                        class="size-full object-contain" />

                                </div>

                                <h3 class="text-xs font-bold leading-5 <?= $name_class ?>">
                                    <?= e($display_name) ?>
                                </h3>

                                <p class="mt-2 text-xs font-medium text-[#6E7576]">

                                    <?php if ($is_stackable): ?>

                                        Quantidade: <?= e($item_quantity) ?>

                                    <?php else: ?>

                                        Level: +<?= e($details['level'] ?? 0) ?>

                                    <?php endif; ?>

                                </p>

                            </div>

                            <?php if (!$is_stackable && !empty($item->tooltip_html)): ?>

                                <div class="space-y-1 text-center text-xs font-medium leading-5 text-[#3D4445]">
                                    <?= $item->tooltip_html ?>
                                </div>

                            <?php endif; ?>

                        </div>

                    </template>

                    <div class="mt-auto border-t border-[#DEE5E6] bg-[#FFFFFF] p-2.5">

                        <form
                            action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>"
                            method="POST"
                            class="space-y-2">

                            <?= csrf() ?>

                            <div class="flex min-w-0 items-center justify-center gap-1.5 border border-[#DEE5E6] bg-[#F4F8F8] px-2 py-2.5">

                                <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#202525]"
                                    title="<?= e(number_format((float) $item->price, 0, ',', '.')) ?>">
                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                </span>

                                <span class="shrink-0 text-xs font-semibold uppercase text-[#34989D]">
                                    <?= e($coin_name) ?>
                                </span>

                            </div>

                            <button type="submit"
                                class="flex min-h-9 w-full cursor-pointer items-center justify-center bg-[#CA3558] px-3 py-2 text-xs font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362] disabled:cursor-not-allowed disabled:opacity-50">

                                Comprar

                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

<?php endif; ?>
