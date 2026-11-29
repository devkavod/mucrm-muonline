
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Email']) ?>

            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                Atualize o endereço de email vinculado à sua conta.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#E4DDD2] bg-[#FFFFFF] px-4 py-2 text-xs font-semibold text-[#3B332C] transition-colors hover:border-[#B3261E] hover:bg-[#FBEFE9] hover:text-[#2A211B]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#E4DDD2] bg-[#FFFFFF]">

                <div class="border-b border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#B3261E]">
                        Atualização de Email
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                        Informe seu email atual e o novo endereço que deseja utilizar.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.email.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#3B332C] [&_input]:rounded-none [&_input]:border-[#D8CFC1] [&_input]:bg-[#FFFFFF] [&_input]:text-[#2A211B] [&_input]:focus:border-[#B3261E]">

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

                    <div class="border-t border-[#E4DDD2] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#9B2A1F] [&>button]:bg-[#B3832F] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#2A1A08] [&>button]:transition-colors [&>button]:hover:border-[#C99A43] [&>button]:hover:bg-[#C99A43] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#8A8178]">
                Confira se o novo endereço de email foi digitado corretamente.
            </p>

        </div>

    </div>

</section>
