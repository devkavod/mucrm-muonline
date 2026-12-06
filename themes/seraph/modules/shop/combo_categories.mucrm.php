
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="border border-[#263244] bg-[#161D28] px-4 py-3">

        <?= view('_components.web.title', ['title' => "Shopping {$category->name}"]) ?>

        <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
            Explore os combos disponíveis e encontre as melhores opções para seu personagem.
        </p>

    </div>

    <div class="mt-4">

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-4 xl:col-span-3">

                    <div class="border border-[#263244] bg-[#121821]">

                        <div class="flex items-center justify-between gap-3 border-b border-[#263244] bg-[#161D28] px-3 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                                Subcategorias
                            </h2>

                            <span class="border border-[#335069] bg-[#0E2A36] px-2 py-1 text-xs font-semibold tabular-nums text-[#38D3F2]">
                                <?= e(count($category->sub_categories)) ?>
                            </span>

                        </div>

                        <nav class="grid grid-cols-1 gap-1.5 p-2 sm:grid-cols-2 lg:grid-cols-1">

                            <?php foreach ($category->sub_categories as $shopping): ?>

                                <a href="<?= e(to('shoppings.combo.category.subcategory', [
                                    'category' => $category->slug,
                                    'subcategory' => $shopping->slug
                                ])) ?>"
                                    title="<?= e($shopping->name) ?>"
                                    class="group flex min-h-11 min-w-0 items-center border border-[#202B3A] bg-[#19212D] px-3 py-2.5 transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36]">

                                    <span class="min-w-0 flex-1 truncate text-xs font-semibold text-[#C9D3E0] transition-colors group-hover:text-[#38D3F2]">

                                        <?= e($shopping->name) ?>

                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </nav>

                    </div>

                </aside>

                <main class="min-w-0 lg:col-span-8 xl:col-span-9">

                    <div class="border border-[#263244] bg-[#121821]">

                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#263244] bg-[#161D28] px-4 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#C9D3E0]">
                                Catálogo de Combos
                            </h2>

                            <span class="max-w-full truncate border border-[#335069] bg-[#0E2A36] px-3 py-1.5 text-xs font-semibold text-[#38D3F2]">
                                <?= e($category->name) ?>
                            </span>

                        </div>

                        <div class="p-4 sm:p-5">

                            <div class="max-w-lg">

                                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-[#38D3F2]">
                                    Shopping de Combos
                                </p>

                                <h3 class="text-lg font-bold leading-7 text-[#E8EEF6] sm:text-xl">
                                    Explore a categoria
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-[#8A97AA]">
                                    Selecione uma das subcategorias disponíveis para visualizar os combos e equipamentos que podem ser adquiridos.
                                </p>

                            </div>

                            <div class="mt-5 border-t border-[#202B3A] pt-4">

                                <p class="text-xs leading-6 text-[#7F8C9F]">
                                    Escolha uma subcategoria no menu para conferir os produtos disponíveis.
                                </p>

                            </div>

                        </div>

                    </div>

                </main>

            </div>

        <?php else: ?>

            <div class="border border-[#263244] bg-[#121821] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-[#E8EEF6]">
                    Nenhuma subcategoria disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#8A97AA]">
                    Ainda não existem subcategorias cadastradas para este shopping. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
