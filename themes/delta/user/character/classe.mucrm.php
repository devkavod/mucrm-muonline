
<?php
$classes = config('character.classes', []);
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Classe']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Escolha uma nova classe para seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-[#E8C294]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="p-4 sm:p-6">

        <div class="mx-auto max-w-xl space-y-4">

            <?= view('_components.web.alert-message') ?>

            <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="border-b border-white/10 bg-[#25262A] px-5 py-4">

                    <h2 class="text-sm font-bold text-[#F0ECE7]">
                        Alteração de Classe
                    </h2>

                    <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                        Selecione uma das classes disponíveis para alterar seu personagem.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.classe.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    class="space-y-5 p-5 sm:p-6">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-white/10 pb-5">

                        <div class="flex size-24 items-center justify-center rounded-full border border-[#71583C] bg-[#101114] p-1">

                            <img
                                src="<?= e(avatar($character->Avatar)) ?>"
                                alt="<?= e($character->Name) ?>"
                                class="size-full rounded-full object-cover" />

                        </div>

                        <h3 class="mt-3 text-sm font-bold text-[#F0ECE7]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#969398]">
                            Classe atual
                        </p>

                        <span class="mt-2 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#E8C294]">
                            <?= e($classes[$character->Class]['name'] ?? 'Não identificada') ?>
                        </span>

                    </div>

                    <div class="space-y-2">

                        <label
                            for="classe"
                            class="block text-xs font-semibold text-[#C9C4BE]">

                            Selecione sua nova classe

                        </label>

                        <select
                            name="classe"
                            id="classe"
                            class="h-11 w-full cursor-pointer rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors hover:border-[#806348] focus:border-[#C49B6B]">

                            <?php foreach ($classes as $key => $classe): ?>

                                <?php if (!empty($classe['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->Class === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#25262A] text-[#DDD8D3]">

                                        <?= e($classe['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('classe')): ?>

                            <p class="text-xs text-red-400">
                                <?= e(error('classe')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#969398]">
                            Apenas as classes habilitadas pelo servidor estão disponíveis para seleção.
                        </p>

                    </div>

                    <div class="border-t border-white/10 pt-5">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-md [&>button]:text-sm sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="text-center text-xs leading-5 text-[#77767B]">
                Confira a classe selecionada antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
