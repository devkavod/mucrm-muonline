<?= view('panels.admin.components.title', ['title' => 'Editando personagem' . " " . $character->Name]) ?>

<div class="p-4 space-y-6">
    <?= view('panels.admin.components.button-action', ['route' => 'admin.characters', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>

    <?= view('panels.admin.components.alert-message') ?>

    <form action="<?= e(to('admin.characters.update', ['character' => $character->Name])) ?>" method="POST">
        <?= csrf() ?>
        <?= method('PUT') ?>
        
        <?= view('panels.admin.components.input', ['type' => 'number', 'label' => 'Força', 'model' => 'Strength', 'placeholder' => 'Força', 'min' => '0', 'value' => $character->Strength]) ?>
        <?= view('panels.admin.components.input', ['type' => 'number', 'label' => 'Agilidade', 'model' => 'Dexterity', 'placeholder' => 'Agilidade', 'min' => '0', 'value' => $character->Dexterity]) ?>
        <?= view('panels.admin.components.input', ['type' => 'number', 'label' => 'Vitalidade', 'model' => 'Vitality', 'placeholder' => 'Vitalidade', 'min' => '0', 'value' => $character->Vitality]) ?>
        <?= view('panels.admin.components.input', ['type' => 'number', 'label' => 'Energia', 'model' => 'Energy', 'placeholder' => 'Energia', 'min' => '0', 'value' => $character->Energy]) ?>
        <?php if ($character->Class == 64 || $character->Class == 65): ?>
            <?= view('panels.admin.components.input', ['type' => 'number', 'label' => 'Comando', 'model' => 'Command', 'placeholder' => 'Comando', 'min' => '0', 'value' => $character->Command]) ?>
        <?php endif; ?>
        <?= view('panels.admin.components.input', ['type' => 'number', 'label' => 'Level', 'model' => 'cLevel', 'placeholder' => 'Level', 'min' => '0', 'value' => $character->cLevel]) ?>
        <?= view('panels.admin.components.select', ['label' => 'Status', 'model' => 'CtlCode', 'placeholder' => 'Selecione um bloco', 'value' => $character->CtlCode, 'options' => [0 => 'Desbanido', 1 => 'Banido', config('user.code_staff') => 'Staff']]) ?>
            <div class="mb-5">
                <label for="Class" class="block text-black text-xs font-semibold mb-2">
                    Classe
                </label>

                <select name="Class" id="Class" autocomplete="off" 
                        class="w-full bg-white text-black border border-[#e5e5e5] rounded-md py-2.5 px-4 transition-all duration-200
                        placeholder:text-gray-500 outline-none
                        focus:outline-none text-sm focus:border-black focus:ring-1 focus:ring-black">
                    <option value="" disabled selected>Selecione uma classe</option>
                
                    <?php foreach (config('character.classes') as $key => $val): ?>
                        <?php if ($val['active'] === true): ?>
                            <option value="<?= e($key) ?>" <?= e(old('Class', $character->Class ?? '') == $key ? 'selected' : '') ?>>
                                <?= e($val['name']) ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            <span class="text-xs text-red-500"><?= e(error('Class')) ?></span>
        </div>
            
        <div>
            <?= view('panels.admin.components.button-submit', ['title' => 'Atualizar']) ?>
        </div>

    </form>
</div>