<?= view('panels.admin._components.title', ['title' => 'Workshop']) ?>

<div class="p-6 space-y-6">
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.workshop.update')) ?>" method="POST" class="space-y-6">
        <?= csrf() ?>

        <div class="bg-white rounded border border-zinc-200 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="text-sm font-bold text-zinc-900">Geral</h3>
                <p class="text-xs text-zinc-500">Ative o módulo, moeda, nível máximo e quantos excelentes o item pode ter.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Status',
                    'model'       => 'active',
                    'value'       => $settings['active'] ? '1' : '0',
                    'options'     => ['1' => 'Ativo', '0' => 'Desativado'],
                    'placeholder' => 'Selecione',
                ]) ?>

                <?= view('panels.admin._components.select', [
                    'label'       => 'Moeda cobrada',
                    'model'       => 'coin',
                    'value'       => (string) $settings['coin'],
                    'options'     => $coins,
                    'placeholder' => 'Selecione a moeda',
                ]) ?>

                <?= view('panels.admin._components.input', [
                    'label'       => 'Nível máximo (+)',
                    'model'       => 'max_level',
                    'value'       => $settings['max_level'],
                    'placeholder' => '15',
                ]) ?>

                <?= view('panels.admin._components.input', [
                    'label'       => 'Máx. excelentes',
                    'model'       => 'max_excellent',
                    'value'       => $settings['max_excellent'],
                    'placeholder' => '6',
                ]) ?>
            </div>
        </div>

        <div class="bg-white rounded border border-zinc-200 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="text-sm font-bold text-zinc-900">Atributos liberados</h3>
                <p class="text-xs text-zinc-500">
                    Marque o que o jogador pode melhorar e o preço por unidade
                    (nível = por +1 · opção = por +4 · excelente/socket = por item · luck/skill/ancient/harmony/380 = taxa fixa).
                </p>
            </div>

            <div class="overflow-x-auto border border-zinc-200 rounded">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 text-zinc-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="text-left px-4 py-3">Atributo</th>
                            <th class="text-left px-4 py-3 w-36">Liberado</th>
                            <th class="text-left px-4 py-3 w-40">Preço</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php foreach ($attrs as $key => $label): ?>
                            <?php $row = $settings['attrs'][$key] ?? ['enabled' => false, 'price' => 0]; ?>
                            <tr>
                                <td class="px-4 py-3 font-medium text-zinc-800"><?= e($label) ?></td>
                                <td class="px-4 py-3">
                                    <select name="attr_<?= e($key) ?>_enabled" class="w-full border border-zinc-200 rounded px-2 py-1.5 text-sm">
                                        <option value="1" <?= !empty($row['enabled']) ? 'selected' : '' ?>>Sim</option>
                                        <option value="0" <?= empty($row['enabled']) ? 'selected' : '' ?>>Não</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" min="0" name="attr_<?= e($key) ?>_price"
                                        value="<?= e((int) ($row['price'] ?? 0)) ?>"
                                        class="w-full border border-zinc-200 rounded px-2 py-1.5 text-sm" />
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Salvar configurações']) ?>
        </div>
    </form>
</div>