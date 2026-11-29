
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <?= view('_components.web.title', [
            'title' => "Shopping {$category->name} / {$subCategory->name}"
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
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

                    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                        <div class="flex items-center justify-between gap-3 border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-3 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
                                Subcategorias
                            </h2>

                            <span class="border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-2 py-1 text-xs font-semibold tabular-nums text-[var(--ml-gold)]">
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
                                        ? 'border-[var(--ml-accent)] bg-[var(--ml-wood)] text-[var(--ml-gold)]'
                                        : 'border-[var(--ml-line)] bg-[var(--ml-surface)] text-[#d7d2c8] hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-gold)]' ?>">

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
                        class="grid min-w-0 grid-cols-1 gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 sm:p-4 xl:grid-cols-[minmax(0,1fr)_160px_auto] xl:items-end">

                        <div class="min-w-0">

                            <label for="shopping-search"
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                                Buscar item
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="shopping-search"
                                value="<?= e(request('search')) ?>"
                                placeholder="Nome do equipamento"
                                class="h-11 w-full min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[var(--ml-text)] outline-none transition-colors placeholder:text-[#7a756c] hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]" />

                        </div>

                        <div class="min-w-0">

                            <label for="shopping-order"
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                                Ordenar por
                            </label>

                            <select
                                name="order"
                                id="shopping-order"
                                class="h-11 w-full min-w-0 cursor-pointer border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[var(--ml-text)] outline-none transition-colors hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]">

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
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[var(--ml-accent)] px-5 py-3 text-sm font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] xl:w-auto">

                            Buscar

                        </button>

                    </form>

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                        <div class="min-w-0">

                            <h2 class="truncate text-sm font-semibold uppercase text-[#d7d2c8]">
                                <?= e($subCategory->name) ?>
                            </h2>

                            <p class="mt-1 text-xs text-[var(--ml-mute)]">
                                Equipamentos disponíveis nesta subcategoria.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-2 text-xs font-semibold text-[var(--ml-gold)]">
                            <?= e(count($items ?? [])) ?> nesta página
                        </span>

                    </div>

                    <?php if (count($items ?? []) > 0): ?>

                        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">

                            <?php foreach ($items as $item): ?>

                                <article class="group flex min-w-0 flex-col border border-[var(--ml-line)] bg-[var(--ml-panel-2)] transition-colors duration-200 hover:border-[var(--ml-accent)] hover:bg-[var(--ml-panel-2)]">

                                    <div class="flex h-36 items-center justify-center border-b border-[var(--ml-line)] bg-[var(--ml-panel)] p-4 sm:h-40">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($item->proto->name) ?>"
                                            loading="lazy"
                                            class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                                    </div>

                                    <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">

                                        <div class="min-w-0">

                                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[var(--ml-gold)]">
                                                Equipamento
                                            </p>

                                            <h3 class="line-clamp-2 min-h-10 break-words text-sm font-bold leading-5 text-[var(--ml-text)]"
                                                title="<?= e($item->proto->name) ?>">

                                                <?= e($item->proto->name) ?>

                                            </h3>

                                        </div>

                                        <div class="mt-4 flex min-w-0 flex-wrap items-center justify-between gap-2 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-3">

                                            <span class="text-xs font-medium text-[var(--ml-mute)]">
                                                Preço
                                            </span>

                                            <div class="inline-flex max-w-full min-w-0 items-center gap-1.5">

                                                <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[var(--ml-text)]"
                                                    title="<?= e(number_format((float) $item->price, 0, ',', '.')) ?>">
                                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                </span>

                                                <span class="shrink-0 text-xs font-semibold uppercase text-[var(--ml-gold)]">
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
                                                    class="inline-flex min-h-11 w-full items-center justify-center bg-[var(--ml-accent)] px-4 py-2.5 text-center text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)]">

                                                    Personalizar e comprar

                                                </a>

                                            <?php else: ?>

                                                <div class="flex min-h-11 w-full items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-2.5 text-center text-xs font-semibold text-[var(--ml-mute)]">

                                                    Entre na sua conta para comprar

                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[var(--ml-text)]">
                                Nenhum item encontrado
                            </h3>

                            <p class="mt-3 text-xs leading-5 text-[var(--ml-mute)]">
                                Não há equipamentos disponíveis nesta subcategoria com os filtros selecionados.
                            </p>

                        </div>

                    <?php endif; ?>

                    <?php if (isset($items) && method_exists($items, 'links')): ?>

                        <div class="min-w-0 border-t border-[var(--ml-line)] pt-4">
                            <?= $items->links() ?>
                        </div>

                    <?php endif; ?>

                </main>

            </div>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-[var(--ml-text)]">
                    Nenhum shopping disponível
                </h3>

                <p class="mt-3 text-xs leading-6 text-[var(--ml-mute)]">
                    Ainda não existem subcategorias disponíveis neste shopping.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
