
<?php
$coinName = $coin['name'] ?? 'Moedas';
?>

<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <?= module('market.item.tooltip-loader') ?>

    <div class="border border-[#263244] bg-[#161D28] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[#8A97AA]">
            Mercado de Itens
        </h1>

        <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
            Explore os itens disponíveis e encontre equipamentos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="grid grid-cols-1 gap-3 border border-[#263244] bg-[#121821] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-4 lg:items-end">

            <div class="min-w-0">

                <label for="market-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#8A97AA]">
                    Buscar item
                </label>

                <input
                    type="text"
                    name="search"
                    id="market-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Nome do item"
                    class="h-11 w-full min-w-0 border border-[#2E3B50] bg-[#0B1017] px-3 text-sm text-[#E8EEF6] outline-none transition-colors placeholder:text-[#5F6C7F] hover:border-[#335069] focus:border-[#38D3F2]" />

            </div>

            <div class="min-w-0">

                <label for="market-section"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#8A97AA]">
                    Categoria
                </label>

                <select
                    name="section"
                    id="market-section"
                    class="h-11 w-full min-w-0 border border-[#2E3B50] bg-[#0B1017] px-3 text-sm text-[#E8EEF6] outline-none transition-colors focus:border-[#38D3F2]">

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
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#8A97AA]">
                    Ordenar por
                </label>

                <select
                    name="order"
                    id="market-order"
                    class="h-11 w-full min-w-0 border border-[#2E3B50] bg-[#0B1017] px-3 text-sm text-[#E8EEF6] outline-none transition-colors focus:border-[#38D3F2]">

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
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#16B4D8] px-4 py-3 text-sm font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA] active:bg-[#0E7FA0]">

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
                            'black' => 'text-[#BAC6D5]',
                            'stone' => 'text-[#7F8C9F]',
                            default => 'text-[#FF6B6B]',
                        }
                        : ($isAncient
                            ? 'text-[#F5C542]'
                            : ($isExcellent ? 'text-[#7F8C9F]' : 'text-[#E8EEF6]'));

                    $cardBorder = match (true) {
                        $isFenrir => 'border-orange-500/40 hover:border-orange-400',
                        $isAncient => 'border-yellow-500/40 hover:border-yellow-400',
                        $isExcellent => 'border-stone-500/40 hover:border-stone-400',
                        default => 'border-[#263244] hover:border-[#38D3F2]',
                    };

                    $itemBorder = match (true) {
                        $isFenrir => 'border-orange-500/40',
                        $isAncient => 'border-yellow-500/40',
                        $isExcellent => 'border-stone-500/40',
                        default => 'border-[#202B3A]',
                    };

                    $tooltipBorder = match (true) {
                        $isFenrir => 'border-orange-500/50',
                        $isAncient => 'border-yellow-500/50',
                        $isExcellent => 'border-stone-500/50',
                        default => 'border-[#38D3F2]',
                    };
                    ?>

                    <article x-data="{ ...marketItemTooltip(), showConfirmModal: false, isSubmitting: false }"
                        class="group flex min-w-0 flex-col border bg-[#141B25] transition-colors duration-200 hover:bg-[#1E2836] <?= $cardBorder ?>">

                        <div class="flex min-w-0 flex-1 flex-col items-center p-2.5 text-center sm:p-3">

                            <div class="relative mb-3 flex size-24 shrink-0 cursor-help items-center justify-center border bg-[#161D28] p-2 <?= $itemBorder ?>"
                                @mouseenter="showItemTooltip()"
                                @mouseleave="showTooltip = false"
                                @mousemove="updatePos($event)">

                                <img
                                    src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($displayName) ?>"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                    <span class="absolute -right-2 -top-2 flex min-h-6 min-w-6 items-center justify-center border border-[#335069] bg-[#16B4D8] px-1.5 text-xs font-bold tabular-nums text-[#06222C]">
                                        x<?= e($itemQuantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <h2 class="line-clamp-2 min-h-10 w-full break-words text-xs font-bold leading-5 <?= $nameClass ?>"
                                title="<?= e($displayName) ?>">
                                <?= e($displayName) ?>
                            </h2>

                            <span class="mt-2 inline-flex max-w-full items-center justify-center border border-[#202B3A] bg-[#121821] px-2 py-1 text-center text-xs font-medium text-[#8A97AA]">

                                <span class="truncate">
                                    <?= e($categories[$item->proto->section] ?? 'Outro') ?>
                                </span>

                            </span>

                            <?php if (!$isStackable && !empty($item->tooltip_html)): ?>

                                <details class="mt-3 w-full min-w-0 border border-[#202B3A] bg-[#161D28] text-left lg:hidden">

                                    <summary class="cursor-pointer px-2 py-2 text-center text-xs font-semibold text-[#38D3F2]">
                                        Detalhes do item
                                    </summary>

                                    <div class="min-w-0 break-words border-t border-[#202B3A] px-2 py-3 text-center text-xs leading-5 text-[#BAC6D5]">
                                        <?= $item->tooltip_html ?>
                                    </div>

                                </details>

                            <?php endif; ?>

                        </div>

                        <div class="mt-auto border-t border-[#202B3A] bg-[#121821] p-2.5">

                            <div class="mb-3 flex min-w-0 flex-wrap items-center justify-center gap-x-1.5 gap-y-1">

                                <span class="min-w-0 break-all text-sm font-bold tabular-nums text-[#E8EEF6]">
                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                </span>

                                <span class="min-w-0 break-words text-xs font-semibold uppercase text-[#38D3F2]">
                                    <?= e($coinName) ?>
                                </span>

                            </div>

                            <?php if (auth_check()): ?>

                                <button type="button"
                                    @click="showConfirmModal = true; showTooltip = false"
                                    :aria-expanded="showConfirmModal.toString()"
                                    class="flex min-h-10 w-full cursor-pointer items-center justify-center bg-[#16B4D8] px-3 py-2.5 text-xs font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA]">

                                    Comprar

                                </button>

                            <?php else: ?>

                                <div class="flex min-h-10 w-full items-center justify-center border border-[#263244] bg-[#121821] px-2 py-2 text-center text-xs font-semibold text-[#8A97AA]">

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
                                x-ref="tooltip" class="sr-tooltip pointer-events-none fixed z-50 w-64 max-w-[calc(100vw-24px)] border bg-[#161D28] p-4 text-[#BAC6D5] shadow-2xl shadow-black/80 <?= $tooltipBorder ?>">

                                <div class="mb-3 flex flex-col items-center border-b border-[#202B3A] pb-3 text-center">

                                    <div class="flex size-20 items-center justify-center border bg-[#19212D] p-2 <?= $itemBorder ?>">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($displayName) ?>"
                                            class="max-h-full max-w-full object-contain" />

                                    </div>

                                    <h3 class="mt-3 text-xs font-bold leading-5 <?= $nameClass ?>">
                                        <?= e($displayName) ?>
                                    </h3>

                                    <p class="mt-2 text-xs font-medium text-[#8A97AA]">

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
                                        class="w-full max-w-sm min-w-0 overflow-y-auto border border-[#263244] bg-[#121821] shadow-2xl shadow-black/80"
                                        style="max-height: calc(100dvh - 24px);">

                                        <div class="flex items-center justify-between gap-3 border-b border-[#263244] bg-[#161D28] px-4 py-3">

                                            <div class="min-w-0">

                                                <h3 class="text-sm font-bold uppercase tracking-wide text-[#8A97AA]">
                                                    Confirmar compra
                                                </h3>

                                                <p class="mt-1 text-xs leading-5 text-[#7F8C9F]">
                                                    Confira os dados antes de continuar.
                                                </p>

                                            </div>

                                            <button type="button"
                                                @click="showConfirmModal = false"
                                                class="min-h-9 shrink-0 cursor-pointer border border-[#263244] bg-[#19212D] px-3 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:text-[#E8EEF6]">

                                                Fechar

                                            </button>

                                        </div>

                                        <div class="p-4 sm:p-5">

                                            <div class="flex flex-col items-center text-center">

                                                <div class="flex size-24 items-center justify-center border bg-[#161D28] p-3 <?= $itemBorder ?>">

                                                    <img
                                                        src="<?= e(item_image($item->proto->image)) ?>"
                                                        alt="<?= e($displayName) ?>"
                                                        class="max-h-full max-w-full object-contain" />

                                                </div>

                                                <h4 class="mt-4 break-words text-sm font-bold leading-5 <?= $nameClass ?>">
                                                    <?= e($displayName) ?>
                                                </h4>

                                                <p class="mt-2 text-xs text-[#8A97AA]">

                                                    <?php if ($isStackable): ?>

                                                        Quantidade: <?= e($itemQuantity) ?>

                                                    <?php else: ?>

                                                        Level: +<?= e($details['level'] ?? 0) ?>

                                                    <?php endif; ?>

                                                </p>

                                            </div>

                                            <div class="mt-5 border border-[#202B3A] bg-[#161D28] p-4 text-center">

                                                <p class="text-xs font-semibold uppercase text-[#8A97AA]">
                                                    Valor da compra
                                                </p>

                                                <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5">

                                                    <span class="break-all text-xl font-bold tabular-nums text-[#E8EEF6]">
                                                        <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                    </span>

                                                    <span class="break-words text-xs font-bold uppercase text-[#38D3F2]">
                                                        <?= e($coinName) ?>
                                                    </span>

                                                </div>

                                            </div>

                                            <p class="mt-4 text-center text-xs leading-5 text-[#8A97AA]">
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
                                                    class="inline-flex min-h-11 cursor-pointer items-center justify-center border border-[#263244] bg-[#121821] px-3 py-2 text-xs font-bold uppercase text-[#C9D3E0] transition-colors hover:bg-[#243042] hover:text-[#E8EEF6] disabled:cursor-not-allowed disabled:opacity-50">

                                                    Cancelar

                                                </button>

                                                <button type="submit"
                                                    :disabled="isSubmitting"
                                                    class="inline-flex min-h-11 cursor-pointer items-center justify-center bg-[#16B4D8] px-3 py-2 text-xs font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA] disabled:cursor-not-allowed disabled:opacity-60">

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

            <div class="border border-[#263244] bg-[#121821] px-5 py-12 text-center">

                <h2 class="text-sm font-semibold uppercase text-[#BAC6D5]">
                    Nenhum item encontrado
                </h2>

                <p class="mt-3 text-xs leading-5 text-[#8A97AA]">
                    Não há itens disponíveis no mercado com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (!empty($items) && method_exists($items, 'links')): ?>

            <div class="flex min-w-0 justify-end border-t border-[#263244] pt-5">

                <?= $items->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
