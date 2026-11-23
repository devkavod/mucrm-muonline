<?= view('panels.admin._components.title', ['title' => 'Editar Regra de Reciclagem']) ?>

<form action="<?= e(to('admin.recycle.rules.update', ['rule' => $rule->id])) ?>" method="POST" class="relative mt-6 space-y-8">
    <?= view('panels.admin._components.alert-message') ?>
    <?= csrf() ?>
    <?= method('PUT') ?>

    <div class="bg-[#0A0A0A] rounded-lg border border-[#222222] p-4 shadow-sm space-y-4">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-sm font-bold text-[#FAFAFA]">Item do catálogo</h3>
                <p class="text-xs text-[#A1A1A1]">Altere o proto do shopping vinculado a esta regra.</p>
            </div>
            <?= view('panels.admin._components.button-action', ['route' => 'admin.recycle.rules', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?= view('Recycle.admin.partials.item-search', ['shopItems' => $shopItems, 'selectedItemId' => old('item_proto_id', $rule->item_proto_id)]) ?>
            <?= view('panels.admin._components.input', ['label' => 'Level mínimo (0–15)', 'model' => 'min_level', 'value' => old('min_level', $rule->min_level), 'placeholder' => '0']) ?>
        </div>

        <hr class="border-[#222222]">

        <div>
            <h3 class="text-sm font-bold text-[#FAFAFA] mb-1">Atributos permitidos</h3>
            <p class="text-xs text-[#A1A1A1] mb-4">Marque explicitamente o que esta regra aceita receber.</p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                <?php foreach ([
                    'allow_normal'    => 'Normal / Non-Exc',
                    'allow_excellent' => 'Excellent',
                    'allow_ancient'   => 'Ancient / Set',
                    'allow_harmony'   => 'Harmony (Joia)',
                    'allow_socket'    => 'Socket',
                    'allow_380'       => 'Opção 380',
                ] as $field => $label): ?>
                <label class="flex items-center gap-2 p-3  rounded border border-[#222222] bg-[#111111]/50 cursor-pointer hover:border-[#333333]">
                    <input type="checkbox" name="<?= e($field) ?>" value="1" <?= e(old($field, $rule->{$field}) ? 'checked' : '') ?> class="rounded border-[#333333] text-[#FAFAFA] focus:ring-zinc-900">
                    <span class="text-xs font-semibold text-[#A1A1A1]"><?= e($label) ?></span>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <hr class="border-[#222222]">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?= view('panels.admin._components.select', [
                'label'       => 'Moeda de recompensa',
                'model'       => 'currency_type',
                'value'       => old('currency_type', $rule->currency_type),
                'options'     => $coinIds,
                'placeholder' => 'Selecione a moeda',
            ]) ?>
            <?= view('panels.admin._components.input', ['label' => 'Quantidade por item', 'model' => 'reward_amount', 'value' => old('reward_amount', $rule->reward_amount), 'placeholder' => 'Ex: 100']) ?>
            <?= view('panels.admin._components.select', [
                'label'       => 'Status',
                'model'       => 'status',
                'value'       => old('status', $rule->status ? '1' : '0'),
                'options'     => ['1' => 'Ativo', '0' => 'Inativo'],
                'placeholder' => 'Status',
            ]) ?>
        </div>

        <div class="pt-4 border-t border-[#222222] flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar regra']) ?>
        </div>
    </div>
</form>
