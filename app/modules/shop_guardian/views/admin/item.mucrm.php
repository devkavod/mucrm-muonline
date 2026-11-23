<?= view('panels.admin._components.title', ['title' => 'Adicionar item ao pacote: ' . $package->name]) ?>

<?= view('panels.admin._components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 items-start">

        <div class="lg:col-span-2 bg-[#0A0A0A] border border-[#222222]/80 rounded-lg p-4 shadow-sm">
            <h2 class="text-sm font-bold text-[#FAFAFA] uppercase tracking-wider mb-4 pb-2 border-b border-[#222222]">Configurações do Ítem</h2>

            <form action="<?= e(to('admin.guardian.package.item.store', ['package' => $package->id])) ?>" method="POST" class="space-y-5">
                <?= csrf() ?>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="md:col-span-2">
                        <?= view('panels.admin._components.input', [
                            'type'        => 'text',
                            'label'       => 'Nome do ítem',
                            'model'       => 'name',
                            'placeholder' => 'Ej: Leather Armor',
                        ]) ?>
                    </div>

                    <?= view('panels.admin._components.input', [
                        'type'        => 'number',
                        'label'       => 'Seção (Categoría)',
                        'model'       => 'section',
                        'placeholder' => '0',
                    ]) ?>

                    <?= view('panels.admin._components.input', [
                        'type'        => 'number',
                        'label'       => 'ID do Ítem (Index)',
                        'model'       => 'id_item',
                        'placeholder' => '0',
                    ]) ?>
                    <?= view('panels.admin._components.input', [
                        'type'        => 'number',
                        'label'       => 'Durabilidade',
                        'model'       => 'dur',
                        'placeholder' => '0',
                    ]) ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <?= view('panels.admin._components.select', [
                        'label'       => 'Possui Skill?',
                        'model'       => 'skill',
                        'placeholder' => 'O item possui skill?',
                        'options'     => ['0' => 'Não', '1' => 'Sim'],
                    ]) ?>

                    <?= view('panels.admin._components.select', [
                        'label'       => 'Possui Luck?',
                        'model'       => 'luck',
                        'placeholder' => 'O item possui luck?',
                        'options'     => ['0' => 'Não', '1' => 'Sim'],
                    ]) ?>

                    <?= view('panels.admin._components.select', [
                        'label'       => 'Nível do Ítem',
                        'model'       => 'level',
                        'placeholder' => 'Selecione o nível do item',
                        'options'     => [
                            '0'  => '+ 0', '1' => '+ 1', '2' => '+ 2', '3' => '+ 3', '4' => '+ 4', '5' => '+ 5',
                            '6'  => '+ 6', '7' => '+ 7', '8' => '+ 8', '9' => '+ 9', '10' => '+ 10', '11' => '+ 11',
                            '12' => '+ 12', '13' => '+ 13', '14' => '+ 14', '15' => '+ 15',
                        ],
                    ]) ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <?= view('panels.admin._components.select', [
                        'label'       => 'Opção Adicional (Life)',
                        'model'       => 'opt',
                        'placeholder' => 'Selecione a opção adicional do item',
                        'options'     => [
                            '0'  => 'Sem Adicional',
                            '43' => 'Full Adicional',
                            '40' => 'Semi Full Adicional',
                        ],
                    ]) ?>

                    <?= view('panels.admin._components.select', [
                        'label'       => 'Excelente (Options)',
                        'model'       => 'exc',
                        'placeholder' => 'Selecione as opções de excelente do item',
                        'options'     => [
                            '0'  => 'Não',
                            '63' => 'Full Excelente (6 Opts)',
                        ],
                    ]) ?>

                    <?= view('panels.admin._components.input', [
                        'type'        => 'number',
                        'label'       => 'Duração (Dias ou 255)',
                        'model'       => 'days',
                        'placeholder' => '0 = Permanente',
                        'value'       => 0,
                    ]) ?>
                </div>

                <div class="flex items-center justify-end border-t border-[#222222] pt-4 mt-2">
                    <?= view('panels.admin._components.button-submit', ['title' => 'Vincular Item ao Pacote']) ?>
                </div>
            </form>
        </div>

        <div class="bg-[#111111] border border-[#222222] rounded-lg p-4 space-y-3 max-h-[640px] overflow-y-auto">
            <div class="flex justify-between items-center pb-2 border-b border-[#222222]">
                <h2 class="text-xs font-bold text-[#A1A1A1] uppercase tracking-wider">Itens no Pacote (<?= e(count($items)) ?>)</h2>
            </div>

            <?php $_i = $items;

if (count($_i ?? []) > 0): foreach ($items as $item): ?>
            <div class="bg-[#0A0A0A] border border-[#222222]  rounded p-3 shadow-sm hover:border-[#333333] transition-all flex items-center justify-between gap-3">

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5">
                        <h4 class="text-[#FAFAFA] font-bold text-sm truncate leading-none"><?= e($item->name) ?></h4>
                        <span class="text-[10px] font-extrabold bg-blue-50 text-blue-600 px-1.5 py-0.5 rounded border border-blue-100">+<?= e($item->level) ?></span>
                    </div>

                    <p class="text-[10px] text-[#737373] font-medium mt-1.5 tracking-wide">
                        S: <span class="text-[#A1A1A1] font-semibold mr-2"><?= e($item->section) ?></span>
                        I: <span class="text-[#A1A1A1] font-semibold mr-2"><?= e($item->id_item) ?></span>
                        <?php if ($item->skill): ?><span class="text-emerald-400 font-bold mr-1">[S]</span><?php endif; ?>
                        <?php if ($item->luck): ?><span class="text-amber-500 font-bold mr-1">[L]</span><?php endif; ?>
                        <?php if ($item->exc > 0): ?><span class="text-purple-300 font-bold">[EXC]</span><?php endif; ?>
                    </p>

                    <?php if ($item->days > 0): ?>
                    <span class="inline-block text-[9px] bg-red-950/40 text-red-500 font-bold px-1 py-0.2 rounded border border-red-900/50 mt-1">
                        <?= e($item->days) ?> dias
                    </span>
                    <?php else: ?>
                    <span class="inline-block text-[9px] bg-[#111111] text-[#A1A1A1] font-medium px-1 py-0.2 rounded mt-1">
                        Permanente
                    </span>
                    <?php endif; ?>
                </div>

                <form action="<?= e(to('admin.guardian.package.items.delete', ['item' => $item->id])) ?>" method="POST" class="m-0 flex-shrink-0">
                    <?= csrf() ?>
                    <?= method('DELETE') ?>
                    <button type="submit" @click="confirm($event)" class="p-2 group/btn relative text-[#737373] hover:text-red-500 hover:bg-red-950/40 rounded transition-colors border border-transparent hover:border-red-900/40 cursor-pointer">
                        <i data-lucide="trash-2" class="size-4"></i>
                        <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                    </button>
                </form>

            </div>
            <?php endforeach;
else: ?>
            <div class="text-center py-12 border border-dashed border-[#333333]  rounded bg-[#0A0A0A]">
                <i data-lucide="swords" class="size-6 text-zinc-300 mx-auto mb-1"></i>
                <p class="text-[#737373] font-medium text-xs italic">Nenhum item adicionado.</p>
            </div>
            <?php endif; ?>

            <?= $items->links() ?>
        </div>

    </div>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="open" x-transition.scale @click.away="open = false" class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm  rounded p-4 shadow-2xl relative text-center">
                <div class="size-12  rounded bg-red-950/40 text-red-500 flex items-center justify-center mb-4 mx-auto border border-red-900/40 shadow-sm">
                    <i data-lucide="alert-triangle" class="size-6"></i>
                </div>

                <h3 class="text-[#FAFAFA] text-xl font-bold uppercase tracking-tight">Remover Item</h3>
                <p class="text-[#A1A1A1] text-sm mt-3 leading-relaxed">
                    Deseja realmente retirar este item do pacote?<br />
                    Esta operação não poderá ser desfeita.
                </p>

                <div class="grid grid-cols-2 gap-2.5 mt-6">
                    <button @click="open = false" class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold hover:bg-[#333333] transition-all">
                        Cancelar
                    </button>
                    <button @click="formToSubmit.submit()" class="px-4 py-3 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>