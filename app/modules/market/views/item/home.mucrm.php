<?php
$market_data = plug('market::home@items');
$items       = $market_data['items'] ?? null;
?>

<?php if ($items && $items->is_not_empty()): ?>
    <div class="bg-zinc-950 text-zinc-400">
        <?= view('Market.item.tooltip-loader') ?>

        <div class="relative">
            <?= view('components.web.title', ['title' => 'Mercado de Items']) ?>
            <a href="<?= e(to('plugins.market.item')) ?>"
                class="absolute top-1/2 -translate-y-1/2 right-4 text-zinc-400 hover:text-zinc-300 text-sm font-medium">
                <i data-lucide="plus-circle"></i>
            </a>
        </div>

        <div class="p-4">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                <?php if (count($items) > 0): ?>
                    <?php foreach ($items as $item): ?>
                        <?php
                        $details       = $item->details ?? [];
                        $is_excellent  = (bool) ($details['is_excellent'] ?? false);
                        $is_ancient    = (bool) ($details['is_ancient'] ?? false);
                        $is_fenrir     = (bool) ($details['is_fenrir'] ?? false);
                        $is_stackable  = (bool) ($details['is_stackable'] ?? false);
                        $item_quantity = (int) ($details['quantity'] ?? 1);

                        $coin_key     = config('app.plugins.market_items.coin');
                        $coin_name    = config('user.coins')[$coin_key]['name'] ?? ($coin['name'] ?? 'Moedas');
                        $display_name = item_display_name($item->proto->name ?? $item->item_name, $details);

                        $border_color = match (true) {
                            $is_fenrir    => 'border-orange-900/50',
                            $is_ancient   => 'border-yellow-900/50',
                            $is_excellent => 'border-blue-900/50',
                            default       => 'border-zinc-800',
                        };

                        $glow_color = match (true) {
                            $is_fenrir    => 'bg-orange-500/10',
                            $is_ancient   => 'bg-yellow-500/10',
                            $is_excellent => 'bg-blue-500/10',
                            default       => 'bg-green-500/5',
                        };

                        $name_class = $is_fenrir
                            ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                                'golden' => 'text-yellow-400',
                                'black'  => 'text-zinc-300',
                                'blue'   => 'text-blue-400',
                                default  => 'text-red-400',
                            }
                        : ($is_ancient ? 'text-yellow-500' : ($is_excellent ? 'text-blue-400' : 'text-zinc-200'));

                        $modal_border = match (true) {
                            $is_fenrir    => 'border-orange-500/40 shadow-orange-950/50',
                            $is_ancient   => 'border-yellow-500/40 shadow-yellow-950/50',
                            $is_excellent => 'border-blue-500/40 shadow-blue-950/50',
                            default       => 'border-zinc-800/80 shadow-2xl',
                        };

                        $thumb_border = match (true) {
                            $is_fenrir    => 'border-orange-500/30 bg-orange-900/10',
                            $is_ancient   => 'border-yellow-500/30 bg-yellow-900/10',
                            $is_excellent => 'border-blue-500/30 bg-blue-900/10',
                            default       => 'border-zinc-800 bg-zinc-900/40',
                        };

                        $modal_title_class = match (true) {
                            $is_ancient   => 'bg-blue-800 text-green-300 px-2 rounded-md font-bold',
                            $is_fenrir    => $name_class . ' font-bold',
                            $is_excellent => 'text-blue-400 font-bold',
                            default       => 'text-zinc-100',
                        };
                        ?>

                        <div x-data="marketItemTooltip('<?= e(to('plugins.market.item.tooltip', ['id' => $item->id])) ?>')"
                            class="bg-zinc-900 border <?= e($border_color) ?> rounded-lg p-3 flex flex-col justify-between relative select-none">

                            <div class="flex flex-col items-center">
                                <div class="relative group my-2 cursor-help" @mouseenter="showItemTooltip()"
                                    @mouseleave="showTooltip = false" @mousemove="updatePos($event)">
                                    <div class="absolute inset-0 <?= e($glow_color) ?> blur-lg rounded-full"></div>
                                    <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($display_name) ?>"
                                        class="relative w-16 h-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)] transition-transform group-hover:scale-105" />

                                    <?php if ($is_stackable && $item_quantity > 1): ?>
                                        <span class="absolute -top-1 -right-1 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1.5 py-0.5 rounded border border-zinc-900 shadow-md">
                                            x<?= e($item_quantity) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="font-bold text-xs tracking-tight text-center line-clamp-2 w-full <?= e($name_class) ?>">
                                    <?= e($display_name) ?>
                                </h2>

                                <span class="text-[9px] uppercase font-bold tracking-wider text-zinc-500 bg-zinc-950 px-2 py-0.5 rounded-full border border-zinc-800/80 mt-1.5 inline-block">
                                    <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                                </span>
                            </div>

                            <template x-teleport="body">
                                <div x-show="showTooltip" x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95" :style="`left: ${posX}px; top: ${posY}px;`"
                                    class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e($modal_border) ?> rounded-lg p-4 backdrop-blur-sm text-sm min-w-[240px]">

                                    <div class="flex flex-col items-center border-b border-zinc-800 pb-2 mb-2 text-center">
                                        <div class="size-20 rounded-md border flex items-center justify-center <?= e($thumb_border) ?> p-2">
                                            <img src="<?= e(item_image($item->proto->image)) ?>" class="w-full h-full object-contain mb-1" alt="" />
                                        </div>
                                        <h3 class="font-medium leading-tight mt-2 <?= e($modal_title_class) ?>"><?= e($display_name) ?></h3>

                                        <p class="text-[11px] text-zinc-400 font-semibold tracking-wider mt-0.5">
                                            <?php if ($is_stackable): ?>
                                                Quantidade: <?= e($item_quantity) ?>
                                            <?php else: ?>
                                                Level: +<?= e($details['level'] ?? 0) ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>

                                    <?php if (!$is_stackable): ?>
                                        <div class="space-y-1 font-medium tracking-wide text-xs text-center">
                                            <div x-show="tooltipLoading" class="flex items-center justify-center gap-2 text-zinc-500 py-2">
                                                <span class="size-3 rounded-full border-2 border-zinc-700 border-t-zinc-300 animate-spin"></span>
                                                <span>Carregando atributos...</span>
                                            </div>
                                            <div x-show="tooltipLoaded && tooltipHtml" x-html="tooltipHtml"></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </template>

                            <div class="mt-3 pt-2 border-t border-zinc-800/60">
                                <form action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>" method="POST" class="space-y-2">
                                    <?= csrf() ?>
                                    <div class="text-center">
                                        <p class="text-zinc-100 text-xs font-bold tracking-tight">
                                            <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                            <span class="text-[10px] text-zinc-500 font-normal uppercase"><?= e($coin_name) ?></span>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-12 bg-zinc-900 border border-zinc-800 rounded-lg">
                        <p class="text-zinc-500 text-sm font-medium">Nenhum item encontrado no mercado no momento.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>