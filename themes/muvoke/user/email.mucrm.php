<?php /* Account/Email.vue */ ?>
<?= view('_components.web.page-start', [
    'title'       => 'Alterar e-mail',
    'description' => 'Confirme o e-mail atual e informe o novo endereço.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
]) ?>
    <form action="<?= e(to('user.email.update')) ?>" method="POST" class="max-w-xl space-y-4">
        <?= csrf() ?>

        <?= view('_components.web.input', ['label' => 'E-mail atual', 'model' => 'old_email', 'type' => 'email', 'placeholder' => 'voce@email.com', 'autocomplete' => 'email']) ?>
        <?= view('_components.web.input', ['label' => 'Novo e-mail', 'model' => 'email', 'type' => 'email', 'placeholder' => 'novo@email.com', 'autocomplete' => 'email', 'hint' => 'Será usado para recuperar a sua senha.']) ?>

        <div class="pt-2">
            <button type="submit" class="btn-primary">Salvar e-mail</button>
        </div>
    </form>
<?= view('_components.web.page-end') ?>
