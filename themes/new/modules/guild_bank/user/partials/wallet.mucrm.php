<?php
$allowedKeys = \MUCRM\modules\guild_bank\support\guild_bank_service::allowed_coin_keys();
$walletsByKey = [];
foreach ($account->wallets as $w) {
    $walletsByKey[(int) $w->coin_key] = $w;
}
?>
<div class="space-y-4">
    <p class="text-[11px] text-zinc-500">
        Qualquer membro pode depositar. É contribuição — <span class="text-zinc-300">ninguém retira saldo pelo site</span>
        (só o admin). Cada depósito gera log no histórico da guild.
    </p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
        <?php foreach ($allowedKeys as $coinKey): ?>
            <?php $w = $walletsByKey[$coinKey] ?? null; ?>
            <div class="rounded border border-zinc-800 p-3">
                <p class="text-[10px] uppercase text-zinc-500"><?= e($coinsCfg[$coinKey]['name'] ?? ('#' . $coinKey)) ?></p>
                <p class="text-xl font-bold text-zinc-100"><?= e(number_format((int) ($w->balance ?? 0), 0, ',', '.')) ?></p>
                <p class="text-[10px] text-zinc-600 mt-1">
                    Depositado: <?= e(number_format((int) ($w->total_deposited ?? 0), 0, ',', '.')) ?>
                </p>
            </div>
        <?php endforeach; ?>
        <?php if ($allowedKeys === []): ?>
            <p class="text-sm text-zinc-500 col-span-full">Nenhuma moeda liberada pelo admin em <code>guild_bank.coins</code>.</p>
        <?php endif; ?>
    </div>

    <?php if ($perms['deposit_coin'] && $allowedKeys !== []): ?>
        <form method="POST" action="<?= e(to('plugins.guild_bank.deposit_coin')) ?>" class="rounded border border-zinc-800 p-3 grid grid-cols-1 md:grid-cols-3 gap-2 items-end">
            <?= csrf() ?>
            <?= view('_components.web.sub_title', ['title' => 'Depositar (pessoal → guild)']) ?>
            <div>
                <label class="text-[10px] uppercase text-zinc-500">Moeda</label>
                <select name="coin_key" class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100 placeholder:text-zinc-500" required>
                    <?php foreach ($allowedKeys as $coinKey): ?>
                        <option value="<?= e($coinKey) ?>"><?= e($coinsCfg[$coinKey]['name'] ?? $coinKey) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="text-[10px] uppercase text-zinc-500">Valor</label>
                <input type="number" min="1" name="amount" class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100 placeholder:text-zinc-500" required />
            </div>
            <button class="px-3 py-2 rounded bg-emerald-800 text-white text-sm font-semibold">Depositar</button>
        </form>
    <?php endif; ?>
</div>
