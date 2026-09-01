<?php if(($items = plug('market::home@items')) && $items->isNotEmpty()): ?>
<div class="bg-zinc-950 text-zinc-400">
    <?= view('market.item.tooltip-loader') ?>
    <div class="relative">
        <?= view('components.web.title', ['title' => 'Mercado de Items']) ?>
        <a href="<?= e(to('plugins.market.item')) ?>"
            class="absolute top-1/2 -translate-y-1/2 right-4 text-zinc-400 hover:text-zinc-300 text-sm font-medium">
            <i data-lucide="plus-circle"></i>
        </a>
    </div>
    <div class="p-4">
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
    <?php $_i = $items; if (count($_i ?? []) > 0): foreach($items as $item): ?>
    :php
        $details = $item->details ?? [];
        $isExcellent = (bool) ($details['is_excellent'] ?? false);
        $isAncient = (bool) ($details['is_ancient'] ?? false);
        $isFenrir = (bool) ($details['is_fenrir'] ?? false);
        // Só packs do Lahap e joias empilhadas guardam quantidade no hex.
        $isStackable = (bool) ($details['is_stackable'] ?? false);
        $itemQuantity = (int) ($details['quantity'] ?? 1);
        $coinName = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? ($coin['name'] ?? 'Moedas');
        $displayName = itemDisplayName($item->proto->name ?? $item->item_name, $details);
        $nameClass = $isFenrir
            ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                'golden' => 'text-yellow-400',
                'black'  => 'text-zinc-300',
                'blue'   => 'text-blue-400',
                default  => 'text-red-400',
            }
            : ($isAncient ? 'text-yellow-500' : ($isExcellent ? 'text-blue-400' : 'text-zinc-200'));
    ?>

    <div x-data="marketItemTooltip('<?= e(to('plugins.market.item.tooltip', ['id' => $item->id])) ?>')"
        class="bg-zinc-900 border <?= e($isFenrir ? 'border-orange-900/50' : ($isAncient ? 'border-yellow-900/50' : ($isExcellent ? 'border-blue-900/50' : 'border-zinc-800'))) ?> rounded-lg p-3 flex flex-col justify-between relative select-none">

        <div class="flex flex-col items-center">
            <div class="relative group my-2 cursor-help" @mouseenter="showItemTooltip()"
                @mouseleave="showTooltip = false" @mousemove="updatePos($event)">
                <div
                    class="absolute inset-0 <?= e($isFenrir ? 'bg-orange-500/10' : ($isAncient ? 'bg-yellow-500/10' : ($isExcellent ? 'bg-blue-500/10' : 'bg-green-500/5'))) ?> blur-lg rounded-full">
                </div>
                <img src="<?= e(itemImage($item->proto->image)) ?>" alt="<?= e($displayName) ?>"
                    class="relative w-16 h-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)] transition-transform group-hover:scale-105" />

                <?php if($isStackable && $itemQuantity > 1): ?>
                <span
                    class="absolute -top-1 -right-1 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1.5 py-0.5 rounded border border-zinc-900 shadow-md">
                    x<?= e($itemQuantity) ?>
                </span>
                <?php endif; ?>
            </div>

            <h2
                class="font-bold text-xs tracking-tight text-center line-clamp-2 w-full <?= e($nameClass) ?>">
                <?= e($displayName) ?>
            </h2>
            <span
                class="text-[9px] uppercase font-bold tracking-wider text-zinc-500 bg-zinc-950 px-2 py-0.5 rounded-full border border-zinc-800/80 mt-1.5 inline-block">
                <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
            </span>
        </div>

        <template x-teleport="body">
            <div x-show="showTooltip" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95" :style="`left: ${posX}px; top: ${posY}px;`"
                class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e($isFenrir ? 'border-orange-500/40 shadow-orange-950/50' : ($isAncient ? 'border-yellow-500/40 shadow-yellow-950/50' : ($isExcellent ? 'border-blue-500/40 shadow-blue-950/50' : 'border-zinc-800/80 shadow-2xl'))) ?> rounded-lg p-4 backdrop-blur-sm text-sm min-w-[240px]">

                <div class="flex flex-col items-center border-b border-zinc-800 pb-2 mb-2 text-center">
                    <div
                        class="size-20 rounded-md border flex items-center justify-center <?= e($isFenrir ? 'border-orange-500/30 bg-orange-900/10' : ($isAncient ? 'border-yellow-500/30 bg-yellow-900/10' : ($isExcellent ? 'border-blue-500/30 bg-blue-900/10' : 'border-zinc-800 bg-zinc-900/40'))) ?> p-2">
                        <img src="<?= e(itemImage($item->proto->image)) ?>" class="w-full h-full object-contain mb-1"
                            alt="" />
                    </div>
                    <h3 class="font-medium leading-tight mt-2 <?= e($isAncient 
                                ? 'bg-blue-800 text-green-300 px-2 rounded-md font-bold' 
                                : ($isFenrir ? $nameClass . ' font-bold' : ($isExcellent ? 'text-blue-400 font-bold' : 'text-zinc-100'))) ?>"><?= e($displayName) ?></h3>

                    <p class="text-[11px] text-zinc-400 font-semibold tracking-wider mt-0.5">
                        <?php if($isStackable): ?>
                        Quantidade: <?= e($itemQuantity) ?>
                        <?php else: ?>
                        Level: +<?= e($details['level'] ?? 0) ?>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if(!$isStackable): ?>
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
            <form action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>" method="POST"
                class="space-y-2">
                <?= csrf() ?>
                <div class="text-center">
                    <p class="text-zinc-100 text-xs font-bold tracking-tight">
                        <?= e(number_format($item->price, 0, ',', '.')) ?> <span class="text-[10px] text-zinc-500 font-normal uppercase"><?= e($coinName) ?></span>
                    </p>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; else: ?>
    <div class="col-span-full text-center py-12 bg-zinc-900 border border-zinc-800 rounded-lg">
        <p class="text-zinc-500 text-sm font-medium">Nenhum item encontrado no mercado no momento.</p>
    </div>
    <?php endif; ?>
</div>
</div>
</div>

<?php endif; ?>