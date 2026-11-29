
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Nossos Shoppings']) ?>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Explore os shoppings disponíveis em
            <span class="font-semibold text-[var(--ml-gold)]">
                <?= e(config('app.server.name')) ?>
            </span>
            e encontre equipamentos, itens e combos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-5">

        <?php if ((isset($shoppings) && count($shoppings) > 0) || (isset($shoppings_combo) && count($shoppings_combo) > 0)): ?>

            <?php if (isset($shoppings) && count($shoppings) > 0): ?>

                <section class="min-w-0 space-y-3">

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Únicos']) ?>

                            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                                Escolha um shopping para visualizar os itens e equipamentos disponíveis.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-2 text-xs font-semibold tabular-nums text-[var(--ml-gold)]">
                            <?= e(count($shoppings)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings as $shopping): ?>

                            <article class="group flex min-w-0 flex-col border border-[var(--ml-line)] bg-[var(--ml-panel-2)] transition-colors duration-200 hover:border-[var(--ml-accent)] hover:bg-[var(--ml-panel-2)]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-2.5 py-1.5 text-xs font-semibold uppercase text-[var(--ml-gold)]">
                                            Shopping de Itens
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[var(--ml-text)] transition-colors group-hover:text-[var(--ml-gold)]">
                                        <?= e($shopping->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[var(--ml-mute)]">
                                        <?= e($shopping->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[var(--ml-line)] bg-[var(--ml-panel)] p-3">

                                    <a href="<?= e(to('shoppings.category', [
                                        'category' => $shopping->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[var(--ml-accent)] px-4 py-2.5 text-center text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

            <?php if (isset($shoppings_combo) && count($shoppings_combo) > 0): ?>

                <section class="min-w-0 space-y-3">

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Combo']) ?>

                            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                                Conheça os combos disponíveis e confira os equipamentos inclusos em cada pacote.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-2 text-xs font-semibold tabular-nums text-[var(--ml-gold)]">
                            <?= e(count($shoppings_combo)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings_combo as $shop_combo): ?>

                            <article class="group flex min-w-0 flex-col border border-[var(--ml-line)] bg-[var(--ml-panel-2)] transition-colors duration-200 hover:border-[var(--ml-accent)] hover:bg-[var(--ml-panel-2)]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-2.5 py-1.5 text-xs font-semibold uppercase text-[var(--ml-gold)]">
                                            Shopping Combo
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[var(--ml-text)] transition-colors group-hover:text-[var(--ml-gold)]">
                                        <?= e($shop_combo->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[var(--ml-mute)]">
                                        <?= e($shop_combo->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[var(--ml-line)] bg-[var(--ml-panel)] p-3">

                                    <a href="<?= e(to('shoppings.combo.category', [
                                        'category' => $shop_combo->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[var(--ml-accent)] px-4 py-2.5 text-center text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[var(--ml-text)]">
                    Nenhum shopping disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[var(--ml-mute)]">
                    Ainda não existem shoppings disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
