<?= view('panels.admin._components.title', ['title' => 'Despesas']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$tab = $filters['tab'] ?? 'all';
$tabs = [
    'all'       => 'Todas',
    'pending'   => 'Pendentes',
    'paid'      => 'Pagas',
    'overdue'   => 'Vencidas',
    'templates' => 'Recorrentes',
];
?>

<div class="space-y-4 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'expenses']) ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.finance.expense.create', 'label' => 'Nova despesa', 'icon' => 'plus-circle']) ?>
        <?= view('panels.admin._components.button-action', ['route' => 'admin.finance.categories', 'label' => 'Categorias', 'icon' => 'tags']) ?>
    </div>

    <?= view('finance.admin._partials.period-filter', ['action' => to('admin.finance.expenses'), 'filters' => $filters, 'extra' => ['tab' => $tab]]) ?>

    <div class="flex flex-wrap gap-1.5">
        <?php foreach ($tabs as $key => $label): ?>
            <a href="<?= e(to('admin.finance.expenses') . '?tab=' . urlencode($key) . '&period=' . urlencode($filters['period'] ?? 'last_30') . '&from=' . urlencode($filters['from'] ?? '') . '&to=' . urlencode($filters['to'] ?? '')) ?>"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold border <?= $tab === $key ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-[#0A0A0A] text-[#A1A1A1] border-[#222222] hover:bg-[#171717]' ?>">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
        <?php if (count($entries) === 0): ?>
            <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhuma despesa encontrada.</p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1.4fr_1fr_0.9fr_0.8fr_0.8fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Despesa</div>
                <div>Categoria</div>
                <div>Vencimento</div>
                <div>Status</div>
                <div>Valor</div>
                <div class="text-right">Ações</div>
            </div>
            <?php foreach ($entries as $item): ?>
                <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.4fr_1fr_0.9fr_0.8fr_0.8fr_auto] lg:items-center">
                    <div class="min-w-0">
                        <span class="admin-list-label">Despesa</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($item->title) ?></p>
                        <p class="text-xs text-[#737373]">
                            <?php if ($item->is_template): ?>
                                Recorrência: <?= e($item->recurrence) ?> · próxima <?= e($item->next_run_at ? date('d/m/Y', strtotime((string) $item->next_run_at)) : '—') ?>
                            <?php else: ?>
                                <?= e($item->description ?: '—') ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Categoria</span>
                        <p class="truncate text-[#A1A1A1]"><?= e($categories[$item->category] ?? $item->category) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Vencimento</span>
                        <p class="<?= $item->is_overdue() ? 'text-rose-600 font-semibold' : 'text-[#A1A1A1]' ?>">
                            <?= e($item->due_date ? date('d/m/Y', strtotime((string) $item->due_date)) : '—') ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <?php if ($item->is_template): ?>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-950/40 text-indigo-700">Template</span>
                        <?php elseif ($item->is_pending()): ?>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-950/30 text-amber-300">Pendente</span>
                        <?php else: ?>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-950/30 text-emerald-300">Pago</span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="admin-list-label">Valor</span>
                        <p class="font-semibold text-rose-600"><?= e($money($item->amount)) ?></p>
                    </div>
                    <div class="flex items-center gap-1.5 lg:justify-end">
                        <?php if (!$item->is_template && $item->is_pending()): ?>
                        <form action="<?= e(to('admin.finance.entries.paid', ['entry' => $item->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('PUT') ?>
                            <button type="submit" class="px-2.5 py-1.5 text-xs rounded-lg bg-emerald-950/30 text-emerald-300 border border-emerald-900/40 hover:bg-emerald-600 hover:text-white">Pagar</button>
                        </form>
                        <?php endif; ?>
                        <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5"></i>
                        </a>
                        <form action="<?= e(to('admin.finance.entries.delete', ['entry' => $item->id])) ?>" method="POST" onsubmit="return confirm('Remover este lançamento?')" class="m-0">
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
    <div class="mt-4"><?= $entries->links() ?></div>
</div>
