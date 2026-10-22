
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">
        <?= view('_components.web.title', ['title' => 'Recuperar Senha']) ?>
    </div>

    <div class="p-5 sm:p-6">

        <div class="mb-6">
            <h2 class="text-lg font-semibold tracking-tight text-white">
                Esqueceu sua senha?
            </h2>

            <p class="mt-2 max-w-lg text-sm leading-6 text-[#99969A]">
                Informe o email cadastrado na sua conta de
                <span class="font-semibold text-[#D6AF80]"><?= config('app.server.name') ?></span>
                para solicitar a recuperação de acesso.
            </p>
        </div>

        <?= view('_components.web.alert-message') ?>

        <form action="<?= e(to('recover.password.send')) ?>"
            method="POST"
            class="mt-5 space-y-5">

            <?= csrf() ?>

            <div class="max-w-lg [&>div]:!mb-0">
                <?= view('_components.web.input', [
                    'type' => 'email',
                    'label' => 'Endereço de email',
                    'model' => 'email',
                    'placeholder' => 'exemplo@email.com'
                ]) ?>
            </div>

            <div class="flex flex-col gap-4 border-t border-white/10 pt-5 sm:flex-row sm:items-center sm:justify-between">

                <div class="w-full sm:w-auto [&_button]:w-full sm:[&_button]:min-w-44">
                    <?= view('_components.web.button-submit', [
                        'title' => 'Enviar solicitação'
                    ]) ?>
                </div>

            </div>

        </form>

    </div>

</section>
