<?= view('panels.admin._components.title', ['title' => 'Prêmios dos Jogadores']) ?>

<div class="mt-6 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <form method="GET" action="<?= e(to('admin.prizes')) ?>" class="flex flex-wrap items-end gap-3 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm">
        <div>
            <label class="mb-1 block text-xs font-semibold text-zinc-600">Status</label>
            <select name="status" class="rounded border border-zinc-200 px-3 py-2 text-sm">
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pendentes</option>
                <option value="claimed" <?= $status === 'claimed' ? 'selected' : '' ?>>Resgatados</option>
                <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Todos</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold text-zinc-600">Conta</label>
            <input type="text" name="account" value="<?= e($accountFilter ?? '') ?>"
                class="rounded border border-zinc-200 px-3 py-2 text-sm" placeholder="memb___id">
        </div>
        <button type="submit" class="rounded bg-zinc-900 px-4 py-2 text-xs font-bold text-white">Filtrar</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-zinc-50 text-left text-xs uppercase text-zinc-500">
                <tr>
                    <th class="px-4 py-3">Conta</th>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Attrs</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Recebido</th>
                    <th class="px-4 py-3">Resgatado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                <?php foreach ($prizes as $prize): ?>
                    <tr>
                        <td class="px-4 py-3 font-semibold"><?= e($prize->account) ?></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <?php if ($prize->proto): ?>
                                    <img src="<?= e(item_image($prize->proto->image)) ?>" alt="" class="h-8 w-8 object-contain">
                                    <span><?= e($prize->proto->name) ?></span>
                                <?php else: ?>
                                    #<?= e($prize->item_proto_id) ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-zinc-600">
                            +<?= e($prize->item_level) ?>
                            <?= $prize->item_excellent ? ' · Exc ' . e($prize->item_excellent) : '' ?>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-[11px] font-bold <?= $prize->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' ?>">
                                <?= e($prize->status) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3"><?= e(format_date($prize->received_at, 'd/m/Y H:i')) ?></td>
                        <td class="px-4 py-3"><?= e(format_date($prize->claimed_at, 'd/m/Y H:i') ?: '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($prizes->count() === 0): ?>
                    <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-400">Nenhum prêmio encontrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?= $prizes->links() ?? '' ?>
</div>
