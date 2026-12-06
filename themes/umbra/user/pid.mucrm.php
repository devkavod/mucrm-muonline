
<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Personal ID']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                Atualize o Personal ID vinculado à sua conta.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-4 py-2 text-xs font-semibold text-[#D5C3E6] transition-colors hover:border-[#873BEF] hover:bg-[#200B39] hover:text-[#EFE7F7]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#361e4c] bg-[#1a0e25]">

                <div class="border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                        Atualização de Personal ID
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                        Informe o novo Personal ID que deseja utilizar em sua conta.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.pid.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#D5C3E6] [&_input]:rounded-none [&_input]:border-[#412658] [&_input]:bg-[#1a0e25] [&_input]:text-[#EFE7F7] [&_input]:focus:border-[#873BEF]">

                    <?= csrf() ?>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'number',
                            'label' => 'Novo Personal ID',
                            'model' => 'pid',
                            'placeholder' => 'Digite seu novo Personal ID'
                        ]) ?>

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
                Confira o Personal ID informado antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
