
<?php
$maps = config('map', []);
?>

<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Mover Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                Escolha um novo mapa para transferir seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-4 py-2 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-text)]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                <div class="border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
                        Transferência de Personagem
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                        Selecione um dos mapas disponíveis para realizar a transferência.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.move.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-[var(--ml-line)] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[var(--ml-wood-edge)] bg-[var(--ml-panel)] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[var(--ml-surface)]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[var(--ml-text)]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[var(--ml-mute)]">
                            Localização atual
                        </p>

                        <span class="mt-3 inline-flex max-w-full items-center border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-1.5 text-center text-xs font-semibold text-[var(--ml-gold)]">
                            <?= e($maps[$character->MapNumber]['name'] ?? 'Mapa não identificado') ?>
                        </span>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="move"
                            class="block text-xs font-semibold text-[#d7d2c8]">

                            Selecione o novo mapa

                        </label>

                        <select
                            name="move"
                            id="move"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[#d7d2c8] outline-none transition-colors hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]">

                            <?php foreach ($maps as $key => $move): ?>

                                <?php if (!empty($move['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->MapNumber === (string) $key ? 'selected' : '' ?>
                                        class="bg-[var(--ml-surface)] text-[#d7d2c8]">

                                        <?= e($move['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('move')): ?>

                            <p class="text-xs text-[#F65151]">
                                <?= e(error('move')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[var(--ml-mute)]">
                            Apenas os mapas habilitados pelo servidor estão disponíveis para transferência.
                        </p>

                    </div>

                    <div class="border-t border-[var(--ml-line)] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[var(--ml-accent)] [&>button]:bg-[var(--ml-accent)] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[var(--ml-on-accent)] [&>button]:transition-colors [&>button]:hover:border-[var(--ml-accent-deep)] [&>button]:hover:bg-[var(--ml-accent-deep)] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Mover Personagem'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[var(--ml-mute)]">
                Confira o mapa selecionado antes de confirmar a transferência.
            </p>

        </div>

    </div>

</section>
