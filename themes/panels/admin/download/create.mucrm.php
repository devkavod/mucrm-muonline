<?= view('panels.admin.__components.title', ['title' => 'Downloads']) ?>

<div class="p-4 space-y-6">
    <?= view('panels.admin.__components.button-action', ['route' => 'admin.downloads', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin.__components.alert-message') ?>

    <form action="<?= e(to('admin.downloads.store')) ?>" method="POST">
        <?= csrf() ?> <?= view('panels.admin.__components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome']) ?>
        <?= view('panels.admin.__components.input', ['label' => 'Descrição', 'model' => 'description', 'placeholder' => 'Descrição']) ?>
        <?= view('panels.admin.__components.input', ['label' => 'Link', 'model' => 'url', 'placeholder' => 'Link']) ?>
        <?= view('panels.admin.__components.input', ['label' => 'Versão', 'model' => 'version', 'placeholder' => 'Ex: 10.10.10']) ?>
        <?= view('panels.admin.__components.input', ['label' => 'Tamanho', 'model' => 'size', 'placeholder' => 'Ex: 10MB']) ?>
        <?= view('panels.admin.__components.select', ['label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status']) ?>

        <div><?= view('panels.admin.__components.button-submit', ['title' => 'Registrar']) ?></div>
    </form>
</div>