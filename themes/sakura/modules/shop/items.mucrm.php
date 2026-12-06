
<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <?= view('_components.web.title', [
            'title' => "Shopping {$category->name} / {$subCategory->name}"
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Explore os equipamentos disponíveis e personalize seus itens no Shopping.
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

                        <div class="flex items-center justify-between gap-3 border-b border-[#D7DEDF] bg-[#F4F8F8] px-3 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                                Subcategorias
                            </h2>

                            <span class="border border-[#D4DCDD] bg-[#EFF4F5] px-2 py-1 text-xs font-semibold tabular-nums text-[#34989D]">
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

                            <label for="shopping-search"
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                                Buscar item
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="shopping-search"
                                value="<?= e(request('search')) ?>"
                                placeholder="Nome do equipamento"
                                class="h-11 w-full min-w-0 border border-[#C8D0D1] bg-[#FFFFFF] px-3 text-sm text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] hover:border-[#B5C0C1] focus:border-[#34989D]" />

                        </div>

                        <div class="min-w-0">

                            <label for="shopping-order"
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                                Ordenar por
                            </label>

                            <select
                                name="order"
                                id="shopping-order"
                                class="h-11 w-full min-w-0 cursor-pointer border border-[#C8D0D1] bg-[#FFFFFF] px-3 text-sm text-[#202525] outline-none transition-colors hover:border-[#B5C0C1] focus:border-[#34989D]">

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
                                Equipamentos disponíveis nesta subcategoria.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2 text-xs font-semibold text-[#34989D]">
                            <?= e(count($items ?? [])) ?> nesta página
                        </span>

                    </div>

                    <?php if (count($items ?? []) > 0): ?>

                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">

                            <?php foreach ($items as $item): ?>

                                <article class="group flex min-w-0 flex-col border border-[#D1D9DA] bg-[#FFFFFF] transition-colors duration-200 hover:border-[#34989D] hover:bg-[#F0F4F5]">

                                    <div class="flex h-36 items-center justify-center border-b border-[#DEE5E6] bg-[#F4F8F8] p-4 sm:h-40">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($item->proto->name) ?>"
                                            loading="lazy"
                                            class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                    </div>

                                    <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">

                                        <div class="min-w-0">

                                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#34989D]">
                                                Equipamento
                                            </p>

                                            <h3 class="line-clamp-2 min-h-10 break-words text-sm font-bold leading-5 text-[#202525]"
                                                title="<?= e($item->proto->name) ?>">

                                                <?= e($item->proto->name) ?>

                                            </h3>

                                        </div>

                                        <div class="mt-4 flex min-w-0 flex-wrap items-center justify-between gap-2 border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3">

                                            <span class="text-xs font-medium text-[#6E7576]">
                                                Preço
                                            </span>

                                            <div class="inline-flex max-w-full min-w-0 items-center gap-1.5">

                                                <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#202525]"
                                                    title="<?= e(number_format((float) $item->price, 0, ',', '.')) ?>">
                                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                </span>

                                                <span class="shrink-0 text-xs font-semibold uppercase text-[#34989D]">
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
                                                    class="inline-flex min-h-11 w-full items-center justify-center bg-[#CA3558] px-4 py-2.5 text-center text-xs font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362]">

                                                    Personalizar e comprar

                                                </a>

                                            <?php else: ?>

                                                <div class="flex min-h-11 w-full items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-3 py-2.5 text-center text-xs font-semibold text-[#6E7576]">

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
                                Nenhum item encontrado
                            </h3>

                            <p class="mt-3 text-xs leading-5 text-[#6E7576]">
                                Não há equipamentos disponíveis nesta subcategoria com os filtros selecionados.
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
                    Ainda não existem subcategorias disponíveis neste shopping.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
