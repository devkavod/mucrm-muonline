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
        <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
            <?php if (!$rows): ?>
                <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhuma movimentação no período.</p>
            <?php else: ?>
                <div class="admin-list-head hidden grid-cols-[0.9fr_0.7fr_1.4fr_1fr_0.8fr_0.9fr_auto] gap-3 px-3 py-2 lg:grid">
                    <div>Data</div>
                    <div>Tipo</div>
                    <div>Descrição</div>
                    <div>Categoria</div>
                    <div>Status</div>
                    <div class="text-right">Valor</div>
                    <div class="text-right">Ações</div>
                </div>
                <?php foreach ($rows as $row): ?>
                    <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[0.9fr_0.7fr_1.4fr_1fr_0.8fr_0.9fr_auto] lg:items-center">
                        <div>
                            <span class="admin-list-label">Data</span>
                            <p class="text-xs text-[#A1A1A1]"><?= e(!empty($row['occurred_at']) ? date('d/m/Y H:i', strtotime((string) $row['occurred_at'])) : '—') ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Tipo</span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'bg-emerald-950/30 text-emerald-300' : 'bg-rose-950/40 text-rose-300' ?>">
                                <?= ($row['direction'] ?? '') === 'income' ? 'Entrada' : 'Saída' ?>
                            </span>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Descrição</span>
                            <p class="truncate font-medium text-[#FAFAFA]"><?= e($row['title'] ?? '') ?></p>
                            <p class="text-xs text-[#737373]"><?= e(($row['source'] ?? '') === 'donation' ? 'Mercado Pago' : 'Manual') ?></p>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Categoria</span>
                            <p class="truncate text-[#A1A1A1]"><?= e($row['category'] ?? '') ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Status</span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#111111] text-[#A1A1A1]"><?= e($row['status'] ?? '') ?></span>
                        </div>
                        <div class="lg:text-right">
                            <span class="admin-list-label">Valor</span>
                            <p class="font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'text-emerald-400' : 'text-rose-600' ?>">
                                <?= e((($row['direction'] ?? '') === 'income' ? '+' : '-') . ' ' . $money($row['amount'] ?? 0)) ?>
                            </p>
                        </div>
                        <div class="lg:text-right">
                            <span class="admin-list-label">Ações</span>
                            <?php if (!empty($row['editable']) && !empty($row['entry_id'])): ?>
                                <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $row['entry_id']])) ?>" class="text-xs font-semibold text-[#A1A1A1] hover:text-[#FAFAFA]">Editar</a>
                            <?php else: ?>
                                <span class="text-xs text-zinc-300">—</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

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
