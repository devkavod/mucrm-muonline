
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <?= view('_components.web.title', ['title' => "Shopping {$category->name}"]) ?>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Explore os combos disponíveis e encontre as melhores opções para seu personagem.
        </p>

    </div>

    <div class="mt-4">

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-4 xl:col-span-3">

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

                                <a href="<?= e(to('shoppings.combo.category.subcategory', [
                                    'category' => $category->slug,
                                    'subcategory' => $shopping->slug
                                ])) ?>"
                                    title="<?= e($shopping->name) ?>"
                                    class="group flex min-h-11 min-w-0 items-center border border-[#353535] bg-[#201F1F] px-3 py-2.5 transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A]">

                                    <span class="min-w-0 flex-1 truncate text-xs font-semibold text-[#C5C6BE] transition-colors group-hover:text-[#BAD8ED]">

                                        <?= e($shopping->name) ?>

                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </nav>

                    </div>

                </aside>

                <main class="min-w-0 lg:col-span-8 xl:col-span-9">

                    <div class="border border-[#3C3C39] bg-[#171717]">

                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#C5C6BE]">
                                Catálogo de Combos
                            </h2>

                            <span class="max-w-full truncate border border-[#244B65] bg-[#092F4A] px-3 py-1.5 text-xs font-semibold text-[#BAD8ED]">
                                <?= e($category->name) ?>
                            </span>

                        </div>

                        <div class="p-4 sm:p-5">

                            <div class="max-w-lg">

                                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-[#0D96F1]">
                                    Shopping de Combos
                                </p>

                                <h3 class="text-lg font-bold leading-7 text-white sm:text-xl">
                                    Explore a categoria
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-[#9D9D9D]">
                                    Selecione uma das subcategorias disponíveis para visualizar os combos e equipamentos que podem ser adquiridos.
                                </p>

                            </div>

                            <div class="mt-5 border-t border-[#353535] pt-4">

                                <p class="text-xs leading-6 text-[#858585]">
                                    Escolha uma subcategoria no menu para conferir os produtos disponíveis.
                                </p>

                            </div>

                        </div>

                    </div>

                </main>

            </div>

        <?php else: ?>

            <div class="border border-[#3C3C39] bg-[#171717] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-white">
                    Nenhuma subcategoria disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#9D9D9D]">
                    Ainda não existem subcategorias cadastradas para este shopping. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
