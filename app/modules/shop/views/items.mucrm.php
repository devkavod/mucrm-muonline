<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => "Shopping {$category->name} / {$subCategory->name}"]) ?>

    <div class="p-4">
        <?php foreach (validation_errors() as $error): ?><div class="p-2 mb-1 flex items-center gap-2 bg-red-100 text-red-700 rounded text-sm">
            <i data-lucide="x" class="w-4 h-4 cursor-pointer text-red-500"></i> <?= e($error) ?>
        </div><?php endforeach; ?> <?= view('components.web.alert-message') ?>
    </div>

    <div class="max-w-7xl mx-auto p-4">
        <div class="w-full">
            <?php if ($category && $category->sub_categories): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <aside class="lg:col-span-3 flex flex-col gap-3">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 px-2 mb-2">Subcategorias</h3>
                    <?php foreach ($category->sub_categories as $shopping): ?>
                    <a href="<?= e(to('shoppings.category.subcategory', ['category' => $category->slug, 'subcategory' => $shopping->slug])) ?>"
                        class="group flex px-3 py-2.5 items-center gap-2 rounded-xl border border-zinc-800 bg-zinc-900/30 transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900">
                        <span class="text-sm font-semibold text-zinc-200 group-hover:text-zinc-400 transition-colors">
                            <?= e($shopping->name) ?>
                        </span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 duration-200"></i>
                    </a>
                    <?php endforeach; ?>
                </aside>

                <main class="lg:col-span-9">
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        <form method="GET" class="col-span-full flex items-center gap-4">
                            <div class="relative flex-1">
                                <input type="text" name="search" value="<?= e(request('search')) ?>"
                                    placeholder="Buscar por nome do item..."
                                    class="w-full py-2.5 pl-10 pr-4 text-sm bg-zinc-900/30 border border-zinc-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-zinc-500/50 transition-colors" />
                                <i data-lucide="search"
                                    class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500"></i>
                            </div>
                            <div>
                                <select name="order" id="" class="w-full py-2.5 text-sm bg-zinc-900/30 border border-zinc-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-zinc-500/50 transition-colors">
                                    <option class="bg-zinc-950" value="">Ordenar por preço</option>
                                    <option class="bg-zinc-950" value="price_asc" <?= e(request('order') == 'price_asc' ? 'selected' : '') ?>>Preço: Crescente</option>
                                    <option class="bg-zinc-950" value="price_desc" <?= e(request('order') == 'price_desc' ? 'selected' : '') ?>>Preço: Decrescente</option>
                                </select>
                            </div>
                            <div><?= view('components.web.button-submit', ['title' => 'Buscar']) ?></div>
                        </form>
                        <?php $_i = $items;

                if (count($_i ?? []) > 0): foreach ($items as $item): ?>
                        <div
                            class="group relative flex flex-col bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/50 hover:bg-zinc-900">
                            <div class="relative aspect-square flex items-center justify-center p-8 bg-zinc-950/50">
                                <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-transparent opacity-50">
                                </div>
                                <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($item->proto->name) ?>"
                                    class="relative z-10 max-h-full max-w-full transform transition-transform duration-500 group-hover:scale-110 object-contain drop-shadow-[0_0_15px_rgba(255,255,255,0.1)]" />
                            </div>

                            <div class="p-5 flex flex-col flex-grow border-t border-zinc-800/50">
                                <h3 class="text-sm font-bold text-zinc-100 mb-1 truncate uppercase tracking-tight">
                                    <?= e($item->proto->name) ?>
                                </h3>

                                <div class="flex items-center flex-col gap-1.5 mb-6">
                                    <span class="text-xs font-medium text-zinc-500">Price:</span>
                                    <span class="text-sm font-bold text-zinc-200">
                                        <?= e($item->price) ?>
                                        <span class="text-[10px] text-zinc-500"><?= e($coin['name']) ?></span>
                                    </span>
                                </div>

                                <div class="mt-auto">
                                    <?php if (auth_check()): ?>
                                    <a href="<?= e(to('shoppings.category.subcategory.showItem', ['category' => $category->slug, 'subcategory' => $subCategory->slug, 'item' => $item->id])) ?>"
                                        class="flex items-center justify-center w-full py-2.5 gap-2 text-xs font-bold uppercase tracking-widest text-zinc-900 bg-zinc-200 rounded-xl transition-all duration-300 hover:bg-white">
                                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                        Comprar
                                    </a>
                                    <?php else: ?>
                                    <p
                                        class="group/tool relative flex items-center justify-center w-full py-2.5 gap-2 text-xs font-bold uppercase tracking-widest text-zinc-600 bg-zinc-800 rounded-xl cursor-not-allowed">
                                        <i data-lucide="lock" class="w-4 h-4"></i>

                                        <span
                                            class="absolute bottom-full mb-3 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/tool:block bg-red-950 text-[10px] text-red-300 px-3 py-1.5 rounded-lg border border-red-800 shadow-2xl whitespace-nowrap z-50">
                                            Você precisa estar logado
                                        </span>

                                        <span
                                            class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 pointer-events-none hidden group-hover/tool:block border-8 border-transparent border-t-zinc-800 z-50"></span>
                                    </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach;
            else: ?>
                        <div
                            class="col-span-full flex flex-col items-center justify-center py-20 border-2 border-dashed border-zinc-800 rounded-3xl">
                            <i data-lucide="package-open" class="w-12 h-12 text-zinc-700 mb-4"></i>
                            <p class="text-zinc-500 font-medium italic text-center">
                                Nenhum item encontrado nesta subcategoria.
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?= $items->links() ?>
                </main>
            </div>
            <?php else: ?>
            <div
                class="flex flex-col items-center justify-center py-24 border border-zinc-800 bg-zinc-900/10 rounded-[2rem] text-center">
                <div class="relative mb-6">
                    <div class="absolute inset-0 bg-zinc-500/10 blur-2xl rounded-full"></div>
                    <div
                        class="relative flex items-center justify-center w-20 h-20 bg-zinc-900 border border-zinc-800 rounded-full">
                        <i data-lucide="shopping-bag" class="w-10 h-10 text-zinc-700"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-zinc-300">Nenhum shopping disponível</h3>
                <p class="text-zinc-500 text-sm mt-1 italic">Selecione uma das subcategorias ao lado para visualizar os itens disponíveis no Shopping.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>