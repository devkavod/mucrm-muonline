<div class="min-w-0 rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Cadastro de Conta']) ?>

    <div class="p-6">

        <form action="<?= e(to('register.store')) ?>" method="POST">
            <?= csrf() ?>

            <div class="grid grid-cols-1 gap-x-4 md:grid-cols-2">
                <?= view('_components.web.input', ['type' => 'text', 'label' => 'Nome', 'model' => 'name', 'placeholder' => 'Primeiro nome']) ?>
                <?= view('_components.web.input', ['type' => 'text', 'label' => 'Conta', 'model' => 'account', 'placeholder' => 'Digite seu login']) ?>
                <?= view('_components.web.input', ['type' => 'email', 'label' => 'Email', 'model' => 'email', 'placeholder' => 'Digite seu email']) ?>
                <?= view('_components.web.input', ['type' => 'number', 'label' => 'Personal ID', 'model' => 'personal_id', 'placeholder' => '1234567']) ?>
                <?= view('_components.web.input', ['type' => 'password', 'label' => 'Senha', 'model' => 'password', 'placeholder' => 'Digite sua senha']) ?>
                <?= view('_components.web.input', ['type' => 'password', 'label' => 'Confirmar senha', 'model' => 'password_confirmation', 'placeholder' => 'Confirme sua senha']) ?>
            </div>

            <div class="flex justify-end pt-2">
                <?= view('_components.web.button-submit', ['title' => 'Registrar']) ?>
            </div>
        </form>
    </div>
</div>
