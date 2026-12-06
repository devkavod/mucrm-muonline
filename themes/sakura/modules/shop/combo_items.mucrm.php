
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
    class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <?= view('_components.web.title', [
            'title' => "Shopping {$category->name} / {$subCategory->name}"
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Explore os combos disponíveis e confira os equipamentos inclusos em cada pacote.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?php foreach (validation_errors() as $error): ?>

            <div class="border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-[#D14B66]">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-3">

                    <div class="border border-[#D7DEDF] bg-[#FFFFFF]">

                        <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-3 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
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
                                        ? 'border-[#34989D] bg-[#EFF4F5] text-[#34989D]'
                                        : 'border-[#DEE5E6] bg-[#EFF3F3] text-[#313636] hover:border-[#34989D] hover:bg-[#EFF4F5] hover:text-[#34989D]' ?>">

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
                        class="grid min-w-0 grid-cols-1 gap-3 border border-[#D7DEDF] bg-[#FFFFFF] p-3 sm:p-4 xl:grid-cols-[minmax(0,1fr)_160px_auto] xl:items-end">

                        <div class="min-w-0">

                            <label for="combo-search"
                                class="mb-2 block text-xs font-semibold uppercase text-[#6E7576]">
                                Buscar combo
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="combo-search"
                                value="<?= e(request('search')) ?>"
                                placeholder="Nome do combo"
                                class="h-11 w-full min-w-0 border border-[#C8D0D1] bg-[#FFFFFF] px-3 text-sm text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] hover:border-[#B5C0C1] focus:border-[#34989D]" />

                        </div>

                        <div class="min-w-0">

                            <label for="combo-order"
                                class="mb-2 block text-xs font-semibold uppercase text-[#6E7576]">
                                Ordenar por
                            </label>

                            <select
                                name="order"
                                id="combo-order"
                                class="h-11 w-full min-w-0 border border-[#C8D0D1] bg-[#FFFFFF] px-3 text-sm text-[#202525] outline-none transition-colors focus:border-[#34989D]">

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
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#CA3558] px-5 py-3 text-sm font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362] xl:w-auto">

                            Buscar

                        </button>

                    </form>

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                        <div class="min-w-0">

                            <h2 class="truncate text-sm font-semibold uppercase text-[#313636]">
                                <?= e($subCategory->name) ?>
                            </h2>

                            <p class="mt-1 text-xs text-[#6E7576]">
                                Combos disponíveis nesta subcategoria.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2 text-xs font-semibold text-[#34989D]">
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

                                <article class="group flex min-w-0 flex-col border border-[#D1D9DA] bg-[#FFFFFF] transition-colors hover:border-[#34989D]">

                                    <div class="relative flex h-40 items-center justify-center border-b border-[#DEE5E6] bg-[#F4F8F8] p-4 sm:h-44">

                                        <img
                                            src="<?= e(src('platform/combo/' . $item->image)) ?>"
                                            alt="<?= e($item->name) ?>"
                                            loading="lazy"
                                            class="max-h-full max-w-full object-contain" />

                                        <?php if ($item->ancient_opt > 0): ?>

                                            <span class="absolute left-3 top-3 border border-yellow-700/40 bg-yellow-950/80 px-2 py-1 text-xs font-bold text-[#CF3055]">
                                                Ancient
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                    <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">

                                        <div class="min-w-0">

                                            <p class="mb-2 text-xs font-semibold uppercase text-[#34989D]">
                                                Combo do Shopping
                                            </p>

                                            <h3 class="line-clamp-2 min-h-10 break-words text-sm font-bold leading-5 text-[#202525]">
                                                <?= e($item->name) ?>
                                            </h3>

                                        </div>

                                        <div class="mt-4 flex min-w-0 flex-wrap items-center justify-between gap-2 border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3">

                                            <span class="text-xs font-medium text-[#6E7576]">
                                                Preço do combo
                                            </span>

                                            <div class="inline-flex max-w-full items-center gap-1.5">

                                                <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#202525]">
                                                    <?= e($item->price) ?>
                                                </span>

                                                <span class="shrink-0 text-xs font-semibold uppercase text-[#34989D]">
                                                    <?= e($coin['name']) ?>
                                                </span>

                                            </div>

                                        </div>

                                        <div class="mt-auto grid grid-cols-1 gap-2 pt-4">

                                            <button
                                                type="button"
                                                @click="openDetails(<?= e(json_encode($packageDetails, $jsonFlags)) ?>)"
                                                class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-4 py-2.5 text-xs font-bold uppercase text-[#313636] transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] hover:text-[#34989D]">

                                                Ver conteúdo

                                            </button>

                                            <?php if (auth_check()): ?>

                                                <button
                                                    type="button"
                                                    @click="openModal(<?= e(json_encode($purchaseDetails, $jsonFlags)) ?>)"
                                                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center bg-[#CA3558] px-4 py-2.5 text-xs font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362]">

                                                    Comprar combo

                                                </button>

                                            <?php else: ?>

                                                <div class="flex min-h-10 w-full items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-3 py-2.5 text-center text-xs font-semibold text-[#6E7576]">
                                                    Entre na sua conta para comprar
                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="border border-[#D7DEDF] bg-[#FFFFFF] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#202525]">
                                Nenhum combo encontrado
                            </h3>

                            <p class="mt-3 text-xs leading-5 text-[#6E7576]">
                                Não há combos disponíveis nesta subcategoria com os filtros selecionados.
                            </p>

                        </div>

                    <?php endif; ?>

                    <?php if (isset($items) && method_exists($items, 'links')): ?>

                        <div class="min-w-0 border-t border-[#D7DEDF] pt-4">
                            <?= $items->links() ?>
                        </div>

                    <?php endif; ?>

                </main>

            </div>

        <?php else: ?>

            <div class="border border-[#D7DEDF] bg-[#FFFFFF] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-[#202525]">
                    Nenhum shopping disponível
                </h3>

                <p class="mt-3 text-xs leading-6 text-[#6E7576]">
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
                class="flex max-h-[90dvh] w-full max-w-2xl min-w-0 flex-col overflow-hidden border border-[#D7DEDF] bg-[#FFFFFF] text-[#313636] shadow-2xl">

                <div class="flex items-start justify-between gap-3 border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                    <div class="min-w-0">

                        <p class="text-xs font-semibold uppercase text-[#34989D]">
                            Conteúdo do combo
                        </p>

                        <h3
                            class="mt-2 break-words text-base font-bold text-[#202525]"
                            x-text="selectedItem.name">
                        </h3>

                    </div>

                    <button
                        type="button"
                        @click="detailsModalOpen = false"
                        class="min-h-9 shrink-0 cursor-pointer border border-[#D7DEDF] bg-[#FFFFFF] px-3 py-2 text-xs font-semibold text-[#313636] transition-colors hover:border-[#34989D] hover:text-[#202525]">
                        Fechar
                    </button>

                </div>

                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-3 sm:p-5">

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3">

                            <p class="text-xs font-semibold text-[#6E7576]">
                                Level
                            </p>

                            <p
                                class="mt-2 text-base font-bold text-[#34989D]"
                                x-text="'+' + selectedItem.level">
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3">

                            <p class="text-xs font-semibold text-[#6E7576]">
                                Luck
                            </p>

                            <p
                                class="mt-2 text-sm font-bold"
                                :class="selectedItem.luck == 1 ? 'text-[#34989D]' : 'text-[#6E7576]'"
                                x-text="selectedItem.luck == 1 ? 'Sim' : 'Não'">
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3">

                            <p class="text-xs font-semibold text-[#6E7576]">
                                Skill
                            </p>

                            <p
                                class="mt-2 text-sm font-bold"
                                :class="selectedItem.skill == 1 ? 'text-[#34989D]' : 'text-[#6E7576]'"
                                x-text="selectedItem.skill == 1 ? 'Sim' : 'Não'">
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3">

                            <p class="text-xs font-semibold text-[#6E7576]">
                                Adicional
                            </p>

                            <p
                                class="mt-2 text-base font-bold text-[#34989D]"
                                x-text="'+' + (selectedItem.aditional || 0)">
                            </p>

                        </div>

                    </div>

                    <div x-show="Number(selectedItem.ancient) > 0"
                        x-cloak
                        class="border border-yellow-800/40 bg-yellow-950/20 px-3 py-3">

                        <span class="text-xs font-bold text-[#CF3055]">
                            Ancient ativado
                        </span>

                    </div>

                    <div>

                        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">

                            <h4 class="text-sm font-bold uppercase text-[#202525]">
                                Itens inclusos
                            </h4>

                            <span class="border border-[#D4DCDD] bg-[#EFF4F5] px-2 py-1 text-xs font-semibold text-[#34989D]"
                                x-text="selectedItem.subitems.length + ' itens'">
                            </span>

                        </div>

                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

                            <template x-for="(subitem, index) in selectedItem.subitems" :key="index">

                                <div class="flex min-w-0 items-center gap-3 border border-[#DEE5E6] bg-[#EFF3F3] p-3">

                                    <div class="flex size-14 shrink-0 items-center justify-center border border-[#DEE5E6] bg-[#F4F8F8] p-2">

                                        <img
                                            :src="subitem.image"
                                            :alt="subitem.name"
                                            class="max-h-full max-w-full object-contain" />

                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <p
                                            class="break-words text-xs font-bold leading-5 text-[#202525]"
                                            x-text="subitem.name">
                                        </p>

                                        <p
                                            x-show="subitem.excellent == 1"
                                            class="mt-1 text-xs font-semibold text-[#34989D]">
                                            Excellent
                                        </p>

                                        <template x-for="(stat, statIndex) in subitem.stats" :key="statIndex">
                                            <p class="mt-1 text-xs leading-5 text-[#34989D]" x-text="stat"></p>
                                        </template>

                                        <p class="mt-1 text-xs font-medium text-[#6E7576]">
                                            Quantidade:
                                            <span
                                                class="font-bold text-[#34989D]"
                                                x-text="subitem.quantity">
                                            </span>
                                        </p>

                                    </div>

                                </div>

                            </template>

                        </div>

                    </div>

                </div>

                <div class="flex justify-end border-t border-[#D7DEDF] bg-[#F4F8F8] p-3 sm:p-4">

                    <button
                        type="button"
                        @click="detailsModalOpen = false"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-5 py-2.5 text-xs font-bold uppercase text-[#313636] transition-colors hover:border-[#34989D] hover:text-[#202525]">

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
                    class="max-h-[90dvh] w-full max-w-md min-w-0 overflow-y-auto border border-[#D7DEDF] bg-[#FFFFFF] text-[#313636] shadow-2xl">

                    <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                        <h3 class="text-sm font-bold uppercase text-[#202525]">
                            Confirmar compra
                        </h3>

                        <p class="mt-2 text-xs text-[#6E7576]">
                            Confira o combo antes de continuar.
                        </p>

                    </div>

                    <div class="space-y-4 p-4">

                        <div class="border border-[#DEE5E6] bg-[#EFF3F3] p-4">

                            <p class="text-xs font-medium text-[#6E7576]">
                                Combo selecionado
                            </p>

                            <h4
                                class="mt-2 break-words text-sm font-bold text-[#202525]"
                                x-text="itemName">
                            </h4>

                            <div class="mt-4 border-t border-[#DEE5E6] pt-3">

                                <p class="text-xs font-medium text-[#6E7576]">
                                    Valor da compra
                                </p>

                                <div class="mt-2 flex flex-wrap items-center gap-1.5">

                                    <span class="break-all text-lg font-bold tabular-nums text-[#202525]"
                                        x-text="buyPrice">
                                    </span>

                                    <span class="text-xs font-semibold uppercase text-[#34989D]">
                                        <?= e($coin['name']) ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                        <p class="text-xs leading-6 text-[#6E7576]">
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
                                class="inline-flex min-h-11 cursor-pointer items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-3 py-2 text-xs font-bold uppercase text-[#313636] transition-colors hover:bg-[#DBE4E4] hover:text-[#202525] disabled:cursor-not-allowed disabled:opacity-50">

                                Cancelar

                            </button>

                            <button
                                type="submit"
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

</div>
