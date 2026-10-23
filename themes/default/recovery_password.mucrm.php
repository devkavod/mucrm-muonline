<div class="bg-zinc-950 text-zinc-400 select-none">
    <?= view('_components.web.title', ['title' => 'Recuperar Senha']) ?>

    <div class="p-4 space-y-2">
        <?= view('_components.web.alert-message') ?>

        <form action="<?= e(to('recover.password.send')) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>
            <?= view('_components.web.input', ['type' => 'email', 'label' => 'Email', 'model' => 'email', 'placeholder' => 'exemplo@email.com']) ?>

            <div>
                <?= view('_components.web.button-submit', ['title' => 'Enviar Solicitação']) ?>
            </div>
        </form>
    </div>
</div>