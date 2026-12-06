
<?php
$classes = config('character.classes', []);
?>

<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Classe']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                Escolha uma nova classe para seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-4 py-2 text-xs font-semibold text-[#D5C3E6] transition-colors hover:border-[#873BEF] hover:bg-[#200B39] hover:text-[#EFE7F7]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#361e4c] bg-[#1a0e25]">

                <div class="border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                        Alteração de Classe
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                        Selecione uma das classes disponíveis para alterar seu personagem.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.classe.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-[#361e4c] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#4e2676] bg-[#20112D] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#241432]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[#EFE7F7]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#9C82B2]">
                            Classe atual
                        </p>

                        <span class="mt-3 border border-[#4e2676] bg-[#200B39] px-3 py-1.5 text-xs font-semibold text-[#873BEF]">
                            <?= e($classes[$character->Class]['name'] ?? 'Não identificada') ?>
                        </span>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="classe"
                            class="block text-xs font-semibold text-[#D5C3E6]">

                            Selecione sua nova classe

                        </label>

                        <select
                            name="classe"
                            id="classe"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#412658] bg-[#1a0e25] px-3 text-sm text-[#D5C3E6] outline-none transition-colors hover:border-[#4e2676] focus:border-[#873BEF]">

                            <?php foreach ($classes as $key => $classe): ?>

                                <?php if (!empty($classe['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->Class === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#1a0e25] text-[#D5C3E6]">

                                        <?= e($classe['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('classe')): ?>

                            <p class="text-xs text-[#FF6B6B]">
                                <?= e(error('classe')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#9C82B2]">
                            Apenas as classes habilitadas pelo servidor estão disponíveis para seleção.
                        </p>

                    </div>

                    <div class="border-t border-[#361e4c] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#29094E] [&>button]:bg-[#6707E7] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#17032F] [&>button]:transition-colors [&>button]:hover:border-[#8637EF] [&>button]:hover:bg-[#8637EF] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#9177A7]">
                Confira a classe selecionada antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
