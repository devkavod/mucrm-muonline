
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Personal ID']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Atualize o Personal ID vinculado à sua conta.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-[#E8C294]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="p-4 sm:p-6">

        <div class="mx-auto max-w-xl space-y-4">

            <?= view('_components.web.alert-message') ?>

            <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="border-b border-white/10 bg-[#25262A] px-5 py-4">

                    <h2 class="text-sm font-bold text-[#F0ECE7]">
                        Atualização de Personal ID
                    </h2>

                    <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                        Informe o novo Personal ID que deseja utilizar em sua conta.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.pid.update')) ?>"
                    method="POST"
                    class="space-y-5 p-5 sm:p-6">

                    <?= csrf() ?>

                    <div>

                        <?= view('_components.web.input', [
                            'type' => 'number',
                            'label' => 'Novo Personal ID',
                            'model' => 'pid',
                            'placeholder' => 'Digite seu novo Personal ID'
                        ]) ?>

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
                Confira o Personal ID informado antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
