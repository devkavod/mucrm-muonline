
<?php
$maps = config('map', []);
?>

<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Mover Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                Escolha um novo mapa para transferir seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#263244] bg-[#121821] px-4 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] hover:text-[#E8EEF6]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#263244] bg-[#121821]">

                <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                        Transferência de Personagem
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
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

                    <div class="flex flex-col items-center border-b border-[#263244] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#335069] bg-[#161D28] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#19212D]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[#E8EEF6]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#8A97AA]">
                            Localização atual
                        </p>

                        <span class="mt-3 inline-flex max-w-full items-center border border-[#335069] bg-[#0E2A36] px-3 py-1.5 text-center text-xs font-semibold text-[#38D3F2]">
                            <?= e($maps[$character->MapNumber]['name'] ?? 'Mapa não identificado') ?>
                        </span>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="move"
                            class="block text-xs font-semibold text-[#C9D3E0]">

                            Selecione o novo mapa

                        </label>

                        <select
                            name="move"
                            id="move"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#2E3B50] bg-[#121821] px-3 text-sm text-[#C9D3E0] outline-none transition-colors hover:border-[#335069] focus:border-[#38D3F2]">

                            <?php foreach ($maps as $key => $move): ?>

                                <?php if (!empty($move['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->MapNumber === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#121821] text-[#C9D3E0]">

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

                        <p class="text-xs leading-5 text-[#8A97AA]">
                            Apenas os mapas habilitados pelo servidor estão disponíveis para transferência.
                        </p>

                    </div>

                    <div class="border-t border-[#263244] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#0E3A4A] [&>button]:bg-[#16B4D8] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#06222C] [&>button]:transition-colors [&>button]:hover:border-[#3CCBEA] [&>button]:hover:bg-[#3CCBEA] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Mover Personagem'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#7F8C9F]">
                Confira o mapa selecionado antes de confirmar a transferência.
            </p>

        </div>

    </div>

</section>
