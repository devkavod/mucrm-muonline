
<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Mercado de Personagens']) ?>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Explore os personagens disponíveis e encontre o próximo guerreiro para sua jornada.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="border border-[#D7DEDF] bg-[#FFFFFF] p-3 sm:p-4">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">

                <div class="min-w-0 flex-1">

                    <label for="market-search"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                        Buscar personagem
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="market-search"
                        value="<?= e(request('search')) ?>"
                        placeholder="Nome do personagem"
                        class="h-11 w-full min-w-0 border border-[#C8D0D1] bg-[#F0F4F5] px-3 text-sm text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] hover:border-[#B5C0C1] focus:border-[#34989D]" />

                </div>

                <div class="w-full sm:w-40">

                    <label for="market-order"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                        Ordenar por
                    </label>

                    <select
                        name="order"
                        id="market-order"
                        class="h-11 w-full border border-[#C8D0D1] bg-[#F0F4F5] px-3 text-sm text-[#3D4445] outline-none transition-colors focus:border-[#34989D]">

                        <option value="price_asc" <?= request('order') == 'price_asc' ? 'selected' : '' ?>>
                            Menor preço
                        </option>

                        <option value="price_desc" <?= request('order') == 'price_desc' ? 'selected' : '' ?>>
                            Maior preço
                        </option>

                    </select>

                </div>

                <button type="submit"
                    class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[#CA3558] px-5 py-2.5 text-sm font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362] sm:w-auto">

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
                        class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] transition-colors hover:border-[#B5C0C1]">

                        <div class="flex flex-col gap-4 border-b border-[#D7DEDF] bg-[#F0F4F5] p-3 sm:flex-row sm:items-center sm:justify-between sm:p-4">

                            <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">

                                <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden border border-[#D1D9DA] bg-[#DBE4E4] sm:size-24">

                                    <img
                                        src="<?= e(avatar($char->Avatar)) ?>"
                                        alt="<?= e($char->Name) ?>"
                                        loading="lazy"
                                        class="size-full object-cover" />

                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="mb-2 text-xs font-semibold uppercase text-[#34989D]">
                                        Personagem à venda
                                    </p>

                                    <h2 class="truncate text-base font-bold text-[#202525] sm:text-lg"
                                        title="<?= e($char->Name) ?>">

                                        <?= e($char->Name) ?>

                                    </h2>

                                    <p class="mt-2 truncate text-xs font-medium text-[#6E7576]">
                                        <?= e(config('character.classes')[$char->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="flex min-w-0 items-center justify-between gap-3 border-t border-[#DEE5E6] pt-4 sm:shrink-0 sm:flex-col sm:items-end sm:gap-2 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                                <div class="min-w-0 sm:text-right">

                                    <p class="text-xs font-semibold uppercase text-[#6E7576]">
                                        Preço
                                    </p>

                                    <p class="mt-1 break-all text-lg font-bold tabular-nums text-[#34989D]">
                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                    </p>

                                    <p class="mt-1 text-xs font-semibold text-[#6E7576]">
                                        <?= e($coin['name']) ?>
                                    </p>

                                </div>

                                <button type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="inline-flex min-h-9 shrink-0 cursor-pointer items-center justify-center border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2 text-xs font-bold uppercase text-[#34989D] transition-colors hover:border-[#34989D] hover:bg-[#CA3558] hover:text-[#FFFFFF]">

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

                                <h3 class="text-sm font-semibold uppercase tracking-wide text-[#6E7576]">
                                    Atributos base
                                </h3>

                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                <?php foreach ($attributes as $attribute): ?>

                                    <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3">

                                        <p class="truncate text-xs font-medium text-[#6E7576]">
                                            <?= e($attribute['label']) ?>
                                        </p>

                                        <p class="mt-2 break-all text-base font-bold tabular-nums text-[#202525]">
                                            <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                                        </p>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div x-show="open" x-collapse x-cloak>

                                <div class="mt-5 border-t border-[#DEE5E6] pt-5">

                                    <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-[#6E7576]">
                                        Estatísticas gerais
                                    </h3>

                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                        <?php foreach ($statistics as $index => $stat): ?>

                                            <div class="min-w-0 border p-3 <?= $index === 1
                                                ? 'border-[#D4DCDD] bg-[#EFF4F5]'
                                                : 'border-[#DEE5E6] bg-[#EFF3F3]' ?>">

                                                <p class="text-xs font-medium <?= $index === 1 ? 'text-[#34989D]' : 'text-[#6E7576]' ?>">
                                                    <?= e($stat['label']) ?>
                                                </p>

                                                <p class="mt-3 break-all text-base font-bold tabular-nums <?= $index === 1 ? 'text-[#34989D]' : 'text-[#202525]' ?>">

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

                        <div class="border-t border-[#D7DEDF] bg-[#F4F8F8] p-3 sm:p-4">

                            <form
                                action="<?= e(to('plugins.market.character.buy', ['id' => $character->id])) ?>"
                                method="POST"
                                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#6E7576]">
                                        Valor do personagem
                                    </p>

                                    <p class="mt-2 break-words text-sm font-bold text-[#34989D]">

                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>

                                        <span class="text-xs font-semibold text-[#6E7576]">
                                            <?= e($coin['name']) ?>
                                        </span>

                                    </p>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[#CA3558] px-5 py-3 text-sm font-bold uppercase text-[#FFFFFF] transition-colors hover:bg-[#C94362] active:bg-[#CF3055] sm:w-auto">

                                        Comprar personagem

                                    </button>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-4 py-3 text-center text-xs font-semibold text-[#6E7576] sm:w-auto">

                                        Entre na sua conta para comprar

                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#D7DEDF] bg-[#FFFFFF] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#3D4445]">
                    Nenhum personagem encontrado
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#6E7576]">
                    Não há personagens disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($characters) && method_exists($characters, 'links')): ?>

            <div class="border-t border-[#D7DEDF] pt-5">
                <?= $characters->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
