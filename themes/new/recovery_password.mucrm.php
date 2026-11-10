<div class="min-w-0 rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Recuperar Senha']) ?>

    <div class="p-6">

        <form action="<?= e(to('recover.password.send')) ?>" method="POST">
            <?= csrf() ?>
            <?= view('_components.web.input', ['type' => 'email', 'label' => 'Email', 'model' => 'email', 'placeholder' => 'exemplo@email.com']) ?>

            <div class="flex justify-end">
                <?= view('_components.web.button-submit', ['title' => 'Enviar Solicitação']) ?>
            </div>
        </form>
    </div>
</div>
