
<?php
$coinName = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas';
$vaultRows = max(1, (int) $vaultLines);
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <?= view('Market.item.tooltip-loader') ?>

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div>

            <?= view('_components.web.title', ['title' => 'Vender Item']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Selecione um item do seu baú e defina o preço para anunciá-lo.
            </p>

        </div>

        <div class="flex flex-wrap items-center gap-2">

            <a href="<?= e(to('user.panel')) ?>"
                class="inline-flex min-h-10 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-white">
                Voltar
            </a>

            <a href="<?= e(to('plugins.market.item.ads')) ?>"
                class="inline-flex min-h-10 items-center justify-center rounded-md border border-[#80613F] bg-[#30281F] px-4 py-2 text-xs font-semibold text-[#E5BF91] transition-colors hover:border-[#C49B6B] hover:text-white">
                Meus anúncios
            </a>

        </div>

    </div>

    <div class="space-y-5 p-4 sm:p-6">

        <?= view('_components.web.alert-message') ?>

        <?php if (!auth_check()): ?>

            <div class="rounded-lg border border-[#80613F] bg-[#29241F] p-5">

                <h3 class="text-sm font-bold text-[#E8C294]">
                    Baú indisponível
                </h3>

                <p class="mt-2 text-sm leading-6 text-[#C5B6A4]">
                    Você precisa deslogar sua conta no jogo para vender itens.
                </p>

                <p class="mt-2 text-xs leading-5 text-[#A79B8E]">
                    Após desconectar seu personagem, retorne a esta página para visualizar os itens disponíveis.
                </p>

            </div>

        <?php else: ?>

            <div class="mx-auto w-full max-w-md overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="border-b border-white/10 bg-[#222327] px-4 py-4">

                    <div class="flex items-center justify-between gap-3">

                        <div>

                            <h2 class="text-sm font-bold text-[#F0ECE7]">
                                Seu Baú
                            </h2>

                            <p class="mt-1 text-xs leading-5 text-[#969398]">
                                Selecione um item para colocar à venda.
                            </p>

                        </div>

                        <span class="shrink-0 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#D6AF80]">
                            8 colunas
                        </span>

                    </div>

                </div>

                <div class="p-3 sm:p-4">

                    <div class="grid grid-cols-8 gap-1 rounded-md border border-white/10 bg-[#101114] p-2"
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
                                                : 'text-[#F0ECE7]'));

                                    $itemBorder = $isFenrir
                                        ? 'border-orange-900/60 bg-orange-950/10'
                                        : ($isAncient
                                            ? 'border-yellow-900/60 bg-yellow-950/10'
                                            : ($isExcellent
                                                ? 'border-stone-900/60 bg-stone-950/10'
                                                : 'border-[#34353B] bg-[#202125]'));

                                    $tooltipBorder = $isFenrir
                                        ? 'border-orange-600/50'
                                        : ($isAncient
                                            ? 'border-yellow-600/50'
                                            : ($isExcellent
                                                ? 'border-stone-600/50'
                                                : 'border-[#71583C]'));

                                    $itemWidth = max(1, (int) $item['x']);
                                    $itemHeight = max(1, (int) $item['y']);
                                    ?>

                                    <div x-data="{ ...marketItemTooltip(), showModal: false, isSubmitting: false }"
                                        class="relative flex min-h-0 min-w-0 items-center justify-center rounded-sm border transition-colors <?= $itemBorder ?> <?= $canSell ? 'hover:border-[#C49B6B]' : '' ?>"
                                        style="grid-column: span <?= e($itemWidth) ?>; grid-row: span <?= e($itemHeight) ?>;"
                                        @mouseenter="showItemTooltip()"
                                        @mouseleave="showTooltip = false"
                                        @mousemove="updatePos($event)">

                                        <?php if ($canSell): ?>

                                            <button type="button"
                                                @click="showModal = true; showTooltip = false"
                                                aria-label="Vender <?= e($displayName) ?>"
                                                class="relative flex h-full w-full cursor-pointer items-center justify-center p-0.5 transition-colors hover:bg-white/5">

                                                <img src="<?= e(item_image($item['image'])) ?>"
                                                    alt="<?= e($displayName) ?>"
                                                    class="max-h-full max-w-full object-contain" />

                                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                                    <span class="absolute -bottom-1 -right-1 z-10 rounded-sm border border-[#9A784C] bg-[#C49B6B] px-1 text-xs font-bold tabular-nums text-[#171411]">
                                                        x<?= e($itemQuantity) ?>
                                                    </span>

                                                <?php endif; ?>

                                            </button>

                                        <?php else: ?>

                                            <div class="relative flex h-full w-full cursor-not-allowed items-center justify-center p-0.5">

                                                <img src="<?= e(item_image($item['image'])) ?>"
                                                    alt="<?= e($displayName) ?>"
                                                    class="max-h-full max-w-full object-contain opacity-40 grayscale" />

                                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                                    <span class="absolute -bottom-1 -right-1 z-10 rounded-sm border border-white/10 bg-[#34353B] px-1 text-xs font-bold tabular-nums text-[#969196]">
                                                        x<?= e($itemQuantity) ?>
                                                    </span>

                                                <?php endif; ?>

                                            </div>

                                        <?php endif; ?>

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
                                                class="pointer-events-none fixed z-50 w-64 rounded-lg border bg-[#151619] p-4 text-sm shadow-2xl <?= $tooltipBorder ?>">

                                                <div class="mb-3 flex flex-col items-center border-b border-white/10 pb-3 text-center">

                                                    <div class="flex size-20 items-center justify-center rounded-md border border-white/10 bg-[#202125] p-2">

                                                        <img src="<?= e(item_image($item['image'])) ?>"
                                                            alt="<?= e($displayName) ?>"
                                                            class="max-h-full max-w-full object-contain" />

                                                    </div>

                                                    <h3 class="mt-3 text-xs font-bold leading-5 <?= $nameClass ?>">
                                                        <?= e($displayName) ?>
                                                    </h3>

                                                    <p class="mt-2 text-xs font-medium text-[#A7A2A0]">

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

                                                    <p class="mt-3 border-t border-white/10 pt-3 text-center text-xs font-semibold text-red-300">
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
                                                    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 p-4">

                                                    <div role="dialog"
                                                        aria-modal="true"
                                                        aria-label="Colocar item à venda"
                                                        class="w-full max-w-sm overflow-hidden rounded-xl border border-[#806348] bg-[#1C1D21] shadow-2xl">

                                                        <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#222327] px-5 py-4">

                                                            <div>

                                                                <h3 class="text-sm font-bold text-[#F0ECE7]">
                                                                    Vender item
                                                                </h3>

                                                                <p class="mt-1 text-xs text-[#969398]">
                                                                    Defina o valor do anúncio.
                                                                </p>

                                                            </div>

                                                            <button type="button"
                                                                @click="showModal = false"
                                                                class="rounded-md border border-white/10 px-3 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:bg-white/5 hover:text-white">
                                                                Fechar
                                                            </button>

                                                        </div>

                                                        <div class="p-5">

                                                            <div class="flex items-center gap-4 rounded-lg border border-white/10 bg-[#151619] p-3">

                                                                <div class="relative flex size-16 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#202125] p-2">

                                                                    <img src="<?= e(item_image($item['image'])) ?>"
                                                                        alt="<?= e($displayName) ?>"
                                                                        class="max-h-full max-w-full object-contain" />

                                                                    <?php if ($isStackable && $itemQuantity > 1): ?>

                                                                        <span class="absolute -bottom-1 -right-1 rounded-sm border border-[#9A784C] bg-[#C49B6B] px-1 text-xs font-bold text-[#171411]">
                                                                            x<?= e($itemQuantity) ?>
                                                                        </span>

                                                                    <?php endif; ?>

                                                                </div>

                                                                <div class="min-w-0 flex-1">

                                                                    <h4 class="text-sm font-bold leading-5 <?= $nameClass ?>">
                                                                        <?= e($displayName) ?>
                                                                    </h4>

                                                                    <p class="mt-1.5 text-xs text-[#969398]">

                                                                        <?php if ($isStackable): ?>

                                                                            Quantidade: <?= e($itemQuantity) ?>

                                                                        <?php else: ?>

                                                                            Level: +<?= e($item['level'] ?? 0) ?>

                                                                        <?php endif; ?>

                                                                    </p>

                                                                </div>

                                                            </div>

                                                            <form action="<?= e(to('plugins.market.item.store')) ?>"
                                                                method="POST"
                                                                @submit="isSubmitting = true"
                                                                class="mt-5 space-y-4">

                                                                <?= csrf() ?>

                                                                <input type="hidden"
                                                                    name="hex"
                                                                    value="<?= e($item['hex']) ?>">

                                                                <div>

                                                                    <label for="item-price-<?= e($i) ?>-<?= e($j) ?>"
                                                                        class="mb-2 block text-xs font-semibold text-[#D4D0CC]">
                                                                        Preço do item
                                                                    </label>

                                                                    <input type="number"
                                                                        name="price"
                                                                        id="item-price-<?= e($i) ?>-<?= e($j) ?>"
                                                                        min="1"
                                                                        step="1"
                                                                        placeholder="Digite o valor"
                                                                        required
                                                                        class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3.5 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] focus:border-[#C49B6B]" />

                                                                    <p class="mt-2 text-xs text-[#969398]">
                                                                        Valor em <?= e($coinName) ?>.
                                                                    </p>

                                                                </div>

                                                                <button type="submit"
                                                                    :disabled="isSubmitting"
                                                                    class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:opacity-60">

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

                                <?php elseif (!$vaultGrid[$i][$j]): ?>

                                    <div class="min-h-0 min-w-0 rounded-sm border border-[#292A2F] bg-[#1B1C20] transition-colors hover:border-[#34353A]"></div>

                                <?php endif; ?>

                            <?php endfor; ?>

                        <?php endfor; ?>

                    </div>

                </div>

                <div class="border-t border-white/10 bg-[#191A1E] px-4 py-3">

                    <p class="text-xs leading-5 text-[#A7A2A0]">
                        Clique em um item disponível para definir o preço de venda. Os itens esmaecidos não podem ser anunciados.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>
