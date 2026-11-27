<?= view('panels.admin._components.title', ['title' => 'Reciclagem de Itens']) ?>

<div class="relative mt-6 space-y-8">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex items-center justify-between">
        <form action="<?= e(to('admin.recycle.toggle.plugin')) ?>" method="post">
            <?= csrf() ?>
            <?= method('PATCH') ?>
            <div class="flex flex-col gap-1">
                <span class="text-[10px] font-bold <?= e(config('app.plugins.recycle.active') ? 'text-emerald-400' : 'text-red-500') ?> uppercase tracking-tighter">
                    <?= e(config('app.plugins.recycle.active') ? 'Plugin ativo' : 'Plugin desativado') ?>
                </span>
                <button type="submit" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none <?= e(config('app.plugins.recycle.active') ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                    <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e(config('app.plugins.recycle.active') ? 'translate-x-6' : 'translate-x-1') ?>"></span>
                </button>
            </div>
        </form>
        <?= view('panels.admin._components.button-action', ['route' => 'admin.recycle.rules.create', 'label' => 'Nova Regra', 'icon' => 'plus']) ?>
    </div>

    <div x-data="{ openDelete: false, formToSubmit: null }">
        <div class="mb-4">
            <h3 class="text-sm font-bold text-[#FAFAFA]">Regras cadastradas</h3>
            <p class="text-xs text-[#A1A1A1]">Itens do baú só podem ser reciclados quando corresponderem a uma regra ativa e cumprirem todas as flags permitidas.</p>
        </div>

        <div class="overflow-x-auto rounded-lg border border-[#222222] bg-[#0A0A0A] shadow-sm">
            <table class="min-w-full text-xs">
                <thead class="bg-[#111111] text-[#A1A1A1] uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left font-bold">Item</th>
                        <th class="px-4 py-3 text-left font-bold">Level mín.</th>
                        <th class="px-4 py-3 text-left font-bold">Flags aceitas</th>
                        <th class="px-4 py-3 text-left font-bold">Recompensa</th>
                        <th class="px-4 py-3 text-left font-bold">Status</th>
                        <th class="px-4 py-3 text-right font-bold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#222222]">
                    <?php if (count($rules ?? []) > 0): foreach ($rules as $rule): ?>
                            <?php
                            $flags = [];
                            if ($rule->allow_normal) $flags[] = 'Normal';
                            if ($rule->allow_excellent) $flags[] = 'Exc';
                            if ($rule->allow_ancient) $flags[] = 'Ancient';
                            if ($rule->allow_harmony) $flags[] = 'Harmony';
                            if ($rule->allow_socket) $flags[] = 'Socket';
                            if ($rule->allow_380) $flags[] = '380';
                            $flagText = $flags ? implode(', ', $flags) : 'Nenhuma (bloqueia tudo)';
                            ?>
                            <tr class="hover:bg-[#171717]/80">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <?php if ($rule->proto): ?>
                                            <img src="<?= e(item_image($rule->proto->image)) ?>" alt="" class="w-8 h-8 object-contain rounded bg-[#111111] border border-[#222222]">
                                            <div>
                                                <span class="font-bold text-[#FAFAFA] block"><?= e($rule->proto->name) ?></span>
                                                <span class="text-[10px] text-[#737373]">S<?= e($rule->proto->section) ?> / I<?= e($rule->proto->id_item) ?></span>
                                            </div>
                                        <?php else: ?>
                                            <span class="font-bold text-[#FAFAFA]">#<?= e($rule->item_proto_id) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3">+<?= e($rule->min_level) ?></td>
                                <td class="px-4 py-3 text-[#A1A1A1] max-w-xs"><?= e($flagText) ?></td>
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-[#FAFAFA]"><?= e(number_format($rule->reward_amount, 0, ',', '.')) ?></span>
                                    <span class="text-[#A1A1A1]"><?= e($coinIds[$rule->currency_type] ?? '—') ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="<?= e(to('admin.recycle.rules.toggle', ['rule' => $rule->id])) ?>" method="POST" class="m-0">
                                        <?= csrf() ?>
                                        <?= method('PATCH') ?>
                                        <span class="text-[10px] font-bold <?= e($rule->status ? 'text-emerald-400' : 'text-red-500') ?> uppercase"><?= e($rule->status ? 'Ativo' : 'Inativo') ?></span>
                                        <button type="submit" class="relative ml-2 inline-flex h-5 w-10 items-center rounded-full transition-colors <?= e($rule->status ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                                            <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e($rule->status ? 'translate-x-6' : 'translate-x-1') ?>"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?= e(to('admin.recycle.rules.edit', ['rule' => $rule->id])) ?>" class="p-2 group/btn relative rounded border border-[#222222] text-[#A1A1A1] hover:bg-[#171717] transition-colors">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                            <?= view('panels.admin._components.btn-tooltip', ['label' => 'Editar']) ?>
                                        </a>
                                        <form action="<?= e(to('admin.recycle.rules.delete', ['rule' => $rule->id])) ?>" method="POST" class="m-0" id="form-delete-<?= e($rule->id) ?>">
                                            <?= csrf() ?>
                                            <?= method('DELETE') ?>
                                            <button type="button" @click="openDelete = true; formToSubmit = 'form-delete-<?= e($rule->id) ?>'" class="p-2 group/btn relative rounded border border-red-900/40 text-red-500 hover:bg-red-950/40 transition-colors">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-[#A1A1A1]">Nenhuma regra cadastrada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-5"><?= $rules->links() ?></div>

        <div x-show="openDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40">
            <div class="bg-[#0A0A0A] rounded-lg p-4 max-w-sm w-full shadow-none border border-[#222222]">
                <h4 class="text-sm font-bold text-[#FAFAFA] mb-2">Confirmar exclusão</h4>
                <p class="text-xs text-[#A1A1A1] mb-4">Esta regra será removida permanentemente.</p>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="openDelete = false" class="px-4 py-2 text-xs font-bold text-[#A1A1A1] rounded border border-[#222222]">Cancelar</button>
                    <button type="button" @click="document.getElementById(formToSubmit).submit(); openDelete = false" class="px-4 py-2 text-xs font-bold text-white bg-red-600 rounded">Excluir</button>
                </div>
            </div>
        </div>
    </div>
</div>