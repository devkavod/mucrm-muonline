
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
            Mercado de Personagens
        </h1>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Explore os personagens disponíveis e encontre o próximo guerreiro para sua jornada.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 sm:p-4">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">

                <div class="min-w-0 flex-1">

                    <label for="market-search"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                        Buscar personagem
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="market-search"
                        value="<?= e(request('search')) ?>"
                        placeholder="Nome do personagem"
                        class="h-11 w-full min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[var(--ml-text)] outline-none transition-colors placeholder:text-[#7a756c] hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]" />

                </div>

                <div class="w-full sm:w-40">

                    <label for="market-order"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                        Ordenar por
                    </label>

                    <select
                        name="order"
                        id="market-order"
                        class="h-11 w-full border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[var(--ml-text)] outline-none transition-colors focus:border-[var(--ml-accent)]">

                        <option value="price_asc" <?= request('order') == 'price_asc' ? 'selected' : '' ?>>
                            Menor preço
                        </option>

                        <option value="price_desc" <?= request('order') == 'price_desc' ? 'selected' : '' ?>>
                            Maior preço
                        </option>

                    </select>

                </div>

                <button type="submit"
                    class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[var(--ml-accent)] px-5 py-2.5 text-sm font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] sm:w-auto">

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
                        class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] transition-colors hover:border-[var(--ml-wood-edge)]">

                        <div class="flex flex-col gap-4 border-b border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 sm:flex-row sm:items-center sm:justify-between sm:p-4">

                            <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">

                                <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden border border-[var(--ml-line)] bg-[var(--ml-line)] sm:size-24">

                                    <img
                                        src="<?= e(avatar($char->Avatar)) ?>"
                                        alt="<?= e($char->Name) ?>"
                                        loading="lazy"
                                        class="size-full object-cover" />

                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="mb-2 text-xs font-semibold uppercase text-[var(--ml-gold)]">
                                        Personagem à venda
                                    </p>

                                    <h2 class="truncate text-base font-bold text-[var(--ml-text)] sm:text-lg"
                                        title="<?= e($char->Name) ?>">

                                        <?= e($char->Name) ?>

                                    </h2>

                                    <p class="mt-2 truncate text-xs font-medium text-[var(--ml-mute)]">
                                        <?= e(config('character.classes')[$char->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="flex min-w-0 items-center justify-between gap-3 border-t border-[var(--ml-line)] pt-4 sm:shrink-0 sm:flex-col sm:items-end sm:gap-2 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                                <div class="min-w-0 sm:text-right">

                                    <p class="text-xs font-semibold uppercase text-[var(--ml-mute)]">
                                        Preço
                                    </p>

                                    <p class="mt-1 break-all text-lg font-bold tabular-nums text-[var(--ml-gold)]">
                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                    </p>

                                    <p class="mt-1 text-xs font-semibold text-[var(--ml-mute)]">
                                        <?= e($coin['name']) ?>
                                    </p>

                                </div>

                                <button type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="inline-flex min-h-9 shrink-0 cursor-pointer items-center justify-center border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-2 text-xs font-bold uppercase text-[var(--ml-gold)] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-accent)] hover:text-[var(--ml-on-accent)]">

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

                                <h3 class="text-sm font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                                    Atributos base
                                </h3>

                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                <?php foreach ($attributes as $attribute): ?>

                                    <div class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3">

                                        <p class="truncate text-xs font-medium text-[var(--ml-mute)]">
                                            <?= e($attribute['label']) ?>
                                        </p>

                                        <p class="mt-2 break-all text-base font-bold tabular-nums text-[var(--ml-text)]">
                                            <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                                        </p>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div x-show="open" x-collapse x-cloak>

                                <div class="mt-5 border-t border-[var(--ml-line)] pt-5">

                                    <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                                        Estatísticas gerais
                                    </h3>

                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                        <?php foreach ($statistics as $index => $stat): ?>

                                            <div class="min-w-0 border p-3 <?= $index === 1
                                                ? 'border-[var(--ml-wood-edge)] bg-[var(--ml-wood)]'
                                                : 'border-[var(--ml-line)] bg-[var(--ml-surface)]' ?>">

                                                <p class="text-xs font-medium <?= $index === 1 ? 'text-[var(--ml-gold)]' : 'text-[var(--ml-mute)]' ?>">
                                                    <?= e($stat['label']) ?>
                                                </p>

                                                <p class="mt-3 break-all text-base font-bold tabular-nums <?= $index === 1 ? 'text-[var(--ml-gold)]' : 'text-[var(--ml-text)]' ?>">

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

                        <div class="border-t border-[var(--ml-line)] bg-[var(--ml-panel)] p-3 sm:p-4">

                            <form
                                action="<?= e(to('plugins.market.character.buy', ['id' => $character->id])) ?>"
                                method="POST"
                                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[var(--ml-mute)]">
                                        Valor do personagem
                                    </p>

                                    <p class="mt-2 break-words text-sm font-bold text-[var(--ml-gold)]">

                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>

                                        <span class="text-xs font-semibold text-[var(--ml-mute)]">
                                            <?= e($coin['name']) ?>
                                        </span>

                                    </p>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[var(--ml-accent)] px-5 py-3 text-sm font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] active:bg-[#1e7a2c] sm:w-auto">

                                        Comprar personagem

                                    </button>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-4 py-3 text-center text-xs font-semibold text-[var(--ml-mute)] sm:w-auto">

                                        Entre na sua conta para comprar

                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[var(--ml-text)]">
                    Nenhum personagem encontrado
                </h3>

                <p class="mt-3 text-xs leading-5 text-[var(--ml-mute)]">
                    Não há personagens disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($characters) && method_exists($characters, 'links')): ?>

            <div class="border-t border-[var(--ml-line)] pt-5">
                <?= $characters->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
