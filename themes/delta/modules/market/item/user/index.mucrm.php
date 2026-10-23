
<?php
$coinName = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas';
$vaultRows = max(1, (int) $vaultLines);
?>

<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <?= view('Market.item.tooltip-loader') ?>

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <div class="min-w-0 flex-1">

            <h1 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                Vender Item
            </h1>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Selecione um item do seu baú e defina o preço para anunciá-lo.
            </p>

        </div>

        <div class="flex flex-wrap items-center gap-2">

            <a href="<?= e(to('user.panel')) ?>"
                class="inline-flex min-h-10 items-center justify-center border border-[#3C3C39] bg-[#201F1F] px-3 py-2 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:text-white">
                Voltar
            </a>

            <a href="<?= e(to('plugins.market.item.ads')) ?>"
                class="inline-flex min-h-10 items-center justify-center bg-[#044573] px-3 py-2 text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4]">
                Meus anúncios
            </a>

        </div>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <?php if (!auth_check()): ?>

            <div class="border border-[#244B65] bg-[#14212A] p-4 sm:p-5">

                <h2 class="text-sm font-bold uppercase text-[#BAD8ED]">
                    Baú indisponível
                </h2>

                <p class="mt-3 text-xs leading-6 text-[#C5C6BE]">
                    Você precisa deslogar sua conta no jogo para vender itens.
                </p>

                <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                    Após desconectar seu personagem, retorne a esta página para visualizar os itens disponíveis.
                </p>

            </div>

        <?php else: ?>

            <div class="mx-auto w-full max-w-md min-w-0 border border-[#3C3C39] bg-[#171717]">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                    <div class="min-w-0 flex-1">

                        <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                            Seu Baú
                        </h2>

                        <p class="mt-2 text-xs leading-5 text-[#858585]">
                            Selecione um item para colocar à venda.
                        </p>

                    </div>

                    <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-1.5 text-xs font-semibold text-[#BAD8ED]">
                        8 colunas
                    </span>

                </div>

                <div class="p-2 sm:p-4">

                    <div class="grid w-full min-w-0 grid-cols-8 gap-0.5 border border-[#3C3C39] bg-[#101010] p-1.5 sm:gap-1 sm:p-2"
                        style="grid-template-rows: repeat(<?= e($vaultRows) ?>, minmax(0, 1fr)); aspect-ratio: 8 / <?= e($vaultRows) ?>;">

                        <?php for ($i = 0; $i < $vaultLines; $i++): ?>

                            <?php for ($j = 0; $j < 8; $j++): ?>

                                <?php if (isset($vaultItems[$i][$j])): ?>

                                    <?php
                                    $item = $vaultItems[$i][$j];

                                    $canSell = !empty($item['active_market']);

                                    $isAncient = (bool) ($item['is_ancient'] ?? false);
                                    $isExcellent = (bool) ($item['is_excellent'] ?? false);
                                    $isFenrir = (bool) ($item['is_fenrir'] ?? false);

                                    $isStackable = (bool) ($item['is_stackable'] ?? false);
                                    $itemQuantity = (int) ($item['quantity'] ?? 1);

                                    $displayName = $item['display_name'] ?? $item['name'];

                                    $nameClass = $isFenrir
                                        ? match ((string) ($item['fenrir_type'] ?? 'red')) {
                                            'golden' => 'text-yellow-400',
                                            'black' => 'text-zinc-300',
                                            'stone' => 'text-stone-400',
                                            default => 'text-red-400',
                                        }
                                        : ($isAncient
                                            ? 'text-yellow-400'
                                            : ($isExcellent
                                                ? 'text-stone-400'
                                                : 'text-white'));

                                    $itemBorder = match (true) {
                                        $isFenrir => 'border-orange-500/40 bg-orange-950/10',
                                        $isAncient => 'border-yellow-500/40 bg-yellow-950/10',
                                        $isExcellent => 'border-stone-500/40 bg-stone-950/10',
                                        default => 'border-[#353535] bg-[#201F1F]',
                                    };

                                    $tooltipBorder = match (true) {
                                        $isFenrir => 'border-orange-500/50',
                                        $isAncient => 'border-yellow-500/50',
                                        $isExcellent => 'border-stone-500/50',
                                        default => 'border-[#0D74BC]',
                                    };

                                    $itemWidth = max(1, (int) $item['x']);
                                    $itemHeight = max(1, (int) $item['y']);
                                    ?>

                                    <div x-data="{ ...marketItemTooltip(), showModal: false, isSubmitting: false }"
                                        class="relative flex min-h-0 min-w-0 items-center justify-center border transition-colors <?= $itemBorder ?> <?= $canSell ? 'hover:border-[#0D74BC]' : '' ?>"
                                        style="grid-column: span <?= e($itemWidth) ?>; grid-row: span <?= e($itemHeight) ?>;"
                                        @mouseenter="showItemTooltip()"
                                        @mouseleave="showTooltip = false"
                                        @mousemove="updatePos($event)">

                                        <?php if ($canSell): ?>

                                            <button type="button"
                                                @click="showModal = true; showTooltip = false"
                                                aria-label="Vender <?= e($displayName) ?>"
                                                class="relative flex h-full w-full cursor-pointer items-center justify-center p-0.5 transition-colors hover:bg-[#0D74BC]/10">

                                                <img
                                                    src="<?= e(item_image($item['image'])) ?>"
                                                    alt="<?= e($displayName) ?>"
                                                    class="max-h-full max-w-full object-contain" />

                                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                                    <span class="absolute -bottom-1 -right-1 z-10 border border-[#244B65] bg-[#044573] px-1 text-xs font-bold tabular-nums text-white">
                                                        x<?= e($itemQuantity) ?>
                                                    </span>

                                                <?php endif; ?>

                                            </button>

                                        <?php else: ?>

                                            <div class="relative flex h-full w-full cursor-not-allowed items-center justify-center bg-black/30 p-0.5">

                                                <img
                                                    src="<?= e(item_image($item['image'])) ?>"
                                                    alt="<?= e($displayName) ?>"
                                                    class="max-h-full max-w-full object-contain opacity-40 grayscale" />

                                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                                    <span class="absolute -bottom-1 -right-1 z-10 border border-[#353535] bg-[#292929] px-1 text-xs font-bold tabular-nums text-[#9D9D9D]">
                                                        x<?= e($itemQuantity) ?>
                                                    </span>

                                                <?php endif; ?>

                                            </div>

                                        <?php endif; ?>

                                        <template x-teleport="body">

                                            <div x-show="showTooltip"
                                                x-cloak
                                                x-transition.opacity.duration.100ms
                                                :style="`left: ${posX}px; top: ${posY}px;`"
                                                class="pointer-events-none fixed z-50 w-64 max-w-[calc(100vw-24px)] border bg-[#101010] p-4 text-[#C5C6BE] shadow-2xl shadow-black/80 <?= $tooltipBorder ?>">

                                                <div class="mb-3 flex flex-col items-center border-b border-[#353535] pb-3 text-center">

                                                    <div class="flex size-20 items-center justify-center border border-[#353535] bg-[#201F1F] p-2">

                                                        <img
                                                            src="<?= e(item_image($item['image'])) ?>"
                                                            alt="<?= e($displayName) ?>"
                                                            class="max-h-full max-w-full object-contain" />

                                                    </div>

                                                    <h3 class="mt-3 text-xs font-bold leading-5 <?= $nameClass ?>">
                                                        <?= e($displayName) ?>
                                                    </h3>

                                                    <p class="mt-2 text-xs text-[#9D9D9D]">

                                                        <?php if ($isStackable): ?>

                                                            Quantidade: <?= e($itemQuantity) ?>

                                                        <?php else: ?>

                                                            Level: +<?= e($item['level'] ?? 0) ?>

                                                        <?php endif; ?>

                                                    </p>

                                                </div>

                                                <?php if (!$isStackable && !empty($item['tooltip_html'])): ?>

                                                    <div class="space-y-1 text-center text-xs font-medium leading-5">
                                                        <?= $item['tooltip_html'] ?>
                                                    </div>

                                                <?php endif; ?>

                                                <?php if (!$canSell): ?>

                                                    <p class="mt-3 border-t border-[#353535] pt-3 text-center text-xs font-semibold text-[#F65151]">
                                                        Item indisponível para venda
                                                    </p>

                                                <?php endif; ?>

                                            </div>

                                        </template>

                                        <?php if ($canSell): ?>

                                            <template x-teleport="body">

                                                <div x-show="showModal"
                                                    x-cloak
                                                    @click.self="showModal = false"
                                                    @keydown.escape.window="showModal = false"
                                                    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-3 sm:p-4">

                                                    <div role="dialog"
                                                        aria-modal="true"
                                                        aria-label="Colocar item à venda"
                                                        class="w-full max-w-sm min-w-0 overflow-y-auto border border-[#3C3C39] bg-[#171717] shadow-2xl shadow-black/80"
                                                        style="max-height: calc(100dvh - 24px);">

                                                        <div class="flex items-center justify-between gap-3 border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                                                            <div class="min-w-0">

                                                                <h3 class="text-sm font-bold uppercase text-[#9D9D9D]">
                                                                    Vender Item
                                                                </h3>

                                                                <p class="mt-1 text-xs text-[#858585]">
                                                                    Defina o valor do anúncio.
                                                                </p>

                                                            </div>

                                                            <button type="button"
                                                                @click="showModal = false"
                                                                class="min-h-9 shrink-0 cursor-pointer border border-[#3C3C39] bg-[#201F1F] px-3 py-2 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:text-white">
                                                                Fechar
                                                            </button>

                                                        </div>

                                                        <div class="p-4">

                                                            <div class="flex min-w-0 items-center gap-3 border border-[#353535] bg-[#201F1F] p-3">

                                                                <div class="relative flex size-16 shrink-0 items-center justify-center border border-[#3C3C39] bg-[#101010] p-2">

                                                                    <img
                                                                        src="<?= e(item_image($item['image'])) ?>"
                                                                        alt="<?= e($displayName) ?>"
                                                                        class="max-h-full max-w-full object-contain" />

                                                                    <?php if ($isStackable && $itemQuantity > 1): ?>

                                                                        <span class="absolute -bottom-1 -right-1 border border-[#244B65] bg-[#044573] px-1 text-xs font-bold text-white">
                                                                            x<?= e($itemQuantity) ?>
                                                                        </span>

                                                                    <?php endif; ?>

                                                                </div>

                                                                <div class="min-w-0 flex-1">

                                                                    <h4 class="break-words text-sm font-bold leading-5 <?= $nameClass ?>">
                                                                        <?= e($displayName) ?>
                                                                    </h4>

                                                                    <p class="mt-2 text-xs text-[#9D9D9D]">

                                                                        <?php if ($isStackable): ?>

                                                                            Quantidade: <?= e($itemQuantity) ?>

                                                                        <?php else: ?>

                                                                            Level: +<?= e($item['level'] ?? 0) ?>

                                                                        <?php endif; ?>

                                                                    </p>

                                                                </div>

                                                            </div>

                                                            <form
                                                                action="<?= e(to('plugins.market.item.store')) ?>"
                                                                method="POST"
                                                                @submit="isSubmitting = true"
                                                                class="mt-5 space-y-4">

                                                                <?= csrf() ?>

                                                                <input
                                                                    type="hidden"
                                                                    name="hex"
                                                                    value="<?= e($item['hex']) ?>">

                                                                <div>

                                                                    <label for="item-price-<?= e($i) ?>-<?= e($j) ?>"
                                                                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                                                        Preço do item
                                                                    </label>

                                                                    <input
                                                                        type="number"
                                                                        name="price"
                                                                        id="item-price-<?= e($i) ?>-<?= e($j) ?>"
                                                                        min="1"
                                                                        step="1"
                                                                        placeholder="Digite o valor"
                                                                        required
                                                                        class="h-11 w-full min-w-0 border border-[#3E3E3E] bg-[#2A2929] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#737376] focus:border-[#0D74BC]" />

                                                                    <p class="mt-2 text-xs text-[#858585]">
                                                                        Valor em <?= e($coinName) ?>.
                                                                    </p>

                                                                </div>

                                                                <button type="submit"
                                                                    :disabled="isSubmitting"
                                                                    class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#044573] px-5 py-3 text-sm font-bold uppercase text-white transition-colors hover:bg-[#1167A4] disabled:cursor-not-allowed disabled:opacity-60">

                                                                    <span x-show="!isSubmitting">
                                                                        Colocar à venda
                                                                    </span>

                                                                    <span x-show="isSubmitting" x-cloak>
                                                                        Processando...
                                                                    </span>

                                                                </button>

                                                            </form>

                                                        </div>

                                                    </div>

                                                </div>

                                            </template>

                                        <?php endif; ?>

                                    </div>

                                <?php elseif (empty($vaultGrid[$i][$j])): ?>

                                    <div class="min-h-0 min-w-0 border border-[#292929] bg-[#1C1B1B] transition-colors hover:border-[#3C3C39]"></div>

                                <?php endif; ?>

                            <?php endfor; ?>

                        <?php endfor; ?>

                    </div>

                </div>

                <div class="border-t border-[#3C3C39] bg-[#101010] px-4 py-3">

                    <p class="text-xs leading-5 text-[#9D9D9D]">
                        Clique em um item disponível para definir seu preço de venda.
                        Os itens esmaecidos não podem ser anunciados.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>
