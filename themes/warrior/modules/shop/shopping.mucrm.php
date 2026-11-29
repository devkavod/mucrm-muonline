
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Nossos Shoppings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
            Explore os shoppings disponíveis em
            <span class="font-semibold text-[#B3261E]">
                <?= e(config('app.server.name')) ?>
            </span>
            e encontre equipamentos, itens e combos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-5">

        <?php if ((isset($shoppings) && count($shoppings) > 0) || (isset($shoppings_combo) && count($shoppings_combo) > 0)): ?>

            <?php if (isset($shoppings) && count($shoppings) > 0): ?>

                <section class="min-w-0 space-y-3">

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Únicos']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                                Escolha um shopping para visualizar os itens e equipamentos disponíveis.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-2 text-xs font-semibold tabular-nums text-[#B3261E]">
                            <?= e(count($shoppings)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings as $shopping): ?>

                            <article class="group flex min-w-0 flex-col border border-[#E0D8CB] bg-[#FFFFFF] transition-colors duration-200 hover:border-[#B3261E] hover:bg-[#F7F3EE]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#EBCFC6] bg-[#FBEFE9] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#B3261E]">
                                            Shopping de Itens
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[#2A211B] transition-colors group-hover:text-[#B3261E]">
                                        <?= e($shopping->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#7C7268]">
                                        <?= e($shopping->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#E4DDD2] bg-[#FAF7F2] p-3">

                                    <a href="<?= e(to('shoppings.category', [
                                        'category' => $shopping->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#B3832F] px-4 py-2.5 text-center text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43]">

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

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Combo']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                                Conheça os combos disponíveis e confira os equipamentos inclusos em cada pacote.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-2 text-xs font-semibold tabular-nums text-[#B3261E]">
                            <?= e(count($shoppings_combo)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings_combo as $shop_combo): ?>

                            <article class="group flex min-w-0 flex-col border border-[#E0D8CB] bg-[#FFFFFF] transition-colors duration-200 hover:border-[#B3261E] hover:bg-[#F7F3EE]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#EBCFC6] bg-[#FBEFE9] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#B3261E]">
                                            Shopping Combo
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[#2A211B] transition-colors group-hover:text-[#B3261E]">
                                        <?= e($shop_combo->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#7C7268]">
                                        <?= e($shop_combo->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#E4DDD2] bg-[#FAF7F2] p-3">

                                    <a href="<?= e(to('shoppings.combo.category', [
                                        'category' => $shop_combo->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#B3832F] px-4 py-2.5 text-center text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

        <?php else: ?>

            <div class="border border-[#E4DDD2] bg-[#FFFFFF] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[#2A211B]">
                    Nenhum shopping disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#7C7268]">
                    Ainda não existem shoppings disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
