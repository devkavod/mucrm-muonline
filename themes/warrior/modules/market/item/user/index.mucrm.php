
<?php
$coinName = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas';
$vaultRows = max(1, (int) $vaultLines);
?>

<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <?= view('Market.item.tooltip-loader') ?>

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <div class="min-w-0 flex-1">

            <h1 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
                Vender Item
            </h1>

            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                Selecione um item do seu baú e defina o preço para anunciá-lo.
            </p>

        </div>

        <div class="flex flex-wrap items-center gap-2">

            <a href="<?= e(to('user.panel')) ?>"
                class="inline-flex min-h-10 items-center justify-center border border-[#E4DDD2] bg-[#F6F2EC] px-3 py-2 text-xs font-semibold text-[#3B332C] transition-colors hover:border-[#B3261E] hover:text-[#2A211B]">
                Voltar
            </a>

            <a href="<?= e(to('plugins.market.item.ads')) ?>"
                class="inline-flex min-h-10 items-center justify-center bg-[#B3832F] px-3 py-2 text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43]">
                Meus anúncios
            </a>

        </div>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <?php if (!auth_check()): ?>

            <div class="border border-[#EBCFC6] bg-[#FBEFE9] p-4 sm:p-5">

                <h2 class="text-sm font-bold uppercase text-[#B3261E]">
                    Baú indisponível
                </h2>

                <p class="mt-3 text-xs leading-6 text-[#3B332C]">
                    Você precisa deslogar sua conta no jogo para vender itens.
                </p>

                <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                    Após desconectar seu personagem, retorne a esta página para visualizar os itens disponíveis.
                </p>

            </div>

        <?php else: ?>

            <div class="mx-auto w-full max-w-md min-w-0 border border-[#E4DDD2] bg-[#FFFFFF]">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                    <div class="min-w-0 flex-1">

                        <h2 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
                            Seu Baú
                        </h2>

                        <p class="mt-2 text-xs leading-5 text-[#8A8178]">
                            Selecione um item para colocar à venda.
                        </p>

                    </div>

                    <span class="shrink-0 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-1.5 text-xs font-semibold text-[#B3261E]">
                        8 colunas
                    </span>

                </div>

                <div class="p-2 sm:p-4">

                    <div class="grid w-full min-w-0 grid-cols-8 gap-0.5 border border-[#E4DDD2] bg-[#FAF7F2] p-1.5 sm:gap-1 sm:p-2"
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
                                            'golden' => 'text-[#A8741A]',
                                            'black' => 'text-[#4A4038]',
                                            'stone' => 'text-[#8A8178]',
                                            default => 'text-[#C0392B]',
                                        }
                                        : ($isAncient
                                            ? 'text-[#A8741A]'
                                            : ($isExcellent
                                                ? 'text-[#8A8178]'
                                                : 'text-[#2A211B]'));

                                    $itemBorder = match (true) {
                                        $isFenrir => 'border-orange-500/40 bg-orange-950/10',
                                        $isAncient => 'border-yellow-500/40 bg-yellow-950/10',
                                        $isExcellent => 'border-stone-500/40 bg-stone-950/10',
                                        default => 'border-[#EAE4DA] bg-[#F6F2EC]',
                                    };

                                    $tooltipBorder = match (true) {
                                        $isFenrir => 'border-orange-500/50',
                                        $isAncient => 'border-yellow-500/50',
                                        $isExcellent => 'border-stone-500/50',
                                        default => 'border-[#B3261E]',
                                    };

                                    $itemWidth = max(1, (int) $item['x']);
                                    $itemHeight = max(1, (int) $item['y']);
                                    ?>

                                    <div x-data="{ ...marketItemTooltip(), showModal: false, isSubmitting: false }"
                                        class="relative flex min-h-0 min-w-0 items-center justify-center border transition-colors <?= $itemBorder ?> <?= $canSell ? 'hover:border-[#B3261E]' : '' ?>"
                                        style="grid-column: span <?= e($itemWidth) ?>; grid-row: span <?= e($itemHeight) ?>;"
                                        @mouseenter="showItemTooltip()"
                                        @mouseleave="showTooltip = false"
                                        @mousemove="updatePos($event)">

                                        <?php if ($canSell): ?>

                                            <button type="button"
                                                @click="showModal = true; showTooltip = false"
                                                aria-label="Vender <?= e($displayName) ?>"
                                                class="relative flex h-full w-full cursor-pointer items-center justify-center p-0.5 transition-colors hover:bg-[#B3261E]/10">

                                                <img
                                                    src="<?= e(item_image($item['image'])) ?>"
                                                    alt="<?= e($displayName) ?>"
                                                    class="max-h-full max-w-full object-contain" />

                                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                                    <span class="absolute -bottom-1 -right-1 z-10 border border-[#EBCFC6] bg-[#B3832F] px-1 text-xs font-bold tabular-nums text-[#2A1A08]">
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

                                                    <span class="absolute -bottom-1 -right-1 z-10 border border-[#EAE4DA] bg-[#F3EDE4] px-1 text-xs font-bold tabular-nums text-[#7C7268]">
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
                                                x-ref="tooltip" class="wr-tooltip pointer-events-none fixed z-50 w-64 max-w-[calc(100vw-24px)] border bg-[#FAF7F2] p-4 text-[#3B332C] shadow-2xl shadow-black/80 <?= $tooltipBorder ?>">

                                                <div class="mb-3 flex flex-col items-center border-b border-[#EAE4DA] pb-3 text-center">

                                                    <div class="flex size-20 items-center justify-center border border-[#EAE4DA] bg-[#F6F2EC] p-2">

                                                        <img
                                                            src="<?= e(item_image($item['image'])) ?>"
                                                            alt="<?= e($displayName) ?>"
                                                            class="max-h-full max-w-full object-contain" />

                                                    </div>

                                                    <h3 class="mt-3 text-xs font-bold leading-5 <?= $nameClass ?>">
                                                        <?= e($displayName) ?>
                                                    </h3>

                                                    <p class="mt-2 text-xs text-[#7C7268]">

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

                                                    <p class="mt-3 border-t border-[#EAE4DA] pt-3 text-center text-xs font-semibold text-[#C0392B]">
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
                                                        class="w-full max-w-sm min-w-0 overflow-y-auto border border-[#E4DDD2] bg-[#FFFFFF] shadow-2xl shadow-black/80"
                                                        style="max-height: calc(100dvh - 24px);">

                                                        <div class="flex items-center justify-between gap-3 border-b border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                                                            <div class="min-w-0">

                                                                <h3 class="text-sm font-bold uppercase text-[#7C7268]">
                                                                    Vender Item
                                                                </h3>

                                                                <p class="mt-1 text-xs text-[#8A8178]">
                                                                    Defina o valor do anúncio.
                                                                </p>

                                                            </div>

                                                            <button type="button"
                                                                @click="showModal = false"
                                                                class="min-h-9 shrink-0 cursor-pointer border border-[#E4DDD2] bg-[#F6F2EC] px-3 py-2 text-xs font-semibold text-[#3B332C] transition-colors hover:border-[#B3261E] hover:text-[#2A211B]">
                                                                Fechar
                                                            </button>

                                                        </div>

                                                        <div class="p-4">

                                                            <div class="flex min-w-0 items-center gap-3 border border-[#EAE4DA] bg-[#F6F2EC] p-3">

                                                                <div class="relative flex size-16 shrink-0 items-center justify-center border border-[#E4DDD2] bg-[#FAF7F2] p-2">

                                                                    <img
                                                                        src="<?= e(item_image($item['image'])) ?>"
                                                                        alt="<?= e($displayName) ?>"
                                                                        class="max-h-full max-w-full object-contain" />

                                                                    <?php if ($isStackable && $itemQuantity > 1): ?>

                                                                        <span class="absolute -bottom-1 -right-1 border border-[#EBCFC6] bg-[#B3832F] px-1 text-xs font-bold text-[#2A1A08]">
                                                                            x<?= e($itemQuantity) ?>
                                                                        </span>

                                                                    <?php endif; ?>

                                                                </div>

                                                                <div class="min-w-0 flex-1">

                                                                    <h4 class="break-words text-sm font-bold leading-5 <?= $nameClass ?>">
                                                                        <?= e($displayName) ?>
                                                                    </h4>

                                                                    <p class="mt-2 text-xs text-[#7C7268]">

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
                                                                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#7C7268]">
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
                                                                        class="h-11 w-full min-w-0 border border-[#D8CFC1] bg-[#F7F3EE] px-3 text-sm text-[#2A211B] outline-none transition-colors placeholder:text-[#9A9086] focus:border-[#B3261E]" />

                                                                    <p class="mt-2 text-xs text-[#8A8178]">
                                                                        Valor em <?= e($coinName) ?>.
                                                                    </p>

                                                                </div>

                                                                <button type="submit"
                                                                    :disabled="isSubmitting"
                                                                    class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#B3832F] px-5 py-3 text-sm font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43] disabled:cursor-not-allowed disabled:opacity-60">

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

                                    <div class="min-h-0 min-w-0 border border-[#E7E0D5] bg-[#F7F3EE] transition-colors hover:border-[#E4DDD2]"></div>

                                <?php endif; ?>

                            <?php endfor; ?>

                        <?php endfor; ?>

                    </div>

                </div>

                <div class="border-t border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                    <p class="text-xs leading-5 text-[#7C7268]">
                        Clique em um item disponível para definir seu preço de venda.
                        Os itens esmaecidos não podem ser anunciados.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>
