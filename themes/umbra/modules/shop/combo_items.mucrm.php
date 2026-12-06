
<div
    x-data="{
        modalOpen: false,
        detailsModalOpen: false,
        isSubmitting: false,
        itemName: '',
        buyUrl: '',
        buyPrice: '',
        selectedItem: {
            name: '',
            luck: 0,
            skill: 0,
            aditional: 0,
            level: 0,
            ancient: 0,
            subitems: []
        },
        openModal(item) {
            this.itemName = item.name;
            this.buyUrl = item.url;
            this.buyPrice = item.price;
            this.isSubmitting = false;
            this.modalOpen = true;
        },
        openDetails(item) {
            this.selectedItem = item;
            this.detailsModalOpen = true;
        }
    }"
    class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', [
            'title' => "Shopping {$category->name} / {$subCategory->name}"
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Explore os combos disponíveis e confira os equipamentos inclusos em cada pacote.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?php foreach (validation_errors() as $error): ?>

            <div class="border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-[#FF6B6B]">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-3">

                    <div class="border border-[#361e4c] bg-[#1a0e25]">

                        <div class="border-b border-[#361e4c] bg-[#20112D] px-3 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                                Subcategorias
                            </h2>

                        </div>

                        <nav class="grid grid-cols-1 gap-1.5 p-2 sm:grid-cols-2 lg:grid-cols-1">

                            <?php foreach ($category->sub_categories as $shopping): ?>

                                <?php
                                $isActive = $shopping->slug === $subCategory->slug;
                                ?>

                                <a href="<?= e(to('shoppings.combo.category.subcategory', [
                                    'category' => $category->slug,
                                    'subcategory' => $shopping->slug
                                ])) ?>"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>
                                    class="flex min-h-11 min-w-0 items-center border px-3 py-2.5 text-xs font-semibold transition-colors <?= $isActive
                                        ? 'border-[#873BEF] bg-[#200B39] text-[#873BEF]'
                                        : 'border-[#2E1940] bg-[#241432] text-[#D5C3E6] hover:border-[#873BEF] hover:bg-[#200B39] hover:text-[#873BEF]' ?>">

                                    <span class="min-w-0 truncate"
                                        title="<?= e($shopping->name) ?>">

                                        <?= e($shopping->name) ?>

                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </nav>

                    </div>

                </aside>

                <main class="min-w-0 space-y-3 lg:col-span-9">

                    <form method="GET"
                        class="grid min-w-0 grid-cols-1 gap-3 border border-[#361e4c] bg-[#1a0e25] p-3 sm:p-4 xl:grid-cols-[minmax(0,1fr)_160px_auto] xl:items-end">

                        <div class="min-w-0">

                            <label for="combo-search"
                                class="mb-2 block text-xs font-semibold uppercase text-[#9C82B2]">
                                Buscar combo
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="combo-search"
                                value="<?= e(request('search')) ?>"
                                placeholder="Nome do combo"
                                class="h-11 w-full min-w-0 border border-[#412658] bg-[#1a0e25] px-3 text-sm text-[#EFE7F7] outline-none transition-colors placeholder:text-[#715787] hover:border-[#4e2676] focus:border-[#873BEF]" />

                        </div>

                        <div class="min-w-0">

                            <label for="combo-order"
                                class="mb-2 block text-xs font-semibold uppercase text-[#9C82B2]">
                                Ordenar por
                            </label>

                            <select
                                name="order"
                                id="combo-order"
                                class="h-11 w-full min-w-0 border border-[#412658] bg-[#1a0e25] px-3 text-sm text-[#EFE7F7] outline-none transition-colors focus:border-[#873BEF]">

                                <option value="" <?= request('order') == '' ? 'selected' : '' ?>>
                                    Ordenar por preço
                                </option>

                                <option value="price_asc" <?= request('order') == 'price_asc' ? 'selected' : '' ?>>
                                    Menor preço
                                </option>

                                <option value="price_desc" <?= request('order') == 'price_desc' ? 'selected' : '' ?>>
                                    Maior preço
                                </option>

                            </select>

                        </div>

                        <button type="submit"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#6707E7] px-5 py-3 text-sm font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF] xl:w-auto">

                            Buscar

                        </button>

                    </form>

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#361e4c] bg-[#20112D] px-4 py-3">

                        <div class="min-w-0">

                            <h2 class="truncate text-sm font-semibold uppercase text-[#D5C3E6]">
                                <?= e($subCategory->name) ?>
                            </h2>

                            <p class="mt-1 text-xs text-[#9C82B2]">
                                Combos disponíveis nesta subcategoria.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#4e2676] bg-[#200B39] px-3 py-2 text-xs font-semibold text-[#873BEF]">
                            <?= e(count($items ?? [])) ?> nesta página
                        </span>

                    </div>

                    <?php if (count($items ?? []) > 0): ?>

                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">

                            <?php foreach ($items as $item): ?>

                                <?php
                                $subItemsFormatted = array_values(array_map(function ($i) {
                                    $i = (object) $i;
                                    $fenrir = \MUCRM\shared\services\vault\data\shop_item_options::fenrir_combo_item($i->proto, (int) $i->excellent);

                                    return [
                                        'name' => $fenrir['label'] ?? $i->proto->name,
                                        'image' => item_image($i->proto->image),
                                        'quantity' => $i->quantity,
                                        'excellent' => $fenrir ? 0 : $i->excellent,
                                        'stats' => $fenrir ? array_merge([$fenrir['skill']], $fenrir['stats']) : []
                                    ];
                                }, (array) $item->items));

                                $packageDetails = [
                                    'name' => $item->name,
                                    'luck' => $item->luck,
                                    'skill' => $item->skill,
                                    'aditional' => $item->aditional,
                                    'level' => $item->level,
                                    'ancient' => $item->ancient_opt,
                                    'subitems' => $subItemsFormatted
                                ];

                                $purchaseDetails = [
                                    'name' => $item->name,
                                    'price' => $item->price,
                                    'url' => to('combo.buy.item', [
                                        'category' => $category->slug,
                                        'subcategory' => $subCategory->slug,
                                        'item' => $item->id
                                    ])
                                ];

                                $jsonFlags = JSON_UNESCAPED_UNICODE
                                    | JSON_HEX_TAG
                                    | JSON_HEX_APOS
                                    | JSON_HEX_AMP
                                    | JSON_HEX_QUOT;
                                ?>

                                <article class="group flex min-w-0 flex-col border border-[#361e4c] bg-[#1a0e25] transition-colors hover:border-[#873BEF]">

                                    <div class="relative flex h-40 items-center justify-center border-b border-[#2E1940] bg-[#20112D] p-4 sm:h-44">

                                        <img
                                            src="<?= e(src('platform/combo/' . $item->image)) ?>"
                                            alt="<?= e($item->name) ?>"
                                            loading="lazy"
                                            class="max-h-full max-w-full object-contain" />

                                        <?php if ($item->ancient_opt > 0): ?>

                                            <span class="absolute left-3 top-3 border border-yellow-700/40 bg-yellow-950/80 px-2 py-1 text-xs font-bold text-[#F5C542]">
                                                Ancient
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                    <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">

                                        <div class="min-w-0">

                                            <p class="mb-2 text-xs font-semibold uppercase text-[#873BEF]">
                                                Combo do Shopping
                                            </p>

                                            <h3 class="line-clamp-2 min-h-10 break-words text-sm font-bold leading-5 text-[#EFE7F7]">
                                                <?= e($item->name) ?>
                                            </h3>

                                        </div>

                                        <div class="mt-4 flex min-w-0 flex-wrap items-center justify-between gap-2 border border-[#2E1940] bg-[#241432] px-3 py-3">

                                            <span class="text-xs font-medium text-[#9C82B2]">
                                                Preço do combo
                                            </span>

                                            <div class="inline-flex max-w-full items-center gap-1.5">

                                                <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#EFE7F7]">
                                                    <?= e($item->price) ?>
                                                </span>

                                                <span class="shrink-0 text-xs font-semibold uppercase text-[#873BEF]">
                                                    <?= e($coin['name']) ?>
                                                </span>

                                            </div>

                                        </div>

                                        <div class="mt-auto grid grid-cols-1 gap-2 pt-4">

                                            <button
                                                type="button"
                                                @click="openDetails(<?= e(json_encode($packageDetails, $jsonFlags)) ?>)"
                                                class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-4 py-2.5 text-xs font-bold uppercase text-[#D5C3E6] transition-colors hover:border-[#873BEF] hover:bg-[#200B39] hover:text-[#873BEF]">

                                                Ver conteúdo

                                            </button>

                                            <?php if (auth_check()): ?>

                                                <button
                                                    type="button"
                                                    @click="openModal(<?= e(json_encode($purchaseDetails, $jsonFlags)) ?>)"
                                                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center bg-[#6707E7] px-4 py-2.5 text-xs font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF]">

                                                    Comprar combo

                                                </button>

                                            <?php else: ?>

                                                <div class="flex min-h-10 w-full items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-3 py-2.5 text-center text-xs font-semibold text-[#9C82B2]">
                                                    Entre na sua conta para comprar
                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="border border-[#361e4c] bg-[#1a0e25] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#EFE7F7]">
                                Nenhum combo encontrado
                            </h3>

                            <p class="mt-3 text-xs leading-5 text-[#9C82B2]">
                                Não há combos disponíveis nesta subcategoria com os filtros selecionados.
                            </p>

                        </div>

                    <?php endif; ?>

                    <?php if (isset($items) && method_exists($items, 'links')): ?>

                        <div class="min-w-0 border-t border-[#361e4c] pt-4">
                            <?= $items->links() ?>
                        </div>

                    <?php endif; ?>

                </main>

            </div>

        <?php else: ?>

            <div class="border border-[#361e4c] bg-[#1a0e25] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-[#EFE7F7]">
                    Nenhum shopping disponível
                </h3>

                <p class="mt-3 text-xs leading-6 text-[#9C82B2]">
                    Ainda não existem subcategorias disponíveis. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

    <template x-teleport="body">

        <div
            x-show="detailsModalOpen"
            x-cloak
            @click.self="detailsModalOpen = false"
            @keydown.escape.window="detailsModalOpen = false"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-3 sm:p-4">

            <div
                role="dialog"
                aria-modal="true"
                aria-label="Conteúdo do combo"
                class="flex max-h-[90dvh] w-full max-w-2xl min-w-0 flex-col overflow-hidden border border-[#361e4c] bg-[#1a0e25] text-[#D5C3E6] shadow-2xl">

                <div class="flex items-start justify-between gap-3 border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                    <div class="min-w-0">

                        <p class="text-xs font-semibold uppercase text-[#873BEF]">
                            Conteúdo do combo
                        </p>

                        <h3
                            class="mt-2 break-words text-base font-bold text-[#EFE7F7]"
                            x-text="selectedItem.name">
                        </h3>

                    </div>

                    <button
                        type="button"
                        @click="detailsModalOpen = false"
                        class="min-h-9 shrink-0 cursor-pointer border border-[#361e4c] bg-[#1a0e25] px-3 py-2 text-xs font-semibold text-[#D5C3E6] transition-colors hover:border-[#873BEF] hover:text-[#EFE7F7]">
                        Fechar
                    </button>

                </div>

                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-3 sm:p-5">

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                        <div class="min-w-0 border border-[#2E1940] bg-[#241432] p-3">

                            <p class="text-xs font-semibold text-[#9C82B2]">
                                Level
                            </p>

                            <p
                                class="mt-2 text-base font-bold text-[#873BEF]"
                                x-text="'+' + selectedItem.level">
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#2E1940] bg-[#241432] p-3">

                            <p class="text-xs font-semibold text-[#9C82B2]">
                                Luck
                            </p>

                            <p
                                class="mt-2 text-sm font-bold"
                                :class="selectedItem.luck == 1 ? 'text-[#873BEF]' : 'text-[#9C82B2]'"
                                x-text="selectedItem.luck == 1 ? 'Sim' : 'Não'">
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#2E1940] bg-[#241432] p-3">

                            <p class="text-xs font-semibold text-[#9C82B2]">
                                Skill
                            </p>

                            <p
                                class="mt-2 text-sm font-bold"
                                :class="selectedItem.skill == 1 ? 'text-[#873BEF]' : 'text-[#9C82B2]'"
                                x-text="selectedItem.skill == 1 ? 'Sim' : 'Não'">
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#2E1940] bg-[#241432] p-3">

                            <p class="text-xs font-semibold text-[#9C82B2]">
                                Adicional
                            </p>

                            <p
                                class="mt-2 text-base font-bold text-[#873BEF]"
                                x-text="'+' + (selectedItem.aditional || 0)">
                            </p>

                        </div>

                    </div>

                    <div x-show="Number(selectedItem.ancient) > 0"
                        x-cloak
                        class="border border-yellow-800/40 bg-yellow-950/20 px-3 py-3">

                        <span class="text-xs font-bold text-[#F5C542]">
                            Ancient ativado
                        </span>

                    </div>

                    <div>

                        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">

                            <h4 class="text-sm font-bold uppercase text-[#EFE7F7]">
                                Itens inclusos
                            </h4>

                            <span class="border border-[#4e2676] bg-[#200B39] px-2 py-1 text-xs font-semibold text-[#873BEF]"
                                x-text="selectedItem.subitems.length + ' itens'">
                            </span>

                        </div>

                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                            <template x-for="(subitem, index) in selectedItem.subitems" :key="index">

                                <div class="flex min-w-0 items-center gap-3 border border-[#2E1940] bg-[#241432] p-3">

                                    <div class="flex size-14 shrink-0 items-center justify-center border border-[#2E1940] bg-[#20112D] p-2">

                                        <img
                                            :src="subitem.image"
                                            :alt="subitem.name"
                                            class="max-h-full max-w-full object-contain" />

                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <p
                                            class="break-words text-xs font-bold leading-5 text-[#EFE7F7]"
                                            x-text="subitem.name">
                                        </p>

                                        <p
                                            x-show="subitem.excellent == 1"
                                            class="mt-1 text-xs font-semibold text-[#873BEF]">
                                            Excellent
                                        </p>

                                        <template x-for="(stat, statIndex) in subitem.stats" :key="statIndex">
                                            <p class="mt-1 text-xs leading-5 text-[#873BEF]" x-text="stat"></p>
                                        </template>

                                        <p class="mt-1 text-xs font-medium text-[#9C82B2]">
                                            Quantidade:
                                            <span
                                                class="font-bold text-[#873BEF]"
                                                x-text="subitem.quantity">
                                            </span>
                                        </p>

                                    </div>

                                </div>

                            </template>

                        </div>

                    </div>

                </div>

                <div class="flex justify-end border-t border-[#361e4c] bg-[#20112D] p-3 sm:p-4">

                    <button
                        type="button"
                        @click="detailsModalOpen = false"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-5 py-2.5 text-xs font-bold uppercase text-[#D5C3E6] transition-colors hover:border-[#873BEF] hover:text-[#EFE7F7]">

                        Fechar detalhes

                    </button>

                </div>

            </div>

        </div>

    </template>

    <?php if (auth_check()): ?>

        <template x-teleport="body">

            <div
                x-show="modalOpen"
                x-cloak
                @click.self="modalOpen = false"
                @keydown.escape.window="modalOpen = false"
                class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-3 sm:p-4">

                <div
                    role="dialog"
                    aria-modal="true"
                    aria-label="Confirmar compra"
                    class="max-h-[90dvh] w-full max-w-md min-w-0 overflow-y-auto border border-[#361e4c] bg-[#1a0e25] text-[#D5C3E6] shadow-2xl">

                    <div class="border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                        <h3 class="text-sm font-bold uppercase text-[#EFE7F7]">
                            Confirmar compra
                        </h3>

                        <p class="mt-2 text-xs text-[#9C82B2]">
                            Confira o combo antes de continuar.
                        </p>

                    </div>

                    <div class="space-y-4 p-4">

                        <div class="border border-[#2E1940] bg-[#241432] p-4">

                            <p class="text-xs font-medium text-[#9C82B2]">
                                Combo selecionado
                            </p>

                            <h4
                                class="mt-2 break-words text-sm font-bold text-[#EFE7F7]"
                                x-text="itemName">
                            </h4>

                            <div class="mt-4 border-t border-[#2E1940] pt-3">

                                <p class="text-xs font-medium text-[#9C82B2]">
                                    Valor da compra
                                </p>

                                <div class="mt-2 flex flex-wrap items-center gap-1.5">

                                    <span class="break-all text-lg font-bold tabular-nums text-[#EFE7F7]"
                                        x-text="buyPrice">
                                    </span>

                                    <span class="text-xs font-semibold uppercase text-[#873BEF]">
                                        <?= e($coin['name']) ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                        <p class="text-xs leading-6 text-[#9C82B2]">
                            Deseja realmente adquirir este combo? Confirme para continuar com a compra.
                        </p>

                        <form
                            :action="buyUrl"
                            method="POST"
                            @submit="isSubmitting = true"
                            class="grid grid-cols-2 gap-2">

                            <?= csrf() ?>

                            <button
                                type="button"
                                @click="modalOpen = false"
                                :disabled="isSubmitting"
                                class="inline-flex min-h-11 cursor-pointer items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-3 py-2 text-xs font-bold uppercase text-[#D5C3E6] transition-colors hover:bg-[#341c4a] hover:text-[#EFE7F7] disabled:cursor-not-allowed disabled:opacity-50">

                                Cancelar

                            </button>

                            <button
                                type="submit"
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

</div>
