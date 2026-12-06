
<?php
$coinName = $coin['name'] ?? 'Moedas';
?>

<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <?= module('market.item.tooltip-loader') ?>

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Mercado de Itens']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Explore os itens disponíveis e encontre equipamentos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="grid grid-cols-1 gap-3 border border-[#361e4c] bg-[#1a0e25] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-4 lg:items-end">

            <div class="min-w-0">

                <label for="market-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                    Buscar item
                </label>

                <input
                    type="text"
                    name="search"
                    id="market-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Nome do item"
                    class="h-11 w-full min-w-0 border border-[#412658] bg-[#12081A] px-3 text-sm text-[#EFE7F7] outline-none transition-colors placeholder:text-[#715787] hover:border-[#4e2676] focus:border-[#873BEF]" />

            </div>

            <div class="min-w-0">

                <label for="market-section"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                    Categoria
                </label>

                <select
                    name="section"
                    id="market-section"
                    class="h-11 w-full min-w-0 border border-[#412658] bg-[#12081A] px-3 text-sm text-[#EFE7F7] outline-none transition-colors focus:border-[#873BEF]">

                    <option value="">
                        Todas as categorias
                    </option>

                    <?php foreach ($categories as $id => $name): ?>

                        <option value="<?= e($id) ?>"
                            <?= request('section') == $id ? 'selected' : '' ?>>
                            <?= e($name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="min-w-0">

                <label for="market-order"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                    Ordenar por
                </label>

                <select
                    name="order"
                    id="market-order"
                    class="h-11 w-full min-w-0 border border-[#412658] bg-[#12081A] px-3 text-sm text-[#EFE7F7] outline-none transition-colors focus:border-[#873BEF]">

                    <option value="price_asc"
                        <?= request('order') == 'price_asc' ? 'selected' : '' ?>>
                        Menor preço
                    </option>

                    <option value="price_desc"
                        <?= request('order') == 'price_desc' ? 'selected' : '' ?>>
                        Maior preço
                    </option>

                </select>

            </div>

            <button type="submit"
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#6707E7] px-4 py-3 text-sm font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF] active:bg-[#4D03AB]">

                Buscar

            </button>

        </form>

        <?php if (!empty($items) && count($items) > 0): ?>

            <div class="grid min-w-0 grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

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
                            'stone' => 'text-[#9177A7]',
                            default => 'text-[#FF6B6B]',
                        }
                        : ($isAncient
                            ? 'text-[#F5C542]'
                            : ($isExcellent ? 'text-[#9177A7]' : 'text-[#EFE7F7]'));

                    $cardBorder = match (true) {
                        $isFenrir => 'border-orange-500/40 hover:border-orange-400',
                        $isAncient => 'border-yellow-500/40 hover:border-yellow-400',
                        $isExcellent => 'border-stone-500/40 hover:border-stone-400',
                        default => 'border-[#361e4c] hover:border-[#873BEF]',
                    };

                    $itemBorder = match (true) {
                        $isFenrir => 'border-orange-500/40',
                        $isAncient => 'border-yellow-500/40',
                        $isExcellent => 'border-stone-500/40',
                        default => 'border-[#2E1940]',
                    };

                    $tooltipBorder = match (true) {
                        $isFenrir => 'border-orange-500/50',
                        $isAncient => 'border-yellow-500/50',
                        $isExcellent => 'border-stone-500/50',
                        default => 'border-[#873BEF]',
                    };
                    ?>

                    <article x-data="{ ...marketItemTooltip(), showConfirmModal: false, isSubmitting: false }"
                        class="group flex min-w-0 flex-col border bg-[#1D1029] transition-colors duration-200 hover:bg-[#2B183C] <?= $cardBorder ?>">

                        <div class="flex min-w-0 flex-1 flex-col items-center p-2.5 text-center sm:p-3">

                            <div class="relative mb-3 flex size-24 shrink-0 cursor-help items-center justify-center border bg-[#20112D] p-2 <?= $itemBorder ?>"
                                @mouseenter="showItemTooltip()"
                                @mouseleave="showTooltip = false"
                                @mousemove="updatePos($event)">

                                <img
                                    src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($displayName) ?>"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                    <span class="absolute -right-2 -top-2 flex min-h-6 min-w-6 items-center justify-center border border-[#4e2676] bg-[#6707E7] px-1.5 text-xs font-bold tabular-nums text-[#17032F]">
                                        x<?= e($itemQuantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <h2 class="line-clamp-2 min-h-10 w-full break-words text-xs font-bold leading-5 <?= $nameClass ?>"
                                title="<?= e($displayName) ?>">
                                <?= e($displayName) ?>
                            </h2>

                            <span class="mt-2 inline-flex max-w-full items-center justify-center border border-[#2E1940] bg-[#1a0e25] px-2 py-1 text-center text-xs font-medium text-[#9C82B2]">

                                <span class="truncate">
                                    <?= e($categories[$item->proto->section] ?? 'Outro') ?>
                                </span>

                            </span>

                            <?php if (!$isStackable && !empty($item->tooltip_html)): ?>

                                <details class="mt-3 w-full min-w-0 border border-[#2E1940] bg-[#20112D] text-left lg:hidden">

                                    <summary class="cursor-pointer px-2 py-2 text-center text-xs font-semibold text-[#873BEF]">
                                        Detalhes do item
                                    </summary>

                                    <div class="min-w-0 break-words border-t border-[#2E1940] px-2 py-3 text-center text-xs leading-5 text-[#C8B3DC]">
                                        <?= $item->tooltip_html ?>
                                    </div>

                                </details>

                            <?php endif; ?>

                        </div>

                        <div class="mt-auto border-t border-[#2E1940] bg-[#1a0e25] p-2.5">

                            <div class="mb-3 flex min-w-0 flex-wrap items-center justify-center gap-x-1.5 gap-y-1">

                                <span class="min-w-0 break-all text-sm font-bold tabular-nums text-[#EFE7F7]">
                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                </span>

                                <span class="min-w-0 break-words text-xs font-semibold uppercase text-[#873BEF]">
                                    <?= e($coinName) ?>
                                </span>

                            </div>

                            <?php if (auth_check()): ?>

                                <button type="button"
                                    @click="showConfirmModal = true; showTooltip = false"
                                    :aria-expanded="showConfirmModal.toString()"
                                    class="flex min-h-10 w-full cursor-pointer items-center justify-center bg-[#6707E7] px-3 py-2.5 text-xs font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF]">

                                    Comprar

                                </button>

                            <?php else: ?>

                                <div class="flex min-h-10 w-full items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-2 py-2 text-center text-xs font-semibold text-[#9C82B2]">

                                    Entre para comprar

                                </div>

                            <?php endif; ?>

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
                                x-ref="tooltip" class="um-tooltip pointer-events-none fixed z-50 w-64 max-w-[calc(100vw-24px)] border bg-[#20112D] p-4 text-[#C8B3DC] shadow-2xl shadow-black/80 <?= $tooltipBorder ?>">

                                <div class="mb-3 flex flex-col items-center border-b border-[#2E1940] pb-3 text-center">

                                    <div class="flex size-20 items-center justify-center border bg-[#241432] p-2 <?= $itemBorder ?>">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($displayName) ?>"
                                            class="max-h-full max-w-full object-contain" />

                                    </div>

                                    <h3 class="mt-3 text-xs font-bold leading-5 <?= $nameClass ?>">
                                        <?= e($displayName) ?>
                                    </h3>

                                    <p class="mt-2 text-xs font-medium text-[#9C82B2]">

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

                        <?php if (auth_check()): ?>

                            <template x-teleport="body">

                                <div x-show="showConfirmModal"
                                    x-cloak
                                    @click.self="showConfirmModal = false"
                                    @keydown.escape.window="showConfirmModal = false"
                                    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-3 sm:p-4">

                                    <div role="dialog"
                                        aria-modal="true"
                                        aria-label="Confirmar compra"
                                        class="w-full max-w-sm min-w-0 overflow-y-auto border border-[#361e4c] bg-[#1a0e25] shadow-2xl shadow-black/80"
                                        style="max-height: calc(100dvh - 24px);">

                                        <div class="flex items-center justify-between gap-3 border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                                            <div class="min-w-0">

                                                <h3 class="text-sm font-bold uppercase tracking-wide text-[#9C82B2]">
                                                    Confirmar compra
                                                </h3>

                                                <p class="mt-1 text-xs leading-5 text-[#9177A7]">
                                                    Confira os dados antes de continuar.
                                                </p>

                                            </div>

                                            <button type="button"
                                                @click="showConfirmModal = false"
                                                class="min-h-9 shrink-0 cursor-pointer border border-[#361e4c] bg-[#241432] px-3 py-2 text-xs font-semibold text-[#D5C3E6] transition-colors hover:border-[#873BEF] hover:text-[#EFE7F7]">

                                                Fechar

                                            </button>

                                        </div>

                                        <div class="p-4 sm:p-5">

                                            <div class="flex flex-col items-center text-center">

                                                <div class="flex size-24 items-center justify-center border bg-[#20112D] p-3 <?= $itemBorder ?>">

                                                    <img
                                                        src="<?= e(item_image($item->proto->image)) ?>"
                                                        alt="<?= e($displayName) ?>"
                                                        class="max-h-full max-w-full object-contain" />

                                                </div>

                                                <h4 class="mt-4 break-words text-sm font-bold leading-5 <?= $nameClass ?>">
                                                    <?= e($displayName) ?>
                                                </h4>

                                                <p class="mt-2 text-xs text-[#9C82B2]">

                                                    <?php if ($isStackable): ?>

                                                        Quantidade: <?= e($itemQuantity) ?>

                                                    <?php else: ?>

                                                        Level: +<?= e($details['level'] ?? 0) ?>

                                                    <?php endif; ?>

                                                </p>

                                            </div>

                                            <div class="mt-5 border border-[#2E1940] bg-[#20112D] p-4 text-center">

                                                <p class="text-xs font-semibold uppercase text-[#9C82B2]">
                                                    Valor da compra
                                                </p>

                                                <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5">

                                                    <span class="break-all text-xl font-bold tabular-nums text-[#EFE7F7]">
                                                        <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                    </span>

                                                    <span class="break-words text-xs font-bold uppercase text-[#873BEF]">
                                                        <?= e($coinName) ?>
                                                    </span>

                                                </div>

                                            </div>

                                            <p class="mt-4 text-center text-xs leading-5 text-[#9C82B2]">
                                                Deseja realmente comprar este item?
                                                Confirme para continuar com a operação.
                                            </p>

                                            <form
                                                action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>"
                                                method="POST"
                                                @submit="isSubmitting = true"
                                                class="mt-5 grid grid-cols-2 gap-2">

                                                <?= csrf() ?>

                                                <button type="button"
                                                    @click="showConfirmModal = false"
                                                    :disabled="isSubmitting"
                                                    class="inline-flex min-h-11 cursor-pointer items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-3 py-2 text-xs font-bold uppercase text-[#D5C3E6] transition-colors hover:bg-[#341c4a] hover:text-[#EFE7F7] disabled:cursor-not-allowed disabled:opacity-50">

                                                    Cancelar

                                                </button>

                                                <button type="submit"
                                                    :disabled="isSubmitting"
                                                    class="inline-flex min-h-11 cursor-pointer items-center justify-center bg-[#6707E7] px-3 py-2 text-xs font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF] disabled:cursor-not-allowed disabled:opacity-60">

                                                    <span x-show="!isSubmitting">
                                                        Confirmar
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

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#361e4c] bg-[#1a0e25] px-5 py-12 text-center">

                <h2 class="text-sm font-semibold uppercase text-[#C8B3DC]">
                    Nenhum item encontrado
                </h2>

                <p class="mt-3 text-xs leading-5 text-[#9C82B2]">
                    Não há itens disponíveis no mercado com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (!empty($items) && method_exists($items, 'links')): ?>

            <div class="flex min-w-0 justify-end border-t border-[#361e4c] pt-5">

                <?= $items->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
