<?= view('panels.admin._components.title', ['title' => 'Receitas']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$cats = \MUCRM\modules\finance\support\finance_schema::income_categories();
$methods = \MUCRM\modules\finance\support\finance_schema::payment_methods();
?>

<div class="space-y-4 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'revenues']) ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.finance.income.create', 'label' => 'Nova entrada manual', 'icon' => 'plus-circle']) ?>
    </div>

    <?= view('finance.admin._partials.period-filter', ['action' => to('admin.finance.revenues'), 'filters' => $filters]) ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php foreach ($totals as $row): ?>
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-[#222222] shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-[#737373] font-bold"><?= e($row['label']) ?></p>
            <p class="text-2xl font-semibold text-emerald-400 mt-1"><?= e($money($row['total'])) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="rounded-lg border border-[#222222] p-3">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <h3 class="text-sm font-medium text-[#FAFAFA]">Doações (Mercado Pago)</h3>
            <p class="text-xs text-[#737373]">Somente leitura · origem real em BRL</p>
        </div>
        <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
            <?php if (count($donations) === 0): ?>
                <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhuma doação no período.</p>
            <?php else: ?>
                <div class="admin-list-head hidden grid-cols-[1fr_0.8fr_0.8fr_1.2fr_0.9fr] gap-3 px-3 py-2 lg:grid">
                    <div>Conta</div>
                    <div>Status</div>
                    <div>Valor</div>
                    <div>Referência</div>
                    <div>Data</div>
                </div>
                <?php foreach ($donations as $donate): ?>
                    <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1fr_0.8fr_0.8fr_1.2fr_0.9fr] lg:items-center">
                        <div class="min-w-0">
                            <span class="admin-list-label">Conta</span>
                            <p class="truncate font-medium text-[#FAFAFA]"><?= e($donate->account ?: '—') ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Status</span>
                            <span class="text-xs <?= $donate->status === 'approved' ? 'text-emerald-300' : 'text-amber-300' ?>">
                                <?= e($donate->status === 'approved' ? 'Aprovado' : ($donate->status === 'pending' ? 'Pendente' : $donate->status)) ?>
                            </span>
                        </div>
                        <div>
                            <span class="admin-list-label">Valor</span>
                            <p class="font-medium text-emerald-400"><?= e($money($donate->price)) ?></p>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Referência</span>
                            <p class="truncate text-xs text-[#A1A1A1]"><?= e($donate->payment_id ?: $donate->external_reference ?: '—') ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Data</span>
                            <p class="text-xs text-[#A1A1A1]"><?= e($donate->created_at ? date('d/m/Y H:i', strtotime((string) $donate->created_at)) : '—') ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
        <div class="mt-3"><?= $donations->links() ?></div>
    </div>

    <div class="rounded-lg border border-[#222222] p-3">
        <h3 class="mb-3 text-sm font-medium text-[#FAFAFA]">Entradas manuais</h3>
        <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
            <?php if (count($manual) === 0): ?>
                <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhuma entrada manual no período.</p>
            <?php else: ?>
                <div class="admin-list-head hidden grid-cols-[1.3fr_1fr_0.9fr_0.8fr_auto] gap-3 px-3 py-2 lg:grid">
                    <div>Título</div>
                    <div>Categoria</div>
                    <div>Método</div>
                    <div>Valor</div>
                    <div class="text-right">Ações</div>
                </div>
                <?php foreach ($manual as $item): ?>
                    <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.3fr_1fr_0.9fr_0.8fr_auto] lg:items-center">
                        <div class="min-w-0">
                            <span class="admin-list-label">Título</span>
                            <p class="truncate font-medium text-[#FAFAFA]"><?= e($item->title) ?></p>
                            <p class="text-xs text-[#737373]"><?= e($item->paid_at ? date('d/m/Y H:i', strtotime((string) $item->paid_at)) : '—') ?></p>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Categoria</span>
                            <p class="truncate text-[#A1A1A1]"><?= e($cats[$item->category] ?? $item->category) ?></p>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Método</span>
                            <p class="truncate text-[#A1A1A1]"><?= e($methods[$item->payment_method] ?? $item->payment_method) ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Valor</span>
                            <p class="font-medium text-emerald-400"><?= e($money($item->amount)) ?></p>
                        </div>
                        <div class="flex items-center gap-1.5 lg:justify-end">
                            <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                                <i data-lucide="pencil" class="size-3.5"></i>
                            </a>
                            <form action="<?= e(to('admin.finance.entries.delete', ['entry' => $item->id])) ?>" method="POST" onsubmit="return confirm('Remover esta entrada?')" class="m-0">
                                <?= csrf() ?> <?= method('DELETE') ?>
                                <button type="submit" class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:border-red-900/50 hover:text-red-400">
                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
        <div class="mt-4"><?= $manual->links() ?></div>
    </div>
</div>
