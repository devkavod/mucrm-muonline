
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Cadastro']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Crie sua conta e comece sua jornada em <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="p-5 sm:p-6">

        <?= view('_components.web.alert-message') ?>

        <form action="<?= e(to('register.store')) ?>" method="POST" class="mt-5">

            <?= csrf() ?>

            <div class="grid grid-cols-1 gap-x-4 gap-y-5 sm:grid-cols-2 [&>div]:!mb-0">

                <?= view('_components.web.input', [
                    'type' => 'text',
                    'label' => 'Nome',
                    'model' => 'name',
                    'placeholder' => 'Seu primeiro nome'
                ]) ?>

                <?= view('_components.web.input', [
                    'type' => 'text',
                    'label' => 'Conta',
                    'model' => 'account',
                    'placeholder' => 'Escolha seu usuário'
                ]) ?>

                <?= view('_components.web.input', [
                    'type' => 'email',
                    'label' => 'Email',
                    'model' => 'email',
                    'placeholder' => 'Seu endereço de email'
                ]) ?>

                <?= view('_components.web.input', [
                    'type' => 'number',
                    'label' => 'Personal ID',
                    'model' => 'personal_id',
                    'placeholder' => 'Digite seu Personal ID'
                ]) ?>

                <?= view('_components.web.input', [
                    'type' => 'password',
                    'label' => 'Senha',
                    'model' => 'password',
                    'placeholder' => 'Crie uma senha'
                ]) ?>

                <?= view('_components.web.input', [
                    'type' => 'password',
                    'label' => 'Confirmar senha',
                    'model' => 'password_confirmation',
                    'placeholder' => 'Confirme sua senha'
                ]) ?>

            </div>

            <div class="mt-6 border-t border-white/10 pt-6">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="w-full sm:w-auto [&_button]:w-full sm:[&_button]:min-w-40">
                        <?= view('_components.web.button-submit', ['title' => 'Criar conta']) ?>
                    </div>

                </div>

            </div>

        </form>

    </div>

</section>
