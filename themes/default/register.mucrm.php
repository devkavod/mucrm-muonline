<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Cadastro']) ?>
    </div>
    <div class="p-4 space-y-2">
        <?= view('_components.web.alert-message') ?>
        <form action="<?= e(to('register.store')) ?>" method="POST">
            <?= csrf() ?>

            <?= view('_components.web.input', ['type' => 'text', 'label' => 'Nome', 'model' => 'name', 'placeholder' => 'Primeiro Nome']) ?>
            <?= view('_components.web.input', ['type' => 'text', 'label' => 'Conta', 'model' => 'account', 'placeholder' => 'Digite seu login']) ?>
            <?= view('_components.web.input', ['type' => 'email', 'label' => 'Email', 'model' => 'email', 'placeholder' => 'Digite seu email']) ?>
            <?= view('_components.web.input', ['type' => 'password', 'label' => 'Senha', 'model' => 'password', 'placeholder' => 'Digite sua senha']) ?>
            <?= view('_components.web.input', ['type' => 'password', 'label' => 'Digite sua senha', 'model' => 'password_confirmation', 'placeholder' => 'Confirme sua senha']) ?>
            <?= view('_components.web.input', ['type' => 'number', 'label' => 'Personal ID', 'model' => 'personal_id', 'placeholder' => '1234567']) ?>

            <div>
                <?= view('_components.web.button-submit', ['title' => 'Registrar']) ?>
            </div>
        </form>
    </div>
</div>