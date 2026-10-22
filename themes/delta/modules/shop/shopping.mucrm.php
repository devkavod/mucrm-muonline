
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Nossos Shoppings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Explore os shoppings disponíveis em <?= e(config('app.server.name')) ?> e encontre equipamentos, itens e combos para seu personagem.
        </p>

    </div>

    <div class="space-y-8 p-4 sm:p-5">

        <?php if ((isset($shoppings) && count($shoppings) > 0) || (isset($shoppings_combo) && count($shoppings_combo) > 0)): ?>

            <?php if (isset($shoppings) && count($shoppings) > 0): ?>

                <section class="space-y-4">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">

                        <div>

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Únicos']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#969398]">
                                Escolha um shopping para visualizar os itens e equipamentos disponíveis.
                            </p>

                        </div>

                        <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold tabular-nums text-[#D6AF80]">
                            <?= e(count($shoppings)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings as $shopping): ?>

                            <article class="group flex min-w-0 flex-col overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21] transition-colors hover:border-[#806348]">

                                <div class="flex flex-1 flex-col p-5">

                                    <div class="mb-4">

                                        <span class="inline-flex items-center rounded-md border border-[#71583C] bg-[#29241F] px-2.5 py-1 text-xs font-semibold text-[#D6AF80]">
                                            Shopping de Itens
                                        </span>

                                    </div>

                                    <h3 class="break-words text-lg font-bold tracking-tight text-[#F0ECE7] transition-colors group-hover:text-[#E8C294]">
                                        <?= e($shopping->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-sm leading-6 text-[#A8A2A0]">
                                        <?= e($shopping->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-white/10 bg-[#191A1E] p-4">

                                    <a href="<?= e(to('shoppings.category', [
                                        'category' => $shopping->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

            <?php if (isset($shoppings_combo) && count($shoppings_combo) > 0): ?>

                <section class="space-y-4">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">

                        <div>

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Combo']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#969398]">
                                Conheça os combos disponíveis e confira os equipamentos inclusos em cada pacote.
                            </p>

                        </div>

                        <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold tabular-nums text-[#D6AF80]">
                            <?= e(count($shoppings_combo)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings_combo as $shop_combo): ?>

                            <article class="group flex min-w-0 flex-col overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21] transition-colors hover:border-[#806348]">

                                <div class="flex flex-1 flex-col p-5">

                                    <div class="mb-4">

                                        <span class="inline-flex items-center rounded-md border border-[#71583C] bg-[#29241F] px-2.5 py-1 text-xs font-semibold text-[#D6AF80]">
                                            Shopping Combo
                                        </span>

                                    </div>

                                    <h3 class="break-words text-lg font-bold tracking-tight text-[#F0ECE7] transition-colors group-hover:text-[#E8C294]">
                                        <?= e($shop_combo->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-sm leading-6 text-[#A8A2A0]">
                                        <?= e($shop_combo->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-white/10 bg-[#191A1E] p-4">

                                    <a href="<?= e(to('shoppings.combo.category', [
                                        'category' => $shop_combo->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Nenhum shopping disponível
                </h3>

                <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#969398]">
                    Ainda não existem shoppings disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
