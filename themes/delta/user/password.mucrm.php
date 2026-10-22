
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Senha']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Atualize sua senha para manter sua conta protegida.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#3C3C39] bg-[#252424] px-4 py-2 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-white">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#3C3C39] bg-[#171717]">

                <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                        Atualização de Senha
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                        Informe sua senha atual e escolha uma nova senha para sua conta.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.password.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#C5C6BE] [&_input]:rounded-none [&_input]:border-[#3E3E3E] [&_input]:bg-[#252424] [&_input]:text-white [&_input]:focus:border-[#0D74BC]">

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

                    <div class="border-t border-[#3C3C39] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#044573] [&>button]:bg-[#044573] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-white [&>button]:transition-colors [&>button]:hover:border-[#1167A4] [&>button]:hover:bg-[#1167A4] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#858585]">
                Escolha uma senha segura e não compartilhe seus dados de acesso.
            </p>

        </div>

    </div>

</section>
