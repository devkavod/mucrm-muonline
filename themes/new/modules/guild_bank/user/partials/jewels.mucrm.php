<?php
$stackMax = \MUCRM\modules\guild_bank\support\guild_jewel_service::stack_max();
?>
<div class="space-y-4">
    <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
        <?php foreach ($account->jewels as $j): ?>
            <div class="rounded border border-zinc-800 p-3">
                <p class="text-xs text-zinc-400"><?= e($jewelCfg[$j->jewel_key]['name'] ?? $j->jewel_key) ?></p>
                <p class="text-xl font-bold text-zinc-100"><?= e(number_format($j->balance, 0, ',', '.')) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($perms['deposit_jewel'] && empty($online) && !empty($personalVault['map'])): ?>
        <form method="POST" action="<?= e(to('plugins.guild_bank.deposit_jewel')) ?>" class="rounded border border-zinc-800 p-3 grid grid-cols-1 md:grid-cols-4 gap-2 items-end">
            <?= csrf() ?>
            <?= view('_components.web.sub_title', ['title' => 'Depositar joias (stack completo do slot)']) ?>
            <div>
                <label class="text-[10px] uppercase text-zinc-500">Tipo</label>
                <select name="jewel_key" class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required>
                    <?php foreach ($jewelCfg as $key => $cfg): ?>
                        <option value="<?= e($key) ?>"><?= e($cfg['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-[10px] uppercase text-zinc-500">Slot do baú</label>
                <select name="hex" class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required>
                    <?php foreach ($personalVault['map'] as $line => $cols): ?>
                        <?php foreach ($cols as $col => $it): ?>
                            <option value="<?= e($it['hex']) ?>">
                                <?= e($it['display_name'] ?? $it['name']) ?> x<?= e($it['quantity'] ?? 1) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="text-[10px] uppercase text-zinc-500">Qtd (máx. <?= e($stackMax) ?>)</label>
                <input type="number" min="1" max="<?= e($stackMax) ?>" name="quantity" value="1" class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required />
            </div>
            <button class="md:col-span-4 px-3 py-2 rounded bg-emerald-800 text-white text-sm font-semibold">Depositar</button>
        </form>
    <?php endif; ?>

    <?php if ($perms['withdraw_jewel'] && empty($online)): ?>
        <form method="POST" action="<?= e(to('plugins.guild_bank.withdraw_jewel')) ?>" class="rounded border border-zinc-800 p-3 grid grid-cols-1 md:grid-cols-3 gap-2 items-end">
            <?= csrf() ?>
            <?= view('_components.web.sub_title', ['title' => 'Retirar joias → baú pessoal']) ?>
            <div>
                <label class="text-[10px] uppercase text-zinc-500">Tipo</label>
                <select name="jewel_key" class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required>
                    <?php foreach ($jewelCfg as $key => $cfg): ?>
                        <option value="<?= e($key) ?>"><?= e($cfg['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="text-[10px] uppercase text-zinc-500">Quantidade (máx. <?= e($stackMax) ?>)</label>
                <input type="number" min="1" max="<?= e($stackMax) ?>" name="quantity" value="1" class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required />
            </div>
            <button class="px-3 py-2 rounded bg-blue-800 text-white text-sm font-semibold">Retirar</button>
        </form>
    <?php endif; ?>
</div>
