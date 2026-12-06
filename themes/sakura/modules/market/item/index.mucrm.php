
<?php
$coinName = $coin['name'] ?? 'Moedas';
?>

<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <?= module('market.item.tooltip-loader') ?>

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Mercado de Itens']) ?>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Explore os itens disponíveis e encontre equipamentos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="grid grid-cols-1 gap-3 border border-[#D7DEDF] bg-[#FFFFFF] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-4 lg:items-end">

            <div class="min-w-0">

                <label for="market-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                    Buscar item
                </label>

                <input
                    type="text"
                    name="search"
                    id="market-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Nome do item"
                    class="h-11 w-full min-w-0 border border-[#C8D0D1] bg-[#F0F4F5] px-3 text-sm text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] hover:border-[#B5C0C1] focus:border-[#34989D]" />

            </div>

            <div class="min-w-0">

                <label for="market-section"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                    Categoria
                </label>

                <select
                    name="section"
                    id="market-section"
                    class="h-11 w-full min-w-0 border border-[#C8D0D1] bg-[#F0F4F5] px-3 text-sm text-[#202525] outline-none transition-colors focus:border-[#34989D]">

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
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                    Ordenar por
                </label>

                <select
                    name="order"
                    id="market-order"
                    class="h-11 w-full min-w-0 border border-[#C8D0D1] bg-[#F0F4F5] px-3 text-sm text-[#202525] outline-none transition-colors focus:border-[#34989D]">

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
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#CA3558] px-4 py-3 text-sm font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362] active:bg-[#CF3055]">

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
                            'golden' => 'text-[#CF3055]',
                            'black' => 'text-[#3D4445]',
                            'stone' => 'text-[#7D8485]',
                            default => 'text-[#D14B66]',
                        }
                        : ($isAncient
                            ? 'text-[#CF3055]'
                            : ($isExcellent ? 'text-[#7D8485]' : 'text-[#202525]'));

                    $cardBorder = match (true) {
                        $isFenrir => 'border-orange-500/40 hover:border-orange-400',
                        $isAncient => 'border-yellow-500/40 hover:border-yellow-400',
                        $isExcellent => 'border-stone-500/40 hover:border-stone-400',
                        default => 'border-[#D1D9DA] hover:border-[#34989D]',
                    };

                    $itemBorder = match (true) {
                        $isFenrir => 'border-orange-500/40',
                        $isAncient => 'border-yellow-500/40',
                        $isExcellent => 'border-stone-500/40',
                        default => 'border-[#DEE5E6]',
                    };

                    $tooltipBorder = match (true) {
                        $isFenrir => 'border-orange-500/50',
                        $isAncient => 'border-yellow-500/50',
                        $isExcellent => 'border-stone-500/50',
                        default => 'border-[#34989D]',
                    };
                    ?>

                    <article x-data="{ ...marketItemTooltip(), showConfirmModal: false, isSubmitting: false }"
                        class="group flex min-w-0 flex-col border bg-[#F7F9FA] transition-colors duration-200 hover:bg-[#E6ECED] <?= $cardBorder ?>">

                        <div class="flex min-w-0 flex-1 flex-col items-center p-2.5 text-center sm:p-3">

                            <div class="relative mb-3 flex size-24 shrink-0 cursor-help items-center justify-center border bg-[#F4F8F8] p-2 <?= $itemBorder ?>"
                                @mouseenter="showItemTooltip()"
                                @mouseleave="showTooltip = false"
                                @mousemove="updatePos($event)">

                                <img
                                    src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($displayName) ?>"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                    <span class="absolute -right-2 -top-2 flex min-h-6 min-w-6 items-center justify-center border border-[#D4DCDD] bg-[#CA3558] px-1.5 text-xs font-bold tabular-nums text-[#FFFFFF]">
                                        x<?= e($itemQuantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <h2 class="line-clamp-2 min-h-10 w-full break-words text-xs font-bold leading-5 <?= $nameClass ?>"
                                title="<?= e($displayName) ?>">
                                <?= e($displayName) ?>
                            </h2>

                            <span class="mt-2 inline-flex max-w-full items-center justify-center border border-[#DEE5E6] bg-[#FFFFFF] px-2 py-1 text-center text-xs font-medium text-[#6E7576]">

                                <span class="truncate">
                                    <?= e($categories[$item->proto->section] ?? 'Outro') ?>
                                </span>

                            </span>

                            <?php if (!$isStackable && !empty($item->tooltip_html)): ?>

                                <details class="mt-3 w-full min-w-0 border border-[#DEE5E6] bg-[#F4F8F8] text-left lg:hidden">

                                    <summary class="cursor-pointer px-2 py-2 text-center text-xs font-semibold text-[#34989D]">
                                        Detalhes do item
                                    </summary>

                                    <div class="min-w-0 break-words border-t border-[#DEE5E6] px-2 py-3 text-center text-xs leading-5 text-[#3D4445]">
                                        <?= $item->tooltip_html ?>
                                    </div>

                                </details>

                            <?php endif; ?>

                        </div>

                        <div class="mt-auto border-t border-[#DEE5E6] bg-[#FFFFFF] p-2.5">

                            <div class="mb-3 flex min-w-0 flex-wrap items-center justify-center gap-x-1.5 gap-y-1">

                                <span class="min-w-0 break-all text-sm font-bold tabular-nums text-[#202525]">
                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                </span>

                                <span class="min-w-0 break-words text-xs font-semibold uppercase text-[#34989D]">
                                    <?= e($coinName) ?>
                                </span>

                            </div>

                            <?php if (auth_check()): ?>

                                <button type="button"
                                    @click="showConfirmModal = true; showTooltip = false"
                                    :aria-expanded="showConfirmModal.toString()"
                                    class="flex min-h-10 w-full cursor-pointer items-center justify-center bg-[#CA3558] px-3 py-2.5 text-xs font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362]">

                                    Comprar

                                </button>

                            <?php else: ?>

                                <div class="flex min-h-10 w-full items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-2 py-2 text-center text-xs font-semibold text-[#6E7576]">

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
                                x-ref="tooltip" class="sk-tooltip pointer-events-none fixed z-50 w-64 max-w-[calc(100vw-24px)] border bg-[#F4F8F8] p-4 text-[#3D4445] shadow-2xl shadow-black/80 <?= $tooltipBorder ?>">

                                <div class="mb-3 flex flex-col items-center border-b border-[#DEE5E6] pb-3 text-center">

                                    <div class="flex size-20 items-center justify-center border bg-[#EFF3F3] p-2 <?= $itemBorder ?>">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($displayName) ?>"
                                            class="max-h-full max-w-full object-contain" />

                                    </div>

                                    <h3 class="mt-3 text-xs font-bold leading-5 <?= $nameClass ?>">
                                        <?= e($displayName) ?>
                                    </h3>

                                    <p class="mt-2 text-xs font-medium text-[#6E7576]">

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
                                        class="w-full max-w-sm min-w-0 overflow-y-auto border border-[#D7DEDF] bg-[#FFFFFF] shadow-2xl shadow-black/80"
                                        style="max-height: calc(100dvh - 24px);">

                                        <div class="flex items-center justify-between gap-3 border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                                            <div class="min-w-0">

                                                <h3 class="text-sm font-bold uppercase tracking-wide text-[#6E7576]">
                                                    Confirmar compra
                                                </h3>

                                                <p class="mt-1 text-xs leading-5 text-[#7D8485]">
                                                    Confira os dados antes de continuar.
                                                </p>

                                            </div>

                                            <button type="button"
                                                @click="showConfirmModal = false"
                                                class="min-h-9 shrink-0 cursor-pointer border border-[#D7DEDF] bg-[#EFF3F3] px-3 py-2 text-xs font-semibold text-[#313636] transition-colors hover:border-[#34989D] hover:text-[#202525]">

                                                Fechar

                                            </button>

                                        </div>

                                        <div class="p-4 sm:p-5">

                                            <div class="flex flex-col items-center text-center">

                                                <div class="flex size-24 items-center justify-center border bg-[#F4F8F8] p-3 <?= $itemBorder ?>">

                                                    <img
                                                        src="<?= e(item_image($item->proto->image)) ?>"
                                                        alt="<?= e($displayName) ?>"
                                                        class="max-h-full max-w-full object-contain" />

                                                </div>

                                                <h4 class="mt-4 break-words text-sm font-bold leading-5 <?= $nameClass ?>">
                                                    <?= e($displayName) ?>
                                                </h4>

                                                <p class="mt-2 text-xs text-[#6E7576]">

                                                    <?php if ($isStackable): ?>

                                                        Quantidade: <?= e($itemQuantity) ?>

                                                    <?php else: ?>

                                                        Level: +<?= e($details['level'] ?? 0) ?>

                                                    <?php endif; ?>

                                                </p>

                                            </div>

                                            <div class="mt-5 border border-[#DEE5E6] bg-[#F4F8F8] p-4 text-center">

                                                <p class="text-xs font-semibold uppercase text-[#6E7576]">
                                                    Valor da compra
                                                </p>

                                                <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5">

                                                    <span class="break-all text-xl font-bold tabular-nums text-[#202525]">
                                                        <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                    </span>

                                                    <span class="break-words text-xs font-bold uppercase text-[#34989D]">
                                                        <?= e($coinName) ?>
                                                    </span>

                                                </div>

                                            </div>

                                            <p class="mt-4 text-center text-xs leading-5 text-[#6E7576]">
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
                                                    class="inline-flex min-h-11 cursor-pointer items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-3 py-2 text-xs font-bold uppercase text-[#313636] transition-colors hover:bg-[#DBE4E4] hover:text-[#202525] disabled:cursor-not-allowed disabled:opacity-50">

                                                    Cancelar

                                                </button>

                                                <button type="submit"
                                                    :disabled="isSubmitting"
                                                    class="inline-flex min-h-11 cursor-pointer items-center justify-center bg-[#CA3558] px-3 py-2 text-xs font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362] disabled:cursor-not-allowed disabled:opacity-60">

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

            <div class="border border-[#D7DEDF] bg-[#FFFFFF] px-5 py-12 text-center">

                <h2 class="text-sm font-semibold uppercase text-[#3D4445]">
                    Nenhum item encontrado
                </h2>

                <p class="mt-3 text-xs leading-5 text-[#6E7576]">
                    Não há itens disponíveis no mercado com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (!empty($items) && method_exists($items, 'links')): ?>

            <div class="flex min-w-0 justify-end border-t border-[#D7DEDF] pt-5">

                <?= $items->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
