<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => 'Cadastro']) ?>
    <div class="p-4 space-y-2">
        <?= view('components.web.alert-message') ?>
        <form action="<?= e(to('register.store')) ?>" method="POST">
            <?= csrf() ?>
            
            <?= view('components.web.input', ['type' => 'text', 'label' => 'Nome', 'model' => 'name', 'placeholder' => 'Primeiro Nome']) ?>
            <?= view('components.web.input', ['type' => 'text', 'label' => 'Conta', 'model' => 'account', 'placeholder' => 'Digite seu login']) ?>
            <?= view('components.web.input', ['type' => 'email', 'label' => 'Email', 'model' => 'email', 'placeholder' => 'Digite seu email']) ?>
            <?= view('components.web.input', ['type' => 'password', 'label' => 'Senha', 'model' => 'password', 'placeholder' => 'Digite sua senha']) ?>
            <?= view('components.web.input', ['type' => 'password', 'label' => 'Digite sua senha', 'model' => 'password_confirmation', 'placeholder' => 'Confirme sua senha']) ?>
            <?= view('components.web.input', ['type' => 'number', 'label' => 'Personal ID', 'model' => 'personal_id', 'placeholder' => '1234567']) ?>

            <div>
                <?= view('components.web.button-submit', ['title' => 'Registrar']) ?>
            </div>
        </form>
    </div>
</div>
