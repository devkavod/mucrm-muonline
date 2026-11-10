
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <?= view('_components.web.title', [
            'title' => "Shopping {$category->name} / {$subCategory->name}"
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Explore os equipamentos disponíveis e personalize seus itens no Shopping.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?php foreach (validation_errors() as $error): ?>

            <div class="border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-3">

                    <div class="border border-[#3C3C39] bg-[#171717]">

                        <div class="flex items-center justify-between gap-3 border-b border-[#3C3C39] bg-[#101010] px-3 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                                Subcategorias
                            </h2>

                            <span class="border border-[#244B65] bg-[#092F4A] px-2 py-1 text-xs font-semibold tabular-nums text-[#BAD8ED]">
                                <?= e(count($category->sub_categories)) ?>
                            </span>

                        </div>

                        <nav class="grid grid-cols-1 gap-1.5 p-2 sm:grid-cols-2 lg:grid-cols-1">

                            <?php foreach ($category->sub_categories as $shopping): ?>

                                <?php
                                $isActive = $shopping->slug === $subCategory->slug;
                                ?>

                                <a href="<?= e(to('shoppings.category.subcategory', [
                                    'category' => $category->slug,
                                    'subcategory' => $shopping->slug
                                ])) ?>"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>
                                    class="flex min-h-11 min-w-0 items-center border px-3 py-2.5 text-xs font-semibold transition-colors <?= $isActive
                                        ? 'border-[#0D74BC] bg-[#092F4A] text-[#BAD8ED]'
                                        : 'border-[#353535] bg-[#201F1F] text-[#C5C6BE] hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-[#BAD8ED]' ?>">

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
                        class="grid min-w-0 grid-cols-1 gap-3 border border-[#3C3C39] bg-[#171717] p-3 sm:p-4 xl:grid-cols-[minmax(0,1fr)_160px_auto] xl:items-end">

                        <div class="min-w-0">

                            <label for="shopping-search"
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                Buscar item
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="shopping-search"
                                value="<?= e(request('search')) ?>"
                                placeholder="Nome do equipamento"
                                class="h-11 w-full min-w-0 border border-[#3E3E3E] bg-[#252424] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#737376] hover:border-[#555555] focus:border-[#0D74BC]" />

                        </div>

                        <div class="min-w-0">

                            <label for="shopping-order"
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                Ordenar por
                            </label>

                            <select
                                name="order"
                                id="shopping-order"
                                class="h-11 w-full min-w-0 cursor-pointer border border-[#3E3E3E] bg-[#252424] px-3 text-sm text-white outline-none transition-colors hover:border-[#555555] focus:border-[#0D74BC]">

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
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#044573] px-5 py-3 text-sm font-bold uppercase text-white transition-colors hover:bg-[#1167A4] xl:w-auto">

                            Buscar

                        </button>

                    </form>

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <div class="min-w-0">

                            <h2 class="truncate text-sm font-semibold uppercase text-[#C5C6BE]">
                                <?= e($subCategory->name) ?>
                            </h2>

                            <p class="mt-1 text-xs text-[#9D9D9D]">
                                Equipamentos disponíveis nesta subcategoria.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-2 text-xs font-semibold text-[#BAD8ED]">
                            <?= e(count($items ?? [])) ?> nesta página
                        </span>

                    </div>

                    <?php if (count($items ?? []) > 0): ?>

                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">

                            <?php foreach ($items as $item): ?>

                                <article class="group flex min-w-0 flex-col border border-[#403F3F] bg-[#171717] transition-colors duration-200 hover:border-[#0D74BC] hover:bg-[#1C1B1B]">

                                    <div class="flex h-36 items-center justify-center border-b border-[#353535] bg-[#101010] p-4 sm:h-40">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e(\MUCRM\shared\services\vault\data\shop_item_options::offer_name($item)) ?>"
                                            loading="lazy"
                                            class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                    </div>

                                    <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">

                                        <div class="min-w-0">

                                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#0D96F1]">
                                                Equipamento
                                            </p>

                                            <h3 class="line-clamp-2 min-h-10 break-words text-sm font-bold leading-5 text-white"
                                                title="<?= e(\MUCRM\shared\services\vault\data\shop_item_options::offer_name($item)) ?>">

                                                <?= e(\MUCRM\shared\services\vault\data\shop_item_options::offer_name($item)) ?>

                                            </h3>

                                        </div>

                                        <div class="mt-4 flex min-w-0 flex-wrap items-center justify-between gap-2 border border-[#353535] bg-[#201F1F] px-3 py-3">

                                            <span class="text-xs font-medium text-[#9D9D9D]">
                                                Preço
                                            </span>

                                            <div class="inline-flex max-w-full min-w-0 items-center gap-1.5">

                                                <span class="min-w-0 truncate text-sm font-bold tabular-nums text-white"
                                                    title="<?= e(number_format((float) $item->price, 0, ',', '.')) ?>">
                                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                </span>

                                                <span class="shrink-0 text-xs font-semibold uppercase text-[#BAD8ED]">
                                                    <?= e($coin['name']) ?>
                                                </span>

                                            </div>

                                        </div>

                                        <div class="mt-auto pt-4">

                                            <?php if (auth_check()): ?>

                                                <a href="<?= e(to('shoppings.category.subcategory.show_item', [
                                                    'category' => $category->slug,
                                                    'subcategory' => $subCategory->slug,
                                                    'item' => $item->id
                                                ])) ?>"
                                                    class="inline-flex min-h-11 w-full items-center justify-center bg-[#044573] px-4 py-2.5 text-center text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4]">

                                                    Personalizar e comprar

                                                </a>

                                            <?php else: ?>

                                                <div class="flex min-h-11 w-full items-center justify-center border border-[#3C3C39] bg-[#252424] px-3 py-2.5 text-center text-xs font-semibold text-[#9D9D9D]">

                                                    Entre na sua conta para comprar

                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="border border-[#3C3C39] bg-[#171717] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-white">
                                Nenhum item encontrado
                            </h3>

                            <p class="mt-3 text-xs leading-5 text-[#9D9D9D]">
                                Não há equipamentos disponíveis nesta subcategoria com os filtros selecionados.
                            </p>

                        </div>

                    <?php endif; ?>

                    <?php if (isset($items) && method_exists($items, 'links')): ?>

                        <div class="min-w-0 border-t border-[#3C3C39] pt-4">
                            <?= $items->links() ?>
                        </div>

                    <?php endif; ?>

                </main>

            </div>

        <?php else: ?>

            <div class="border border-[#3C3C39] bg-[#171717] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-white">
                    Nenhum shopping disponível
                </h3>

                <p class="mt-3 text-xs leading-6 text-[#9D9D9D]">
                    Ainda não existem subcategorias disponíveis neste shopping.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
