<?= view('panels.admin.components.title', ['title' => 'Nova Categoria']) ?>

<div class="p-4 space-y-6">
    <?= view('panels.admin.components.button-action', ['route' => 'admin.shoppings.combo.categories', 'params' => ['shopping' => 
    $shopping->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?> <?= view('panels.admin.components.alert-message') ?>

    <form action="<?= e(to('admin.shoppings.combo.categories.store',['shopping' => $shopping->id])) ?>" method="POST">
        <?= csrf() ?> 
        <?= view('panels.admin.components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome']) ?>

        <div><?= view('panels.admin.components.button-submit', ['title' => 'Registrar']) ?></div>
    </form>
</div>
