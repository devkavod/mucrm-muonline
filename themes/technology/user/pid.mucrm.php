
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Personal ID']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Atualize o Personal ID vinculado à sua conta.
            </p>

        </div>

        <a href="<?= e(to('user.panel')) ?>" class="tc-back">&laquo; Voltar à Minha Conta</a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                        Atualização de Personal ID
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                        Informe o novo Personal ID que deseja utilizar em sua conta.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.pid.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#D4D4D4] [&_input]:rounded-none [&_input]:border-[#202020] [&_input]:bg-[#0d0d0d] [&_input]:text-[#EFEFEF] [&_input]:focus:border-[#4EA4A5]">

                    <?= csrf() ?>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'number',
                            'label' => 'Novo Personal ID',
                            'model' => 'pid',
                            'placeholder' => 'Digite seu novo Personal ID'
                        ]) ?>

                    </div>

                    <div class="border-t border-[#1a1a1a] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#161616] [&>button]:bg-[#4EA4A5] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#0D0D0D] [&>button]:transition-colors [&>button]:hover:border-[#4EA4A5] [&>button]:hover:bg-[#4EA4A5] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#8F8F8F]">
                Confira o Personal ID informado antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
