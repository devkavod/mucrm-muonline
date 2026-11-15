<?= view('panels.admin._components.title', ['title' => 'Leilões']) ?>

<div class="mt-6 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-zinc-500">Gerencie leilões, premiações, lances e finalização.</p>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.auction.create',
            'label' => 'Novo leilão',
            'icon'  => 'plus-circle',
        ]) ?>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-zinc-50 text-left text-xs uppercase tracking-wider text-zinc-500">
                <tr>
                    <th class="px-4 py-3">Leilão</th>
                    <th class="px-4 py-3">Moeda</th>
                    <th class="px-4 py-3">Mínimo</th>
                    <th class="px-4 py-3">Encerramento</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Vencedor</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                <?php if ($auctions->count() === 0): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-zinc-400">Nenhum leilão cadastrado.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($auctions as $row): ?>
                    <?php
                        $coinName = config('user.coins')[(int) $row->coin]['name'] ?? ('#' . $row->coin);
                        $statusClass = match ($row->status) {
                            'active' => 'bg-emerald-100 text-emerald-700',
                            'finished' => 'bg-zinc-100 text-zinc-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                            default => 'bg-amber-100 text-amber-700',
                        };
                    ?>
                    <tr>
                        <td class="px-4 py-3 font-semibold text-zinc-900"><?= e($row->name) ?></td>
                        <td class="px-4 py-3"><?= e($coinName) ?></td>
                        <td class="px-4 py-3"><?= e(number_format((int) $row->min_bid, 0, ',', '.')) ?></td>
                        <td class="px-4 py-3"><?= e(format_date($row->ends_at, 'd/m/Y H:i')) ?></td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold <?= e($statusClass) ?>">
                                <?= e($row->status) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3"><?= e($row->winner_account ?: '—') ?></td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap justify-end gap-2">
                                <a href="<?= e(to('admin.auction.edit', ['auction' => $row->id])) ?>"
                                    class="rounded-lg bg-zinc-100 px-2.5 py-1.5 text-xs font-semibold text-zinc-700 hover:bg-zinc-900 hover:text-white">Editar</a>
                                <a href="<?= e(to('admin.auction.items', ['auction' => $row->id])) ?>"
                                    class="rounded-lg bg-zinc-100 px-2.5 py-1.5 text-xs font-semibold text-zinc-700 hover:bg-zinc-900 hover:text-white">Itens</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?= $auctions->links() ?? '' ?>
</div>
