
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Email']) ?>

            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                Atualize o endereço de email vinculado à sua conta.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#263244] bg-[#121821] px-4 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] hover:text-[#E8EEF6]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#263244] bg-[#121821]">

                <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                        Atualização de Email
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                        Informe seu email atual e o novo endereço que deseja utilizar.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.email.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#C9D3E0] [&_input]:rounded-none [&_input]:border-[#2E3B50] [&_input]:bg-[#121821] [&_input]:text-[#E8EEF6] [&_input]:focus:border-[#38D3F2]">

                    <?= csrf() ?>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'email',
                            'label' => 'Email Atual',
                            'model' => 'old_email',
                            'placeholder' => 'Digite seu email atual'
                        ]) ?>

                    </div>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'email',
                            'label' => 'Novo Email',
                            'model' => 'email',
                            'placeholder' => 'Digite seu novo email'
                        ]) ?>

                    </div>

                    <div class="border-t border-[#263244] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#0E3A4A] [&>button]:bg-[#16B4D8] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#06222C] [&>button]:transition-colors [&>button]:hover:border-[#3CCBEA] [&>button]:hover:bg-[#3CCBEA] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#7F8C9F]">
                Confira se o novo endereço de email foi digitado corretamente.
            </p>

        </div>

    </div>

</section>
