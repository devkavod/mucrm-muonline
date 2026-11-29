
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
            Recuperar Senha
        </h1>

    </div>

    <div class="mt-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-4 sm:p-5">

        <div class="mb-6">

            <h2 class="text-base font-bold text-[var(--ml-text)]">
                Esqueceu sua senha?
            </h2>

            <p class="mt-3 max-w-lg text-xs leading-6 text-[var(--ml-mute)]">
                Informe o e-mail cadastrado na sua conta de
                <span class="font-semibold text-[var(--ml-gold)]"><?= e(config('app.server.name')) ?></span>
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

            <div class="flex flex-col gap-4 border-t border-[var(--ml-line)] pt-5 sm:flex-row sm:items-center">

                <div class="w-full sm:w-auto [&_button]:!w-full sm:[&_button]:!w-auto sm:[&_button]:!min-w-44">

                    <?= view('_components.web.button-submit', [
                        'title' => 'Enviar solicitação'
                    ]) ?>

                </div>

            </div>

        </form>

    </div>

</section>
