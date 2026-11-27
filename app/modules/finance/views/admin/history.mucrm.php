<?= view('panels.admin._components.title', ['title' => 'Histórico financeiro']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$q = http_build_query(array_filter([
    'period'    => $filters['period'] ?? null,
    'from'      => $filters['from'] ?? null,
    'to'        => $filters['to'] ?? null,
    'direction' => $filters['direction'] ?? null,
    'status'    => $filters['status'] ?? null,
    'q'         => $filters['search'] ?? null,
]));
?>

<div class="space-y-4 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'history']) ?>

    <?= view('finance.admin._partials.period-filter', ['action' => to('admin.finance.history'), 'filters' => $filters]) ?>

    <form method="GET" action="<?= e(to('admin.finance.history')) ?>" class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="hidden" name="period" value="<?= e($filters['period'] ?? 'last_30') ?>" />
        <input type="hidden" name="from" value="<?= e($filters['from'] ?? '') ?>" />
        <input type="hidden" name="to" value="<?= e($filters['to'] ?? '') ?>" />
        <div>
            <label class="block text-[10px] font-bold text-[#737373] uppercase tracking-widest mb-1.5">Tipo</label>
            <select name="direction" class="w-full bg-[#111111] border border-[#222222] rounded-lg px-3 py-2 text-sm">
                <option value="">Todos</option>
                <option value="income" <?= ($filters['direction'] ?? '') === 'income' ? 'selected' : '' ?>>Entradas</option>
                <option value="expense" <?= ($filters['direction'] ?? '') === 'expense' ? 'selected' : '' ?>>Saídas</option>
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-bold text-[#737373] uppercase tracking-widest mb-1.5">Status</label>
            <select name="status" class="w-full bg-[#111111] border border-[#222222] rounded-lg px-3 py-2 text-sm">
                <option value="">Todos</option>
                <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Aprovado</option>
                <option value="paid" <?= ($filters['status'] ?? '') === 'paid' ? 'selected' : '' ?>>Pago</option>
                <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pendente</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-[10px] font-bold text-[#737373] uppercase tracking-widest mb-1.5">Busca</label>
            <div class="flex gap-2">
                <input type="text" name="q" value="<?= e($filters['search'] ?? '') ?>" placeholder="Título, conta, referência..."
                    class="flex-1 bg-[#111111] border border-[#222222] rounded-lg px-3 py-2 text-sm outline-none focus:border-zinc-900" />
                <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-semibold">Buscar</button>
            </div>
        </div>
    </form>

    <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-[#FAFAFA]">Movimentações</h3>
            <p class="text-xs text-[#737373]"><?= e((int) $total) ?> registro(s)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-widest text-[#737373] border-b border-[#222222]">
                        <th class="pb-2 font-bold">Data</th>
                        <th class="pb-2 font-bold">Tipo</th>
                        <th class="pb-2 font-bold">Descrição</th>
                        <th class="pb-2 font-bold">Categoria</th>
                        <th class="pb-2 font-bold">Status</th>
                        <th class="pb-2 font-bold text-right">Valor</th>
                        <th class="pb-2 font-bold text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="">
                    <?php if (!$rows): ?>
                    <tr><td colspan="7" class="py-10 text-center text-[#737373] text-xs">Nenhuma movimentação no período.</td></tr>
                    <?php else: foreach ($rows as $row): ?>
                    <tr>
                        <td class="py-3 text-xs text-[#A1A1A1]"><?= e(!empty($row['occurred_at']) ? date('d/m/Y H:i', strtotime((string) $row['occurred_at'])) : '—') ?></td>
                        <td class="py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'bg-emerald-950/30 text-emerald-300' : 'bg-rose-950/40 text-rose-300' ?>">
                                <?= ($row['direction'] ?? '') === 'income' ? 'Entrada' : 'Saída' ?>
                            </span>
                        </td>
                        <td class="py-3">
                            <p class="font-medium text-[#FAFAFA]"><?= e($row['title'] ?? '') ?></p>
                            <p class="text-xs text-[#737373]"><?= e(($row['source'] ?? '') === 'donation' ? 'Mercado Pago' : 'Manual') ?></p>
                        </td>
                        <td class="py-3 text-[#A1A1A1]"><?= e($row['category'] ?? '') ?></td>
                        <td class="py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#111111] text-[#A1A1A1]"><?= e($row['status'] ?? '') ?></span>
                        </td>
                        <td class="py-3 text-right font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'text-emerald-400' : 'text-rose-600' ?>">
                            <?= e((($row['direction'] ?? '') === 'income' ? '+' : '-') . ' ' . $money($row['amount'] ?? 0)) ?>
                        </td>
                        <td class="py-3 text-right">
                            <?php if (!empty($row['editable']) && !empty($row['entry_id'])): ?>
                                <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $row['entry_id']])) ?>" class="text-xs font-semibold text-[#A1A1A1] hover:text-[#FAFAFA]">Editar</a>
                            <?php else: ?>
                                <span class="text-xs text-zinc-300">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pageCount > 1): ?>
        <div class="mt-4 flex items-center justify-center gap-2">
            <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                <a href="<?= e(to('admin.finance.history') . '?' . $q . '&page=' . $i) ?>"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border <?= $page === $i ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-[#0A0A0A] text-[#A1A1A1] border-[#222222]' ?>">
                    <?= e((string) $i) ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
