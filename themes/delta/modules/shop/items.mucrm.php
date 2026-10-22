
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', [
            'title' => "Shopping {$category->name} / {$subCategory->name}"
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Explore os equipamentos disponíveis e personalize seus itens no Shopping.
        </p>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?php foreach (validation_errors() as $error): ?>

            <div class="rounded-md border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-3">

                    <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                        <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                                Subcategorias
                            </h2>

                            <span class="text-xs font-semibold tabular-nums text-[#969398]">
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
                                    class="flex min-h-11 min-w-0 items-center rounded-md border px-3.5 py-2.5 text-xs font-semibold transition-colors
                                    <?= $isActive
                                        ? 'border-[#B68F5F] bg-[#33291F] text-[#E8C294]'
                                        : 'border-white/10 bg-[#202125] text-[#C9C4BE] hover:border-[#806348] hover:bg-[#30281F] hover:text-[#E8C294]' ?>">

                                    <span class="truncate" title="<?= e($shopping->name) ?>">
                                        <?= e($shopping->name) ?>
                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </nav>

                    </div>

                </aside>

                <main class="min-w-0 space-y-4 lg:col-span-9">

                    <form method="GET"
                        class="grid grid-cols-1 gap-3 rounded-lg border border-white/10 bg-[#1C1D21] p-4 sm:grid-cols-[minmax(0,1fr)_180px_auto] sm:items-end">

                        <div class="min-w-0">

                            <label for="shopping-search"
                                class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                                Buscar item
                            </label>

                            <input type="text"
                                name="search"
                                id="shopping-search"
                                value="<?= e(request('search')) ?>"
                                placeholder="Nome do equipamento"
                                class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3.5 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] hover:border-white/20 focus:border-[#C49B6B]" />

                        </div>

                        <div class="min-w-0">

                            <label for="shopping-order"
                                class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                                Ordenar por
                            </label>

                            <select name="order"
                                id="shopping-order"
                                class="h-11 w-full cursor-pointer rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors hover:border-white/20 focus:border-[#C49B6B]">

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
                            class="inline-flex h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] sm:w-auto">

                            Buscar

                        </button>

                    </form>

                    <div class="flex flex-wrap items-center justify-between gap-3 px-1">

                        <div>

                            <h2 class="text-sm font-bold text-[#F0ECE7]">
                                <?= e($subCategory->name) ?>
                            </h2>

                            <p class="mt-1 text-xs text-[#918D91]">
                                Equipamentos disponíveis nesta subcategoria.
                            </p>

                        </div>

                        <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold text-[#D6AF80]">
                            <?= e(count($items ?? [])) ?> nesta página
                        </span>

                    </div>

                    <?php if (count($items ?? []) > 0): ?>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                            <?php foreach ($items as $item): ?>

                                <article class="group flex min-w-0 flex-col overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21] transition-colors hover:border-[#806348]">

                                    <div class="flex h-36 items-center justify-center border-b border-white/10 bg-[#111215] p-4">

                                        <img src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($item->proto->name) ?>"
                                            class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                    </div>

                                    <div class="flex flex-1 flex-col p-4">

                                        <div class="min-w-0">

                                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#C49B6B]">
                                                Equipamento
                                            </p>

                                            <h3 class="line-clamp-2 min-h-10 text-sm font-bold leading-5 text-[#F0ECE7]"
                                                title="<?= e($item->proto->name) ?>">

                                                <?= e($item->proto->name) ?>

                                            </h3>

                                        </div>

                                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-md border border-white/10 bg-[#25262A] px-3 py-3">

                                            <span class="text-xs font-medium text-[#AAA4A0]">
                                                Preço
                                            </span>

                                            <div class="text-right">

                                                <span class="text-base font-bold tabular-nums text-[#E8C294]">
                                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                </span>

                                                <span class="ml-1 text-xs font-semibold text-[#B9A48A]">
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
                                                    class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-4 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D]">

                                                    Personalizar e comprar

                                                </a>

                                            <?php else: ?>

                                                <div class="flex min-h-11 w-full items-center justify-center rounded-md border border-white/10 bg-[#292A2F] px-3 py-2.5 text-center text-xs font-semibold text-[#969196]">

                                                    Entre na sua conta para comprar

                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#F0ECE7]">
                                Nenhum item encontrado
                            </h3>

                            <p class="mt-2 text-xs leading-5 text-[#918D91]">
                                Não há equipamentos disponíveis nesta subcategoria com os filtros selecionados.
                            </p>

                        </div>

                    <?php endif; ?>

                    <?php if (isset($items) && method_exists($items, 'links')): ?>

                        <div class="flex justify-end border-t border-white/10 pt-4">
                            <?= $items->links() ?>
                        </div>

                    <?php endif; ?>

                </main>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Nenhum shopping disponível
                </h3>

                <p class="mt-2 text-xs leading-6 text-[#969398]">
                    Ainda não existem subcategorias disponíveis neste shopping.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
