
<?php
$classes = config('character.classes', []);
?>

<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Classe']) ?>

            <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                Escolha uma nova classe para seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-4 py-2 text-xs font-semibold text-[#313636] transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] hover:text-[#202525]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#D7DEDF] bg-[#FFFFFF]">

                <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                        Alteração de Classe
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#6E7576]">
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

                    <div class="flex flex-col items-center border-b border-[#D7DEDF] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#D4DCDD] bg-[#F4F8F8] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#EFF3F3]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[#202525]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#6E7576]">
                            Classe atual
                        </p>

                        <span class="mt-3 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-1.5 text-xs font-semibold text-[#34989D]">
                            <?= e($classes[$character->Class]['name'] ?? 'Não identificada') ?>
                        </span>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="classe"
                            class="block text-xs font-semibold text-[#313636]">

                            Selecione sua nova classe

                        </label>

                        <select
                            name="classe"
                            id="classe"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#C8D0D1] bg-[#FFFFFF] px-3 text-sm text-[#313636] outline-none transition-colors hover:border-[#B5C0C1] focus:border-[#34989D]">

                            <?php foreach ($classes as $key => $classe): ?>

                                <?php if (!empty($classe['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->Class === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#FFFFFF] text-[#313636]">

                                        <?= e($classe['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('classe')): ?>

                            <p class="text-xs text-[#D14B66]">
                                <?= e(error('classe')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#6E7576]">
                            Apenas as classes habilitadas pelo servidor estão disponíveis para seleção.
                        </p>

                    </div>

                    <div class="border-t border-[#D7DEDF] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#308D91] [&>button]:bg-[#CA3558] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#FFFFFF] [&>button]:transition-colors [&>button]:hover:border-[#C94362] [&>button]:hover:bg-[#C94362] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#7D8485]">
                Confira a classe selecionada antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
