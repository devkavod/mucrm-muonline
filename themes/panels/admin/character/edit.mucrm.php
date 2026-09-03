<?= view('panels.admin.__components.title', ['title' => 'Editando personagem: ' . $character->Name]) ?>

<div class="p-6 mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <?= view('panels.admin.__components.button-action', [
            'route' => 'admin.characters',
            'label' => 'Voltar',
            'icon' => 'arrow-left'
        ]) ?>
    </div>

    <?= view('panels.admin.__components.alert-message') ?>

    <form action="<?= e(to('admin.characters.update', ['character' => $character->Name])) ?>" method="POST" class="space-y-6">
        <?= csrf() ?>
        <?= method('PUT') ?>


        <div class="bg-white border border-[#e5e5e5]  rounded p-6 shadow-sm">
            <div class="border-b border-[#e5e5e5] pb-4 mb-6">
                <h3 class="text-sm font-bold text-black tracking-wide uppercase">Identificação & Acesso</h3>
                <p class="text-xs text-gray-500 mt-1">Configurações de conta, level e classe do personagem.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?= view('panels.admin.__components.input', [
                    'type' => 'number',
                    'label' => 'Level',
                    'model' => 'c_level',
                    'placeholder' => 'Level atual',
                    'min' => '1',
                    'value' => $character->cLevel
                ]) ?>

                <?= view('panels.admin.__components.select', [
                    'label' => 'Status',
                    'model' => 'ctl_code',
                    'placeholder' => 'Selecione um bloco',
                    'value' => $character->CtlCode,
                    'options' => [0 => 'Desbanido', 1 => 'Banido', config('user.code_staff') => 'Staff']
                ]) ?>

                <div>
                    <label for="class" class="block text-black text-xs font-semibold mb-2">
                        Classe
                    </label>
                    <select name="class" id="class" autocomplete="off"
                        class="w-full bg-white text-black border border-[#e5e5e5]  rounded py-2.5 px-4 transition-all duration-200 outline-none text-sm focus:border-black focus:ring-1 focus:ring-black">
                        <option value="" disabled selected>Selecione uma classe</option>
                        <?php foreach (config('character.classes') as $key => $val): ?>
                            <?php if ($val['active'] === true): ?>
                                <option value="<?= e($key) ?>" <?= e(old('Class', $character->Class ?? '') == $key ? 'selected' : '') ?>>
                                    <?= e($val['name']) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-xs text-red-500 mt-1 block"><?= e(error('Class')) ?></span>
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#e5e5e5]  rounded p-6 shadow-sm">
            <div class="border-b border-[#e5e5e5] pb-4 mb-6">
                <h3 class="text-sm font-bold text-black tracking-wide uppercase">Atributos Básicos</h3>
                <p class="text-xs text-gray-500 mt-1">Pontos de status distribuídos nos atributos do personagem.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Força', 'model' => 'strength', 'placeholder' => 'Força', 'min' => '0', 'value' => $character->Strength]) ?>
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Agilidade', 'model' => 'dexterity', 'placeholder' => 'Agilidade', 'min' => '0', 'value' => $character->Dexterity]) ?>
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Vitalidade', 'model' => 'vitality', 'placeholder' => 'Vitalidade', 'min' => '0', 'value' => $character->Vitality]) ?>
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Energia', 'model' => 'energy', 'placeholder' => 'Energia', 'min' => '0', 'value' => $character->Energy]) ?>

                <?php if ($character->Class == 64 || $character->Class == 65): ?>
                    <div class="sm:col-span-2 lg:col-span-4 border-t border-[#e5e5e5] pt-4">
                        <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Comando', 'model' => 'command', 'placeholder' => 'Comando', 'min' => '0', 'value' => $character->Command]) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Card: Resets & Progressão -->
        <div class="bg-white border border-[#e5e5e5]  rounded p-6 shadow-sm">
            <div class="border-b border-[#e5e5e5] pb-4 mb-6">
                <h3 class="text-sm font-bold text-black tracking-wide uppercase">Resets & Progressão</h3>
                <p class="text-xs text-gray-500 mt-1">Histórico de pontuação de ranking acumulado e temporal.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Resets', 'model' => 'resets', 'placeholder' => 'Resets', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets')}]) ?>
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Resets Diário', 'model' => 'resets_daily', 'placeholder' => 'Resets Diários', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets_daily')}]) ?>
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Resets Semanal', 'model' => 'resets_weekly', 'placeholder' => 'Resets Semanais', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets_weekly')}]) ?>
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'Resets Mensal', 'model' => 'resets_monthly', 'placeholder' => 'Resets Mensais', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets_monthly')}]) ?>
                <?= view('panels.admin.__components.input', ['type' => 'number', 'label' => 'M.Resets', 'model' => 'mresets', 'placeholder' => 'Master Resets', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.mresets')}]) ?>
            </div>
        </div>

        <!-- Botão de Ação -->
        <div class="flex justify-end pt-2">
            <?= view('panels.admin.__components.button-submit', ['title' => 'Atualizar']) ?>
        </div>
    </form>
</div>