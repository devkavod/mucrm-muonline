
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Nossos Shoppings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Explore os shoppings disponíveis em
            <span class="font-semibold text-[#BAD8ED]">
                <?= e(config('app.server.name')) ?>
            </span>
            e encontre equipamentos, itens e combos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-5">

        <?php if ((isset($shoppings) && count($shoppings) > 0) || (isset($shoppings_combo) && count($shoppings_combo) > 0)): ?>

            <?php if (isset($shoppings) && count($shoppings) > 0): ?>

                <section class="min-w-0 space-y-3">

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Únicos']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                                Escolha um shopping para visualizar os itens e equipamentos disponíveis.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-2 text-xs font-semibold tabular-nums text-[#BAD8ED]">
                            <?= e(count($shoppings)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings as $shopping): ?>

                            <article class="group flex min-w-0 flex-col border border-[#403F3F] bg-[#171717] transition-colors duration-200 hover:border-[#0D74BC] hover:bg-[#1C1B1B]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#244B65] bg-[#092F4A] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#BAD8ED]">
                                            Shopping de Itens
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-white transition-colors group-hover:text-[#BAD8ED]">
                                        <?= e($shopping->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#9D9D9D]">
                                        <?= e($shopping->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#3C3C39] bg-[#101010] p-3">

                                    <a href="<?= e(to('shoppings.category', [
                                        'category' => $shopping->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#044573] px-4 py-2.5 text-center text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4]">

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

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Combo']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                                Conheça os combos disponíveis e confira os equipamentos inclusos em cada pacote.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-2 text-xs font-semibold tabular-nums text-[#BAD8ED]">
                            <?= e(count($shoppings_combo)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings_combo as $shop_combo): ?>

                            <article class="group flex min-w-0 flex-col border border-[#403F3F] bg-[#171717] transition-colors duration-200 hover:border-[#0D74BC] hover:bg-[#1C1B1B]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#244B65] bg-[#092F4A] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#BAD8ED]">
                                            Shopping Combo
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-white transition-colors group-hover:text-[#BAD8ED]">
                                        <?= e($shop_combo->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#9D9D9D]">
                                        <?= e($shop_combo->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#3C3C39] bg-[#101010] p-3">

                                    <a href="<?= e(to('shoppings.combo.category', [
                                        'category' => $shop_combo->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#044573] px-4 py-2.5 text-center text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

        <?php else: ?>

            <div class="border border-[#3C3C39] bg-[#171717] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-white">
                    Nenhum shopping disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#9D9D9D]">
                    Ainda não existem shoppings disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
