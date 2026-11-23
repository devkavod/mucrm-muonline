<?= view('panels.admin._components.title', ['title' => 'Workshop']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.workshop.update')) ?>" method="POST" class="space-y-4">
        <?= csrf() ?>

        <div class="bg-[#0A0A0A] rounded border border-[#222222] p-4 shadow-sm space-y-4">
            <div>
                <h3 class="text-sm font-bold text-[#FAFAFA]">Geral</h3>
                <p class="text-xs text-[#A1A1A1]">Ative o módulo, moeda, nível máximo e quantos excelentes o item pode ter.</p>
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

        <div class="bg-[#0A0A0A] rounded border border-[#222222] p-4 shadow-sm space-y-4">
            <div>
                <h3 class="text-sm font-bold text-[#FAFAFA]">Atributos liberados</h3>
                <p class="text-xs text-[#A1A1A1]">
                    Marque o que o jogador pode melhorar e o preço por unidade
                    (nível = por +1 · opção = por +4 · excelente/socket = por item · luck/skill/ancient/harmony/380 = taxa fixa).
                </p>
            </div>

            <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
                <div class="admin-list-head hidden grid-cols-[1.2fr_0.8fr_0.8fr] gap-3 px-3 py-2 lg:grid">
                    <div>Atributo</div>
                    <div>Liberado</div>
                    <div>Preço</div>
                </div>

                <?php foreach ($attrs as $key => $label): ?>
                    <?php $row = $settings['attrs'][$key] ?? ['enabled' => false, 'price' => 0]; ?>
                    <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.2fr_0.8fr_0.8fr] lg:items-center">
                        <div class="min-w-0">
                            <span class="admin-list-label">Atributo</span>
                            <p class="font-medium text-[#FAFAFA]"><?= e($label) ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Liberado</span>
                            <select name="attr_<?= e($key) ?>_enabled" class="h-8 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-2 text-sm text-[#FAFAFA] outline-none transition-colors hover:border-[#333333] focus:border-[#3B82F6]">
                                <option value="1" <?= !empty($row['enabled']) ? 'selected' : '' ?>>Sim</option>
                                <option value="0" <?= empty($row['enabled']) ? 'selected' : '' ?>>Não</option>
                            </select>
                        </div>
                        <div>
                            <span class="admin-list-label">Preço</span>
                            <input type="number" min="0" name="attr_<?= e($key) ?>_price"
                                value="<?= e((int) ($row['price'] ?? 0)) ?>"
                                class="h-8 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-2 text-sm text-[#FAFAFA] outline-none transition-colors placeholder:text-[#737373] hover:border-[#333333] focus:border-[#3B82F6]" />
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>
        </div>

        <div class="flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Salvar configurações']) ?>
        </div>
    </form>
</div>