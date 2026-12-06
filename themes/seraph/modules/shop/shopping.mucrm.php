
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="border border-[#263244] bg-[#161D28] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Nossos Shoppings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
            Explore os shoppings disponíveis em
            <span class="font-semibold text-[#38D3F2]">
                <?= e(config('app.server.name')) ?>
            </span>
            e encontre equipamentos, itens e combos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-5">

        <?php if ((isset($shoppings) && count($shoppings) > 0) || (isset($shoppings_combo) && count($shoppings_combo) > 0)): ?>

            <?php if (isset($shoppings) && count($shoppings) > 0): ?>

                <section class="min-w-0 space-y-3">

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Únicos']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                                Escolha um shopping para visualizar os itens e equipamentos disponíveis.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#335069] bg-[#0E2A36] px-3 py-2 text-xs font-semibold tabular-nums text-[#38D3F2]">
                            <?= e(count($shoppings)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings as $shopping): ?>

                            <article class="group flex min-w-0 flex-col border border-[#263244] bg-[#121821] transition-colors duration-200 hover:border-[#38D3F2] hover:bg-[#0B1017]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#335069] bg-[#0E2A36] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#38D3F2]">
                                            Shopping de Itens
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[#E8EEF6] transition-colors group-hover:text-[#38D3F2]">
                                        <?= e($shopping->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#8A97AA]">
                                        <?= e($shopping->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#263244] bg-[#161D28] p-3">

                                    <a href="<?= e(to('shoppings.category', [
                                        'category' => $shopping->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#16B4D8] px-4 py-2.5 text-center text-xs font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA]">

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

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Combo']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                                Conheça os combos disponíveis e confira os equipamentos inclusos em cada pacote.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#335069] bg-[#0E2A36] px-3 py-2 text-xs font-semibold tabular-nums text-[#38D3F2]">
                            <?= e(count($shoppings_combo)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings_combo as $shop_combo): ?>

                            <article class="group flex min-w-0 flex-col border border-[#263244] bg-[#121821] transition-colors duration-200 hover:border-[#38D3F2] hover:bg-[#0B1017]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#335069] bg-[#0E2A36] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#38D3F2]">
                                            Shopping Combo
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[#E8EEF6] transition-colors group-hover:text-[#38D3F2]">
                                        <?= e($shop_combo->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#8A97AA]">
                                        <?= e($shop_combo->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#263244] bg-[#161D28] p-3">

                                    <a href="<?= e(to('shoppings.combo.category', [
                                        'category' => $shop_combo->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#16B4D8] px-4 py-2.5 text-center text-xs font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

        <?php else: ?>

            <div class="border border-[#263244] bg-[#121821] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[#E8EEF6]">
                    Nenhum shopping disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#8A97AA]">
                    Ainda não existem shoppings disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
