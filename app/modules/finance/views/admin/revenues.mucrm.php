<?= view('panels.admin._components.title', ['title' => 'Receitas']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$cats = \MUCRM\modules\finance\support\finance_schema::income_categories();
$methods = \MUCRM\modules\finance\support\finance_schema::payment_methods();
?>

<div class="space-y-6 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'revenues']) ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.finance.income.create', 'label' => 'Nova entrada manual', 'icon' => 'plus-circle']) ?>
    </div>

    <?= view('finance.admin._partials.period-filter', ['action' => to('admin.finance.revenues'), 'filters' => $filters]) ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php foreach ($totals as $row): ?>
        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-zinc-400 font-bold"><?= e($row['label']) ?></p>
            <p class="text-2xl font-semibold text-emerald-600 mt-1"><?= e($money($row['total'])) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-zinc-900">Doações (Mercado Pago)</h3>
            <p class="text-xs text-zinc-400">Somente leitura · origem real em BRL</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                        <th class="pb-2 font-bold">Conta</th>
                        <th class="pb-2 font-bold">Status</th>
                        <th class="pb-2 font-bold">Valor</th>
                        <th class="pb-2 font-bold">Referência</th>
                        <th class="pb-2 font-bold">Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-50">
                    <?php if (count($donations) === 0): ?>
                    <tr><td colspan="5" class="py-8 text-center text-zinc-400 text-xs">Nenhuma doação no período.</td></tr>
                    <?php else: foreach ($donations as $donate): ?>
                    <tr>
                        <td class="py-3 font-medium text-zinc-800"><?= e($donate->account ?: '—') ?></td>
                        <td class="py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $donate->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                <?= e($donate->status) ?>
                            </span>
                        </td>
                        <td class="py-3 font-semibold text-emerald-600"><?= e($money($donate->price)) ?></td>
                        <td class="py-3 text-xs text-zinc-500"><?= e($donate->payment_id ?: $donate->external_reference ?: '—') ?></td>
                        <td class="py-3 text-xs text-zinc-500"><?= e($donate->created_at ? date('d/m/Y H:i', strtotime((string) $donate->created_at)) : '—') ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4"><?= $donations->links() ?></div>
    </div>

    <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
        <h3 class="text-sm font-semibold text-zinc-900 mb-4">Entradas manuais</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                        <th class="pb-2 font-bold">Título</th>
                        <th class="pb-2 font-bold">Categoria</th>
                        <th class="pb-2 font-bold">Método</th>
                        <th class="pb-2 font-bold">Valor</th>
                        <th class="pb-2 font-bold text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-50">
                    <?php if (count($manual) === 0): ?>
                    <tr><td colspan="5" class="py-8 text-center text-zinc-400 text-xs">Nenhuma entrada manual no período.</td></tr>
                    <?php else: foreach ($manual as $item): ?>
                    <tr>
                        <td class="py-3">
                            <p class="font-medium text-zinc-900"><?= e($item->title) ?></p>
                            <p class="text-xs text-zinc-400"><?= e($item->paid_at ? date('d/m/Y H:i', strtotime((string) $item->paid_at)) : '—') ?></p>
                        </td>
                        <td class="py-3 text-zinc-600"><?= e($cats[$item->category] ?? $item->category) ?></td>
                        <td class="py-3 text-zinc-600"><?= e($methods[$item->payment_method] ?? $item->payment_method) ?></td>
                        <td class="py-3 font-semibold text-emerald-600"><?= e($money($item->amount)) ?></td>
                        <td class="py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="p-2 rounded-lg bg-zinc-100 text-zinc-500 hover:bg-zinc-900 hover:text-white">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                </a>
                                <form action="<?= e(to('admin.finance.entries.delete', ['entry' => $item->id])) ?>" method="POST" onsubmit="return confirm('Remover esta entrada?')">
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
        <div class="mt-4"><?= $manual->links() ?></div>
    </div>
</div>
