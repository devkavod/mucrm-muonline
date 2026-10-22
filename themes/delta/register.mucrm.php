
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3C3C39] bg-[#101010] p-4">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
            Cadastro
        </h1>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Crie sua conta e comece sua jornada em
            <span class="font-semibold text-[#BAD8ED]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 border border-[#3C3C39] bg-[#171717] p-4 sm:p-5">

        <div class="mb-5 border-b border-[#353535] pb-4">

            <h2 class="text-sm font-bold uppercase text-white">
                Criar nova conta
            </h2>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Preencha os campos abaixo para realizar seu cadastro no servidor.
            </p>

        </div>

        <?= view('_components.web.alert-message') ?>

        <form action="<?= e(to('register.store')) ?>"
            method="POST">

            <?= csrf() ?>

            <div class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2 [&>div]:!mb-0">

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

            <div class="mt-6 border-t border-[#353535] pt-5">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <p class="max-w-sm text-xs leading-5 text-[#858585]">
                        Confira as informações antes de finalizar seu cadastro.
                    </p>

                    <div class="w-full shrink-0 sm:w-auto [&_button]:!w-full sm:[&_button]:!min-w-40">

                        <?= view('_components.web.button-submit', [
                            'title' => 'Criar conta'
                        ]) ?>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>
