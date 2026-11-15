<?php /* Account/Pid.vue */ ?>
<?= view('_components.web.page-start', [
    'title'       => 'Personal ID',
    'description' => 'O Personal ID é pedido em ações de segurança da conta. Guarde-o bem.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
]) ?>
    <form action="<?= e(to('user.pid.update')) ?>" method="POST" class="max-w-xl space-y-4" x-data="{ pid: '' }">
        <?= csrf() ?>

        <?= view('_components.web.field-start', ['label' => 'Novo Personal ID', 'name' => 'pid']) ?>
        <input name="pid" x-model="pid" @input="pid = pid.replace(/\D/g, '').slice(0, 7)" inputmode="numeric" maxlength="7" autocomplete="off" placeholder="0000000" />
        <?= view('_components.web.field-end', ['name' => 'pid', 'hint' => '7 números.']) ?>

        <div class="pt-2">
            <button type="submit" class="btn-primary">Salvar Personal ID</button>
        </div>
    </form>
<?= view('_components.web.page-end') ?>
