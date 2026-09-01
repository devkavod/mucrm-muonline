<div class="bg-zinc-950 text-zinc-400 select-none">
    <?= view('components.web.title', ['title' => 'Recuperar Senha']) ?>

    <div class="p-4 space-y-2">
        <?= view('components.web.alert-message') ?>

        <form action="<?= e(to('recover.password.send')) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>
            <?= view('components.web.input', ['type' => 'email', 'label' => 'Email', 'model' => 'email', 'placeholder' => 'exemplo@email.com']) ?>

            <div>
                <?= view('components.web.button-submit', ['title' => 'Enviar Solicitação']) ?>
            </div>
        </form>
    </div>
</div>