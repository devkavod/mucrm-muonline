
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => "Shopping {$category->name}"]) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Explore os combos disponíveis e encontre as melhores opções para seu personagem.
        </p>

    </div>

    <div class="p-4 sm:p-5">

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-4 xl:col-span-3">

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

                                <a href="<?= e(to('shoppings.combo.category.subcategory', [
                                    'category' => $category->slug,
                                    'subcategory' => $shopping->slug
                                ])) ?>"
                                    class="group flex min-h-11 min-w-0 items-center rounded-md border border-white/10 bg-[#202125] px-3.5 py-2.5 transition-colors hover:border-[#806348] hover:bg-[#30281F]">

                                    <span class="min-w-0 flex-1 truncate text-xs font-semibold text-[#C9C4BE] transition-colors group-hover:text-[#E8C294]"
                                        title="<?= e($shopping->name) ?>">

                                        <?= e($shopping->name) ?>

                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </nav>

                    </div>

                </aside>

                <main class="min-w-0 lg:col-span-8 xl:col-span-9">

                    <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#F0ECE7]">
                                Catálogo de Combos
                            </h2>

                            <span class="max-w-full truncate rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#D6AF80]">
                                <?= e($category->name) ?>
                            </span>

                        </div>

                        <div class="p-5 sm:p-6">

                            <div class="max-w-lg">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#C49B6B]">
                                    Shopping de Combos
                                </p>

                                <h3 class="text-lg font-bold tracking-tight text-[#F0ECE7] sm:text-xl">
                                    Explore a categoria
                                </h3>

                                <p class="mt-3 text-sm leading-6 text-[#A8A2A0]">
                                    Selecione uma das subcategorias disponíveis para visualizar os combos e equipamentos que podem ser adquiridos.
                                </p>

                            </div>

                            <div class="mt-5 border-t border-white/10 pt-4">

                                <p class="text-xs leading-5 text-[#969398]">
                                    Escolha uma subcategoria no menu para conferir os produtos disponíveis.
                                </p>

                            </div>

                        </div>

                    </div>

                </main>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Nenhuma subcategoria disponível
                </h3>

                <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#969398]">
                    Ainda não existem subcategorias cadastradas para este shopping. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
