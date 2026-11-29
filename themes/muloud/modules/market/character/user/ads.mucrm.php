
<section class="overflow-hidden rounded-xl border border-[var(--ml-line)] bg-[var(--ml-panel-2)] font-sans text-[var(--ml-text)]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[var(--ml-line)] bg-[var(--ml-surface)] px-5 py-4 sm:px-6">

        <div>
            <?= view('_components.web.title', ['title' => 'Meus Anúncios']) ?>

            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                Gerencie os personagens anunciados no mercado.
            </p>
        </div>

        <a href="<?= e(to('plugins.market.character.index')) ?>"
            class="inline-flex min-h-10 items-center justify-center rounded-md border border-[var(--ml-line)] bg-[var(--ml-surface)] px-4 py-2 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:text-[var(--ml-text)]">
            Voltar ao mercado
        </a>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <?php if (count($characters ?? []) > 0): ?>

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
                    class="overflow-hidden rounded-lg border border-[var(--ml-line)] bg-[var(--ml-surface)] transition-colors hover:border-[var(--ml-wood-edge)]">

                    <div class="flex flex-col gap-5 p-4 sm:p-5 lg:flex-row lg:items-center">

                        <div class="flex min-w-0 flex-1 items-center gap-4">

                            <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-[var(--ml-wood-edge)] bg-[var(--ml-panel)] p-1 sm:size-24">

                                <img src="<?= e(avatar($char->Avatar)) ?>"
                                    alt="<?= e($char->Name) ?>"
                                    class="size-full rounded-full object-cover" />

                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-[var(--ml-gold)]">
                                    Personagem anunciado
                                </p>

                                <h2 class="truncate text-lg font-bold tracking-tight text-[var(--ml-text)] sm:text-xl"
                                    title="<?= e($char->Name) ?>">
                                    <?= e($char->Name) ?>
                                </h2>

                                <p class="mt-1 text-xs font-medium text-[#cfc8ba]">
                                    <?= e(config('character.classes')[$char->Class]['name']) ?>
                                </p>

                            </div>

                        </div>

                        <div class="flex flex-wrap items-center gap-4 border-t border-[var(--ml-line)] pt-4 lg:justify-end lg:border-l lg:border-t-0 lg:py-2 lg:pl-5">

                            <div class="min-w-0 flex-1 lg:flex-none">

                                <p class="text-xs font-semibold uppercase tracking-wider text-[var(--ml-mute)]">
                                    Preço anunciado
                                </p>

                                <p class="mt-2 text-xl font-bold tabular-nums tracking-tight text-[var(--ml-gold)]">
                                    <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                </p>

                            </div>

                            <button type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-[var(--ml-wood-edge)] bg-[var(--ml-surface)] px-4 py-2 text-xs font-bold text-[var(--ml-gold)] transition-colors hover:border-[var(--ml-wood-edge)] hover:bg-[var(--ml-surface)] hover:text-[var(--ml-text)]">

                                <span x-show="!open">
                                    Ver estatísticas
                                </span>

                                <span x-show="open" x-cloak>
                                    Ocultar estatísticas
                                </span>

                            </button>

                        </div>

                    </div>

                    <div x-show="open" x-collapse x-cloak
                        class="border-t border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                        <div class="space-y-6 p-4 sm:p-5">

                            <section>

                                <div class="mb-4">

                                    <h3 class="text-sm font-bold text-[var(--ml-text)]">
                                        Atributos do personagem
                                    </h3>

                                    <p class="mt-1 text-xs text-[var(--ml-mute)]">
                                        Distribuição dos pontos de atributos.
                                    </p>

                                </div>

                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                    <?php foreach ($attributes as $attribute): ?>

                                        <div class="min-w-0 rounded-md border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3.5">

                                            <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#cfc8ba]">
                                                <?= e($attribute['label']) ?>
                                            </p>

                                            <p class="mt-3 truncate text-lg font-bold tabular-nums text-[var(--ml-text)]">
                                                <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                                            </p>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            </section>

                            <section class="border-t border-[var(--ml-line)] pt-5">

                                <div class="mb-4">

                                    <h3 class="text-sm font-bold text-[var(--ml-text)]">
                                        Estatísticas gerais
                                    </h3>

                                    <p class="mt-1 text-xs text-[var(--ml-mute)]">
                                        Progresso e informações do personagem.
                                    </p>

                                </div>

                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                    <?php foreach ($statistics as $index => $stat): ?>

                                        <div class="min-w-0 rounded-md border p-3.5
                                            <?= $index === 1
                                                ? 'border-[var(--ml-line)] bg-[var(--ml-surface)]'
                                                : 'border-[var(--ml-line)] bg-[var(--ml-surface)]' ?>">

                                            <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#cfc8ba]">
                                                <?= e($stat['label']) ?>
                                            </p>

                                            <p class="mt-3 break-words text-base font-bold
                                                <?= $index === 1 ? 'text-[var(--ml-gold)]' : 'text-[var(--ml-text)]' ?>">

                                                <?php if ($index === 3): ?>
                                                    <?= e($stat['value']) ?>
                                                <?php else: ?>
                                                    <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>
                                                <?php endif; ?>

                                            </p>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            </section>

                        </div>

                    </div>

                    <div class="border-t border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-4 sm:px-5">

                        <form action="<?= e(to('plugins.market.character.delete', ['id' => $character->id])) ?>"
                            method="POST"
                            class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                            <?= csrf() ?>
                            <?= method('DELETE') ?>

                            <div class="min-w-0 flex-1">

                                <label for="price-<?= e($character->id) ?>"
                                    class="mb-2 block text-xs font-semibold text-[#cfc8ba]">
                                    Valor anunciado
                                </label>

                                <input type="number"
                                    id="price-<?= e($character->id) ?>"
                                    name="price"
                                    value="<?= e($character->price) ?>"
                                    disabled
                                    class="h-10 w-full max-w-xs rounded-md border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm font-semibold text-[var(--ml-text)] outline-none disabled:opacity-80" />

                            </div>

                            <button type="submit"
                                class="inline-flex min-h-10 w-full shrink-0 cursor-pointer items-center justify-center rounded-md border border-red-500/30 bg-red-500/[0.07] px-5 py-2.5 text-xs font-bold text-red-300 transition-colors hover:border-red-500/50 hover:bg-red-500/15 sm:w-auto">

                                Remover da venda

                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="rounded-lg border border-[var(--ml-line)] bg-[var(--ml-surface)] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[var(--ml-text)]">
                    Nenhum anúncio encontrado
                </h3>

                <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                    Você ainda não possui personagens anunciados no mercado.
                </p>

                <a href="<?= e(to('plugins.market.character.index')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center rounded-md border border-[var(--ml-wood-edge)] bg-[var(--ml-accent)] px-5 py-2.5 text-xs font-bold text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)]">

                    Acessar mercado

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>
