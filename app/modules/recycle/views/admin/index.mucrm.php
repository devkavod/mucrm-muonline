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

        <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
            <?php if (count($rules ?? []) === 0): ?>
                <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhuma regra cadastrada.</p>
            <?php else: ?>
                <div class="admin-list-head hidden grid-cols-[1.4fr_0.6fr_1.2fr_1fr_0.9fr_auto] gap-3 px-3 py-2 lg:grid">
                    <div>Item</div>
                    <div>Level mín.</div>
                    <div>Flags aceitas</div>
                    <div>Recompensa</div>
                    <div>Status</div>
                    <div class="text-right">Ações</div>
                </div>

                <?php foreach ($rules as $rule): ?>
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
                    <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.4fr_0.6fr_1.2fr_1fr_0.9fr_auto] lg:items-center">
                        <div class="min-w-0">
                            <span class="admin-list-label">Item</span>
                            <div class="flex items-center gap-2">
                                <?php if ($rule->proto): ?>
                                    <img src="<?= e(item_image($rule->proto->image)) ?>" alt="" class="w-8 h-8 object-contain rounded bg-[#111111] border border-[#222222]">
                                    <div class="min-w-0">
                                        <span class="font-bold text-[#FAFAFA] block truncate"><?= e($rule->proto->name) ?></span>
                                        <span class="text-[10px] text-[#737373]">S<?= e($rule->proto->section) ?> / I<?= e($rule->proto->id_item) ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="font-bold text-[#FAFAFA]">#<?= e($rule->item_proto_id) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <span class="admin-list-label">Level mín.</span>
                            <p class="text-[#A1A1A1]">+<?= e($rule->min_level) ?></p>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Flags aceitas</span>
                            <p class="text-[#A1A1A1]"><?= e($flagText) ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Recompensa</span>
                            <p>
                                <span class="font-semibold text-[#FAFAFA]"><?= e(number_format($rule->reward_amount, 0, ',', '.')) ?></span>
                                <span class="text-[#A1A1A1]"><?= e($coinIds[$rule->currency_type] ?? '—') ?></span>
                            </p>
                        </div>
                        <div>
                            <span class="admin-list-label">Status</span>
                            <form action="<?= e(to('admin.recycle.rules.toggle', ['rule' => $rule->id])) ?>" method="POST" class="m-0 flex items-center gap-2">
                                <?= csrf() ?>
                                <?= method('PATCH') ?>
                                <span class="text-[10px] font-bold <?= e($rule->status ? 'text-emerald-400' : 'text-red-500') ?> uppercase"><?= e($rule->status ? 'Ativo' : 'Inativo') ?></span>
                                <button type="submit" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors <?= e($rule->status ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                                    <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e($rule->status ? 'translate-x-6' : 'translate-x-1') ?>"></span>
                                </button>
                            </form>
                        </div>
                        <div class="flex items-center gap-2 lg:justify-end">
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
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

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