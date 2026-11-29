
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <?= view('_components.web.title', ['title' => "Shopping {$category->name}"]) ?>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Explore os combos disponíveis e encontre as melhores opções para seu personagem.
        </p>

    </div>

    <div class="mt-4">

        <?php if ($category && $category->sub_categories): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 lg:grid-cols-12">

                <aside class="min-w-0 lg:col-span-4 xl:col-span-3">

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

                                <a href="<?= e(to('shoppings.combo.category.subcategory', [
                                    'category' => $category->slug,
                                    'subcategory' => $shopping->slug
                                ])) ?>"
                                    title="<?= e($shopping->name) ?>"
                                    class="group flex min-h-11 min-w-0 items-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-2.5 transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)]">

                                    <span class="min-w-0 flex-1 truncate text-xs font-semibold text-[#d7d2c8] transition-colors group-hover:text-[var(--ml-gold)]">

                                        <?= e($shopping->name) ?>

                                    </span>

                                </a>

                            <?php endforeach; ?>

                        </nav>

                    </div>

                </aside>

                <main class="min-w-0 lg:col-span-8 xl:col-span-9">

                    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                            <h2 class="text-xs font-bold uppercase tracking-wide text-[#d7d2c8]">
                                Catálogo de Combos
                            </h2>

                            <span class="max-w-full truncate border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-1.5 text-xs font-semibold text-[var(--ml-gold)]">
                                <?= e($category->name) ?>
                            </span>

                        </div>

                        <div class="p-4 sm:p-5">

                            <div class="max-w-lg">

                                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-[var(--ml-gold)]">
                                    Shopping de Combos
                                </p>

                                <h3 class="text-lg font-bold leading-7 text-[var(--ml-text)] sm:text-xl">
                                    Explore a categoria
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-[var(--ml-mute)]">
                                    Selecione uma das subcategorias disponíveis para visualizar os combos e equipamentos que podem ser adquiridos.
                                </p>

                            </div>

                            <div class="mt-5 border-t border-[var(--ml-line)] pt-4">

                                <p class="text-xs leading-6 text-[var(--ml-mute)]">
                                    Escolha uma subcategoria no menu para conferir os produtos disponíveis.
                                </p>

                            </div>

                        </div>

                    </div>

                </main>

            </div>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-10 text-center">

                <h3 class="text-sm font-bold text-[var(--ml-text)]">
                    Nenhuma subcategoria disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[var(--ml-mute)]">
                    Ainda não existem subcategorias cadastradas para este shopping. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
