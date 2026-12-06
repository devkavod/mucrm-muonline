
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Nickname']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Altere o nome do seu personagem.
            </p>

        </div>

        <a href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>" class="ds-back">&laquo; Voltar ao Personagem</a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#FFFFFF]">
                        Alteração de Nickname
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                        Informe o novo nome que deseja utilizar no personagem.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.nickname.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#D4D4D4] [&_input]:rounded-none [&_input]:border-[#202020] [&_input]:bg-[#0d0d0d] [&_input]:text-[#EFEFEF] [&_input]:focus:border-[#444444]">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-[#1a1a1a] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#444444] bg-[#101010] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#121212]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 max-w-full break-words text-sm font-bold text-[#EFEFEF]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#9A9A9A]">
                            Nickname atual
                        </p>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <?= view('_components.web.input', [
                            'type' => 'text',
                            'label' => 'Novo Nickname',
                            'model' => 'nickname',
                            'placeholder' => 'Digite o novo nickname'
                        ]) ?>

                    </div>

                    <div class="border-t border-[#1a1a1a] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#161616] [&>button]:bg-[#FF6600] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#0D0D0D] [&>button]:transition-colors [&>button]:hover:border-[#444444] [&>button]:hover:bg-[#FF6600] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#8F8F8F]">
                Confira o novo nickname antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
