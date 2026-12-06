
<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Senha']) ?>

            <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                Atualize sua senha para manter sua conta protegida.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-4 py-2 text-xs font-semibold text-[#313636] transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] hover:text-[#202525]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#D7DEDF] bg-[#FFFFFF]">

                <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                        Atualização de Senha
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                        Informe sua senha atual e escolha uma nova senha para sua conta.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.password.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#313636] [&_input]:rounded-none [&_input]:border-[#C8D0D1] [&_input]:bg-[#FFFFFF] [&_input]:text-[#202525] [&_input]:focus:border-[#34989D]">

                    <?= csrf() ?>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'password',
                            'label' => 'Senha Atual',
                            'model' => 'old_password',
                            'placeholder' => 'Digite sua senha atual'
                        ]) ?>

                    </div>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'password',
                            'label' => 'Nova Senha',
                            'model' => 'password',
                            'placeholder' => 'Digite sua nova senha'
                        ]) ?>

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
                Escolha uma senha segura e não compartilhe seus dados de acesso.
            </p>

        </div>

    </div>

</section>
