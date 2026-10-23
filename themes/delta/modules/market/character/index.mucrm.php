
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
            Mercado de Personagens
        </h1>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Explore os personagens disponíveis e encontre o próximo guerreiro para sua jornada.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="border border-[#3C3C39] bg-[#171717] p-3 sm:p-4">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">

                <div class="min-w-0 flex-1">

                    <label for="market-search"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                        Buscar personagem
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="market-search"
                        value="<?= e(request('search')) ?>"
                        placeholder="Nome do personagem"
                        class="h-11 w-full min-w-0 border border-[#3E3E3E] bg-[#2A2929] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#737376] hover:border-[#555555] focus:border-[#0D74BC]" />

                </div>

                <div class="w-full sm:w-40">

                    <label for="market-order"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                        Ordenar por
                    </label>

                    <select
                        name="order"
                        id="market-order"
                        class="h-11 w-full border border-[#3E3E3E] bg-[#2A2929] px-3 text-sm text-[#D5D5D5] outline-none transition-colors focus:border-[#0D74BC]">

                        <option value="price_asc" <?= request('order') == 'price_asc' ? 'selected' : '' ?>>
                            Menor preço
                        </option>

                        <option value="price_desc" <?= request('order') == 'price_desc' ? 'selected' : '' ?>>
                            Maior preço
                        </option>

                    </select>

                </div>

                <button type="submit"
                    class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[#044573] px-5 py-2.5 text-sm font-bold uppercase text-white transition-colors hover:bg-[#1167A4] sm:w-auto">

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
                        class="min-w-0 border border-[#3C3C39] bg-[#171717] transition-colors hover:border-[#555555]">

                        <div class="flex flex-col gap-4 border-b border-[#3C3C39] bg-[#1C1B1B] p-3 sm:flex-row sm:items-center sm:justify-between sm:p-4">

                            <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">

                                <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden border border-[#403F3F] bg-[#333333] sm:size-24">

                                    <img
                                        src="<?= e(avatar($char->Avatar)) ?>"
                                        alt="<?= e($char->Name) ?>"
                                        loading="lazy"
                                        class="size-full object-cover" />

                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="mb-2 text-xs font-semibold uppercase text-[#0D96F1]">
                                        Personagem à venda
                                    </p>

                                    <h2 class="truncate text-base font-bold text-white sm:text-lg"
                                        title="<?= e($char->Name) ?>">

                                        <?= e($char->Name) ?>

                                    </h2>

                                    <p class="mt-2 truncate text-xs font-medium text-[#A3A3A3]">
                                        <?= e(config('character.classes')[$char->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="flex min-w-0 items-center justify-between gap-3 border-t border-[#353535] pt-4 sm:shrink-0 sm:flex-col sm:items-end sm:gap-2 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                                <div class="min-w-0 sm:text-right">

                                    <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                        Preço
                                    </p>

                                    <p class="mt-1 break-all text-lg font-bold tabular-nums text-[#BAD8ED]">
                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                    </p>

                                    <p class="mt-1 text-xs font-semibold text-[#9D9D9D]">
                                        <?= e($coin['name']) ?>
                                    </p>

                                </div>

                                <button type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="inline-flex min-h-9 shrink-0 cursor-pointer items-center justify-center border border-[#244B65] bg-[#092F4A] px-3 py-2 text-xs font-bold uppercase text-[#BAD8ED] transition-colors hover:border-[#0D74BC] hover:bg-[#044573] hover:text-white">

                                    <span x-show="!open">
                                        Ver detalhes
                                    </span>

                                    <span x-show="open" x-cloak>
                                        Ocultar
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="p-3 sm:p-4">

                            <div class="mb-3 flex items-center justify-between gap-3">

                                <h3 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                    Atributos base
                                </h3>

                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                <?php foreach ($attributes as $attribute): ?>

                                    <div class="min-w-0 border border-[#353535] bg-[#201F1F] p-3">

                                        <p class="truncate text-xs font-medium text-[#9D9D9D]">
                                            <?= e($attribute['label']) ?>
                                        </p>

                                        <p class="mt-2 break-all text-base font-bold tabular-nums text-white">
                                            <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                                        </p>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div x-show="open" x-collapse x-cloak>

                                <div class="mt-5 border-t border-[#353535] pt-5">

                                    <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                        Estatísticas gerais
                                    </h3>

                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                        <?php foreach ($statistics as $index => $stat): ?>

                                            <div class="min-w-0 border p-3 <?= $index === 1
                                                ? 'border-[#244B65] bg-[#102432]'
                                                : 'border-[#353535] bg-[#201F1F]' ?>">

                                                <p class="text-xs font-medium <?= $index === 1 ? 'text-[#BAD8ED]' : 'text-[#9D9D9D]' ?>">
                                                    <?= e($stat['label']) ?>
                                                </p>

                                                <p class="mt-3 break-all text-base font-bold tabular-nums <?= $index === 1 ? 'text-[#BAD8ED]' : 'text-white' ?>">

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

                        <div class="border-t border-[#3C3C39] bg-[#101010] p-3 sm:p-4">

                            <form
                                action="<?= e(to('plugins.market.character.buy', ['id' => $character->id])) ?>"
                                method="POST"
                                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#9D9D9D]">
                                        Valor do personagem
                                    </p>

                                    <p class="mt-2 break-words text-sm font-bold text-[#BAD8ED]">

                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>

                                        <span class="text-xs font-semibold text-[#A3A3A3]">
                                            <?= e($coin['name']) ?>
                                        </span>

                                    </p>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[#044573] px-5 py-3 text-sm font-bold uppercase text-white transition-colors hover:bg-[#1167A4] active:bg-[#033858] sm:w-auto">

                                        Comprar personagem

                                    </button>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center border border-[#3C3C39] bg-[#252424] px-4 py-3 text-center text-xs font-semibold text-[#9D9D9D] sm:w-auto">

                                        Entre na sua conta para comprar

                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#3C3C39] bg-[#171717] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#D5D5D5]">
                    Nenhum personagem encontrado
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#9D9D9D]">
                    Não há personagens disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($characters) && method_exists($characters, 'links')): ?>

            <div class="border-t border-[#3C3C39] pt-5">
                <?= $characters->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
