<div class="space-y-2">
<p class="text-[11px] text-zinc-500">Log permanente da guild (itens, moedas, joias, admin). Todos os membros veem.</p>
<div class="overflow-x-auto rounded border border-zinc-800">
    <table class="w-full text-xs text-left">
        <thead class="bg-zinc-900 text-zinc-500 uppercase tracking-wider">
            <tr>
                <th class="px-2 py-2">Data</th>
                <th class="px-2 py-2">Op</th>
                <th class="px-2 py-2">Recurso</th>
                <th class="px-2 py-2">Qtd</th>
                <th class="px-2 py-2">Saldo</th>
                <th class="px-2 py-2">Conta</th>
                <th class="px-2 py-2">Char</th>
                <th class="px-2 py-2">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-900">
            <?php if (count($history ?? []) === 0): ?>
                <tr><td colspan="8" class="px-2 py-3 text-zinc-500">Sem movimentações.</td></tr>
            <?php else: ?>
                <?php foreach ($history as $row): ?>
                    <tr class="text-zinc-300">
                        <td class="px-2 py-1.5 whitespace-nowrap"><?= e((string) $row->created_at) ?></td>
                        <td class="px-2 py-1.5"><?= e($row->op_type) ?></td>
                        <td class="px-2 py-1.5"><?= e($row->resource_type) ?> <?= e($row->resource_key) ?></td>
                        <td class="px-2 py-1.5"><?= e(number_format((int) $row->amount, 0, ',', '.')) ?></td>
                        <td class="px-2 py-1.5 text-zinc-500">
                            <?php if ($row->balance_before !== null || $row->balance_after !== null): ?>
                                <?= e($row->balance_before) ?> → <?= e($row->balance_after) ?>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td class="px-2 py-1.5"><?= e($row->account_login) ?></td>
                        <td class="px-2 py-1.5"><?= e($row->character_name) ?></td>
                        <td class="px-2 py-1.5"><?= e($row->status) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</div>
