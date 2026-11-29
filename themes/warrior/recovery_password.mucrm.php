
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
            Recuperar Senha
        </h1>

    </div>

    <div class="mt-4 border border-[#E4DDD2] bg-[#FFFFFF] p-4 sm:p-5">

        <div class="mb-6">

            <h2 class="text-base font-bold text-[#2A211B]">
                Esqueceu sua senha?
            </h2>

            <p class="mt-3 max-w-lg text-xs leading-6 text-[#7C7268]">
                Informe o e-mail cadastrado na sua conta de
                <span class="font-semibold text-[#B3261E]"><?= e(config('app.server.name')) ?></span>
                para solicitar a recuperação de acesso.
            </p>

        </div>

        <?= view('_components.web.alert-message') ?>

        <form action="<?= e(to('recover.password.send')) ?>"
            method="POST"
            class="space-y-5">

            <?= csrf() ?>

            <div class="max-w-lg [&>div]:!mb-0">

                <?= view('_components.web.input', [
                    'type' => 'email',
                    'label' => 'Endereço de email',
                    'model' => 'email',
                    'placeholder' => 'exemplo@email.com'
                ]) ?>

            </div>

            <div class="flex flex-col gap-4 border-t border-[#E4DDD2] pt-5 sm:flex-row sm:items-center">

                <div class="w-full sm:w-auto [&_button]:!w-full sm:[&_button]:!w-auto sm:[&_button]:!min-w-44">

                    <?= view('_components.web.button-submit', [
                        'title' => 'Enviar solicitação'
                    ]) ?>

                </div>

            </div>

        </form>

    </div>

</section>
