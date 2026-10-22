
<?php
$coinName = $coin['name'] ?? 'Moedas';
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <?= module('market.item.tooltip-loader') ?>

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Mercado de Itens']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Explore os itens disponíveis e encontre equipamentos para seu personagem.
        </p>

    </div>

    <div class="space-y-5 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="grid grid-cols-1 gap-3 rounded-lg border border-white/10 bg-[#1C1D21] p-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">

            <div class="min-w-0">

                <label for="market-search"
                    class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                    Buscar item
                </label>

                <input type="text"
                    name="search"
                    id="market-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Nome do item"
                    class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] focus:border-[#C49B6B]" />

            </div>

            <div class="min-w-0">

                <label for="market-section"
                    class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                    Categoria
                </label>

                <select name="section"
                    id="market-section"
                    class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors focus:border-[#C49B6B]">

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
                    class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                    Ordenar por
                </label>

                <select name="order"
                    id="market-order"
                    class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors focus:border-[#C49B6B]">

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
                class="inline-flex h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D]">
                Buscar
            </button>

        </form>

        <?php if (!empty($items) && count($items) > 0): ?>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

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
                            'golden' => 'text-yellow-400',
                            'black' => 'text-zinc-300',
                            'stone' => 'text-stone-400',
                            default => 'text-red-400',
                        }
                        : ($isAncient
                            ? 'text-yellow-400'
                            : ($isExcellent ? 'text-stone-400' : 'text-[#ECE8E2]'));

                    $cardBorder = $isFenrir
                        ? 'border-orange-900/50 hover:border-orange-600/60'
                        : ($isAncient
                            ? 'border-yellow-900/50 hover:border-yellow-600/60'
                            : ($isExcellent
                                ? 'border-stone-900/50 hover:border-stone-600/60'
                                : 'border-white/10 hover:border-[#806348]'));

                    $itemBorder = $isFenrir
                        ? 'border-orange-800/40'
                        : ($isAncient
                            ? 'border-yellow-800/40'
                            : ($isExcellent
                                ? 'border-stone-800/40'
                                : 'border-white/10'));

                    $tooltipBorder = $isFenrir
                        ? 'border-orange-600/50'
                        : ($isAncient
                            ? 'border-yellow-600/50'
                            : ($isExcellent
                                ? 'border-stone-600/50'
                                : 'border-[#71583C]'));
                    ?>

                    <article x-data="{ ...marketItemTooltip(), showConfirmModal: false }"
                        class="group flex min-w-0 flex-col overflow-hidden rounded-lg border bg-[#1C1D21] p-3 transition-colors duration-200 <?= $cardBorder ?>">

                        <div class="flex min-w-0 flex-1 flex-col items-center">

                            <div class="mb-3 flex w-full items-center justify-center">

                                <div class="relative flex size-24 cursor-help items-center justify-center rounded-lg border bg-[#141518] p-2 <?= $itemBorder ?>"
                                    @mouseenter="showItemTooltip()"
                                    @mouseleave="showTooltip = false"
                                    @mousemove="updatePos($event)">

                                    <img src="<?= e(item_image($item->proto->image)) ?>"
                                        alt="<?= e($displayName) ?>"
                                        class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                    <?php if ($isStackable && $itemQuantity > 1): ?>

                                        <span class="absolute -right-2 -top-2 flex min-h-6 min-w-6 items-center justify-center rounded-md border border-[#9A784C] bg-[#C49B6B] px-1.5 text-xs font-bold tabular-nums text-[#171411]">
                                            x<?= e($itemQuantity) ?>
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <h2 class="line-clamp-2 min-h-10 w-full text-center text-xs font-bold leading-5 <?= $nameClass ?>"
                                title="<?= e($displayName) ?>">
                                <?= e($displayName) ?>
                            </h2>

                            <span class="mt-2 inline-flex max-w-full items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-2 py-1 text-center text-xs font-medium text-[#A7A2A0]">

                                <span class="truncate">
                                    <?= e($categories[$item->proto->section] ?? 'Outro') ?>
                                </span>

                            </span>

                        </div>

                        <div class="mt-4 border-t border-white/10 pt-3">

                            <div class="mb-3 text-center">

                                <p class="truncate text-sm font-bold tabular-nums text-[#E8C294]">
                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                </p>

                                <p class="mt-1 truncate text-xs font-medium text-[#A9A09A]">
                                    <?= e($coinName) ?>
                                </p>

                            </div>

                            <?php if (auth_check()): ?>

                                <button type="button"
                                    @click="showConfirmModal = true; showTooltip = false"
                                    class="flex min-h-9 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-3 py-2 text-xs font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D]">

                                    Comprar

                                </button>

                            <?php else: ?>

                                <div class="flex min-h-9 w-full items-center justify-center rounded-md border border-white/10 bg-[#292A2F] px-2 py-2 text-center text-xs font-semibold text-[#969196]">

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
                                class="pointer-events-none fixed z-50 w-64 rounded-lg border bg-[#151619] p-4 text-sm shadow-2xl <?= $tooltipBorder ?>">

                                <div class="mb-3 flex flex-col items-center border-b border-white/10 pb-3 text-center">

                                    <div class="flex size-20 items-center justify-center rounded-md border bg-[#202125] p-2 <?= $itemBorder ?>">

                                        <img src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($displayName) ?>"
                                            class="max-h-full max-w-full object-contain" />

                                    </div>

                                    <h3 class="mt-3 text-xs font-bold leading-5 <?= $nameClass ?>">
                                        <?= e($displayName) ?>
                                    </h3>

                                    <p class="mt-1.5 text-xs font-medium text-[#A7A2A0]">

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

                        <template x-teleport="body">

                            <div x-show="showConfirmModal"
                                x-cloak
                                @click.self="showConfirmModal = false"
                                @keydown.escape.window="showConfirmModal = false"
                                class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 p-4">

                                <div role="dialog"
                                    aria-modal="true"
                                    aria-label="Confirmar compra"
                                    class="w-full max-w-sm overflow-hidden rounded-xl border border-[#806348] bg-[#1C1D21] shadow-2xl">

                                    <div class="border-b border-white/10 bg-[#222327] px-5 py-4 text-center">

                                        <h3 class="text-base font-bold text-[#F0ECE7]">
                                            Confirmar compra
                                        </h3>

                                        <p class="mt-1 text-xs text-[#969398]">
                                            Confira os dados do item antes de continuar.
                                        </p>

                                    </div>

                                    <div class="p-5">

                                        <div class="mb-4 flex justify-center">

                                            <div class="flex size-24 items-center justify-center rounded-lg border bg-[#141518] p-3 <?= $itemBorder ?>">

                                                <img src="<?= e(item_image($item->proto->image)) ?>"
                                                    alt="<?= e($displayName) ?>"
                                                    class="max-h-full max-w-full object-contain" />

                                            </div>

                                        </div>

                                        <h4 class="text-center text-sm font-bold leading-5 <?= $nameClass ?>">
                                            <?= e($displayName) ?>
                                        </h4>

                                        <?php if ($isStackable): ?>

                                            <p class="mt-2 text-center text-xs text-[#AAA4A0]">
                                                Quantidade: <?= e($itemQuantity) ?>
                                            </p>

                                        <?php endif; ?>

                                        <div class="mt-5 rounded-lg border border-white/10 bg-[#151619] p-4 text-center">

                                            <p class="text-xs font-medium text-[#969196]">
                                                Valor da compra
                                            </p>

                                            <p class="mt-2 text-xl font-bold tabular-nums text-[#E8C294]">
                                                <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                            </p>

                                            <p class="mt-1 text-xs font-semibold text-[#B9A48A]">
                                                <?= e($coinName) ?>
                                            </p>

                                        </div>

                                        <p class="mt-4 text-center text-xs leading-5 text-[#A9A3A0]">
                                            Deseja realmente comprar este item?
                                            Confirme para continuar com a operação.
                                        </p>

                                        <form action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>"
                                            method="POST"
                                            class="mt-5 grid grid-cols-2 gap-2">

                                            <?= csrf() ?>

                                            <button type="button"
                                                @click="showConfirmModal = false"
                                                class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md border border-white/10 bg-[#2B2C31] px-3 text-xs font-bold text-[#D0CBC8] transition-colors hover:border-white/20 hover:bg-[#35363B]">

                                                Cancelar

                                            </button>

                                            <button type="submit"
                                                class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-3 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D]">

                                                Confirmar

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </template>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhum item encontrado
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Não há itens disponíveis no mercado com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (!empty($items) && method_exists($items, 'links')): ?>

            <div class="flex justify-end border-t border-white/10 pt-5">
                <?= $items->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
