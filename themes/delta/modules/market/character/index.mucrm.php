
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Mercado de Personagens']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Explore os personagens disponíveis e encontre o próximo guerreiro para sua jornada.
        </p>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="rounded-lg border border-white/10 bg-[#1C1D21] p-3 sm:p-4">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">

                <div class="min-w-0 flex-1">

                    <label for="market-search"
                        class="mb-2 block text-xs font-semibold text-[#D4D0CC]">
                        Buscar personagem
                    </label>

                    <input type="text"
                        name="search"
                        id="market-search"
                        value="<?= e(request('search')) ?>"
                        placeholder="Nome do personagem"
                        class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3.5 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] focus:border-[#C49B6B]" />

                </div>

                <div class="w-full sm:w-48">

                    <label for="market-order"
                        class="mb-2 block text-xs font-semibold text-[#D4D0CC]">
                        Ordenar por
                    </label>

                    <select name="order"
                        id="market-order"
                        class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors focus:border-[#C49B6B]">

                        <option value="price_asc" <?= request('order') == 'price_asc' ? 'selected' : '' ?>>
                            Menor preço
                        </option>

                        <option value="price_desc" <?= request('order') == 'price_desc' ? 'selected' : '' ?>>
                            Maior preço
                        </option>

                    </select>

                </div>

                <button type="submit"
                    class="inline-flex h-11 w-full shrink-0 items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 text-sm font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D] sm:w-auto">
                    Buscar
                </button>

            </div>

        </form>

        <?php if (count($characters ?? []) > 0): ?>

            <div class="space-y-3">

                <?php foreach ($characters as $character): ?>

                    <?php
                    $char = $character->character;

                    $attributes = [
                        ['label' => 'Força', 'value' => $char->Strength],
                        ['label' => 'Agilidade', 'value' => $char->Dexterity],
                        ['label' => 'Vitalidade', 'value' => $char->Vitality],
                        ['label' => 'Energia', 'value' => $char->Energy],
                    ];

                    if (in_array((int) $char->Class, [64, 65], true)) {
                        $attributes[] = [
                            'label' => 'Comando',
                            'value' => $char->Leadership,
                        ];
                    }

                    $statistics = [
                        [
                            'label' => 'Resets Totais',
                            'value' => $char->{config('user.character.columns_profile.resets')},
                        ],
                        [
                            'label' => 'Master Resets',
                            'value' => $char->{config('user.character.columns_profile.mresets')},
                        ],
                        [
                            'label' => 'Pontos PK',
                            'value' => $char->{config('user.character.columns_profile.pk')},
                        ],
                        [
                            'label' => 'Status de Herói',
                            'value' => $char->{config('user.character.columns_profile.hero')},
                        ],
                    ];
                    ?>

                    <article x-data="{ open: false }"
                        class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21] transition-colors hover:border-[#70583E]">

                        <div class="flex flex-col gap-4 border-b border-white/10 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">

                            <div class="flex min-w-0 flex-1 items-center gap-4">

                                <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-[#80613F] bg-[#101114] p-1 sm:size-24">

                                    <img src="<?= e(avatar($char->Avatar)) ?>"
                                        alt="<?= e($char->Name) ?>"
                                        class="size-full rounded-full object-cover" />

                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-[#C9A77D]">
                                        Personagem à venda
                                    </p>

                                    <h2 class="truncate text-lg font-bold tracking-tight text-white sm:text-xl"
                                        title="<?= e($char->Name) ?>">
                                        <?= e($char->Name) ?>
                                    </h2>

                                    <p class="mt-1 text-xs font-medium text-[#A8A2A0]">
                                        <?= e(config('character.classes')[$char->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="flex items-center justify-between gap-4 border-t border-white/10 pt-4 sm:shrink-0 sm:border-l sm:border-t-0 sm:py-2 sm:pl-5">

                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-wider text-[#969196]">
                                        Preço
                                    </p>

                                    <p class="mt-2 text-xl font-bold tabular-nums tracking-tight text-[#E8C294]">
                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                    </p>

                                    <p class="mt-1 text-xs font-medium text-[#B9A48A]">
                                        <?= e($coin['name']) ?>
                                    </p>

                                </div>

                                <button type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-[#80613F] bg-[#30281F] px-3 py-2 text-xs font-bold text-[#E5BF91] transition-colors hover:border-[#C49B6B] hover:text-white">

                                    <span x-show="!open">
                                        Ver detalhes
                                    </span>

                                    <span x-show="open" x-cloak>
                                        Ocultar
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="p-4 sm:p-5">

                            <div class="mb-3 flex items-center justify-between gap-3">

                                <h3 class="text-xs font-bold uppercase tracking-wider text-[#BFA17E]">
                                    Atributos base
                                </h3>

                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                <?php foreach ($attributes as $attribute): ?>

                                    <div class="min-w-0 rounded-md border border-white/10 bg-[#25262A] p-3">

                                        <p class="truncate text-xs font-semibold text-[#A7A0A0]">
                                            <?= e($attribute['label']) ?>
                                        </p>

                                        <p class="mt-2 truncate text-base font-bold tabular-nums text-[#F0ECE7]">
                                            <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                                        </p>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div x-show="open" x-collapse x-cloak>

                                <div class="mt-5 border-t border-white/10 pt-5">

                                    <h3 class="mb-4 text-xs font-bold uppercase tracking-wider text-[#BFA17E]">
                                        Estatísticas gerais
                                    </h3>

                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                        <?php foreach ($statistics as $index => $stat): ?>

                                            <div class="min-w-0 rounded-md border p-3.5 <?= $index === 1
                                                ? 'border-[#71583C] bg-[#29241F]'
                                                : 'border-white/10 bg-[#25262A]' ?>">

                                                <p class="text-xs font-semibold text-[#A7A0A0]">
                                                    <?= e($stat['label']) ?>
                                                </p>

                                                <p class="mt-3 break-words text-base font-bold <?= $index === 1 ? 'text-[#E8C294]' : 'text-[#F0ECE7]' ?>">

                                                    <?php if ($index === 3): ?>
                                                        <?= e($stat['value']) ?>
                                                    <?php else: ?>
                                                        <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>
                                                    <?php endif; ?>

                                                </p>

                                            </div>

                                        <?php endforeach; ?>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="border-t border-white/10 bg-[#17181B] p-4 sm:px-5">

                            <form action="<?= e(to('plugins.market.character.buy', ['id' => $character->id])) ?>"
                                method="POST"
                                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#989399]">
                                        Valor do personagem
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-[#E8C294]">
                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                        <span class="text-xs font-semibold text-[#C6A078]">
                                            <?= e($coin['name']) ?>
                                        </span>
                                    </p>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 py-2.5 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] sm:w-auto">

                                        Comprar personagem

                                    </button>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center rounded-md border border-white/10 bg-[#292A2F] px-4 py-2.5 text-center text-xs font-semibold text-[#969196] sm:w-auto">
                                        Entre na sua conta para comprar
                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhum personagem encontrado
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Não há personagens disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($characters) && method_exists($characters, 'links')): ?>

            <div class="border-t border-white/10 pt-5">
                <?= $characters->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
