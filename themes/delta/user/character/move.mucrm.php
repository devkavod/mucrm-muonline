
<?php
$maps = config('map', []);
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Mover Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Escolha um novo mapa para transferir seu personagem.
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
                        Transferência de Personagem
                    </h2>

                    <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                        Selecione um dos mapas disponíveis para realizar a transferência.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.move.update', [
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
                            Localização atual
                        </p>

                        <span class="mt-2 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#E8C294]">
                            <?= e($maps[$character->MapNumber]['name'] ?? 'Mapa não identificado') ?>
                        </span>

                    </div>

                    <div class="space-y-2">

                        <label
                            for="move"
                            class="block text-xs font-semibold text-[#C9C4BE]">

                            Selecione o novo mapa

                        </label>

                        <select
                            name="move"
                            id="move"
                            class="h-11 w-full cursor-pointer rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors hover:border-[#806348] focus:border-[#C49B6B]">

                            <?php foreach ($maps as $key => $move): ?>

                                <?php if (!empty($move['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->MapNumber === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#25262A] text-[#DDD8D3]">

                                        <?= e($move['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('move')): ?>

                            <p class="text-xs text-red-400">
                                <?= e(error('move')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#969398]">
                            Apenas os mapas habilitados pelo servidor estão disponíveis para transferência.
                        </p>

                    </div>

                    <div class="border-t border-white/10 pt-5">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-md [&>button]:text-sm sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Mover Personagem'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="text-center text-xs leading-5 text-[#77767B]">
                Confira o mapa selecionado antes de confirmar a transferência.
            </p>

        </div>

    </div>

</section>
