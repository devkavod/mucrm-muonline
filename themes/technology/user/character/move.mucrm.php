
<?php
$maps = config('map', []);
?>

<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Mover Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Escolha um novo mapa para transferir seu personagem.
            </p>

        </div>

        <a href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>" class="tc-back">&laquo; Voltar ao Personagem</a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                        Transferência de Personagem
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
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

                    <div class="flex flex-col items-center border-b border-[#1a1a1a] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#191919] bg-[#101010] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#121212]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[#EFEFEF]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#9A9A9A]">
                            Localização atual
                        </p>

                        <span class="mt-3 inline-flex max-w-full items-center text-center text-xs font-semibold text-[#4EA4A5]">
                            <?= e($maps[$character->MapNumber]['name'] ?? 'Mapa não identificado') ?>
                        </span>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="move"
                            class="block text-xs font-semibold text-[#D4D4D4]">

                            Selecione o novo mapa

                        </label>

                        <select
                            name="move"
                            id="move"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#202020] bg-[#0d0d0d] px-3 text-sm text-[#D4D4D4] outline-none transition-colors hover:border-[#191919] focus:border-[#4EA4A5]">

                            <?php foreach ($maps as $key => $move): ?>

                                <?php if (!empty($move['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->MapNumber === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#0d0d0d] text-[#D4D4D4]">

                                        <?= e($move['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('move')): ?>

                            <p class="text-xs text-[#FF6B6B]">
                                <?= e(error('move')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#9A9A9A]">
                            Apenas os mapas habilitados pelo servidor estão disponíveis para transferência.
                        </p>

                    </div>

                    <div class="border-t border-[#1a1a1a] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#161616] [&>button]:bg-[#4EA4A5] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#0D0D0D] [&>button]:transition-colors [&>button]:hover:border-[#4EA4A5] [&>button]:hover:bg-[#4EA4A5] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Mover Personagem'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#8F8F8F]">
                Confira o mapa selecionado antes de confirmar a transferência.
            </p>

        </div>

    </div>

</section>
