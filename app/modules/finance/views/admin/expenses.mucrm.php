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

<div class="space-y-6 mt-4">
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
                class="px-3 py-1.5 rounded-lg text-xs font-semibold border <?= $tab === $key ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-50' ?>">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                        <th class="pb-2 font-bold">Despesa</th>
                        <th class="pb-2 font-bold">Categoria</th>
                        <th class="pb-2 font-bold">Vencimento</th>
                        <th class="pb-2 font-bold">Status</th>
                        <th class="pb-2 font-bold">Valor</th>
                        <th class="pb-2 font-bold text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-50">
                    <?php if (count($entries) === 0): ?>
                    <tr><td colspan="6" class="py-10 text-center text-zinc-400 text-xs">Nenhuma despesa encontrada.</td></tr>
                    <?php else: foreach ($entries as $item): ?>
                    <tr>
                        <td class="py-3">
                            <p class="font-medium text-zinc-900"><?= e($item->title) ?></p>
                            <p class="text-xs text-zinc-400">
                                <?php if ($item->is_template): ?>
                                    Recorrência: <?= e($item->recurrence) ?> · próxima <?= e($item->next_run_at ? date('d/m/Y', strtotime((string) $item->next_run_at)) : '—') ?>
                                <?php else: ?>
                                    <?= e($item->description ?: '—') ?>
                                <?php endif; ?>
                            </p>
                        </td>
                        <td class="py-3 text-zinc-600"><?= e($categories[$item->category] ?? $item->category) ?></td>
                        <td class="py-3 <?= $item->is_overdue() ? 'text-rose-600 font-semibold' : 'text-zinc-600' ?>">
                            <?= e($item->due_date ? date('d/m/Y', strtotime((string) $item->due_date)) : '—') ?>
                        </td>
                        <td class="py-3">
                            <?php if ($item->is_template): ?>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-50 text-indigo-700">Template</span>
                            <?php elseif ($item->is_pending()): ?>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700">Pendente</span>
                            <?php else: ?>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">Pago</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 font-semibold text-rose-600"><?= e($money($item->amount)) ?></td>
                        <td class="py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                <?php if (!$item->is_template && $item->is_pending()): ?>
                                <form action="<?= e(to('admin.finance.entries.paid', ['entry' => $item->id])) ?>" method="POST">
                                    <?= csrf() ?> <?= method('PUT') ?>
                                    <button type="submit" class="px-2.5 py-1.5 text-xs rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 hover:bg-emerald-600 hover:text-white">Pagar</button>
                                </form>
                                <?php endif; ?>
                                <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="p-2 rounded-lg bg-zinc-100 text-zinc-500 hover:bg-zinc-900 hover:text-white">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                </a>
                                <form action="<?= e(to('admin.finance.entries.delete', ['entry' => $item->id])) ?>" method="POST" onsubmit="return confirm('Remover este lançamento?')">
                                    <?= csrf() ?> <?= method('DELETE') ?>
                                    <button type="submit" class="p-2 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4"><?= $entries->links() ?></div>
    </div>
</div>
