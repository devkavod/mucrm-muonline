<?php
$tabs = [
    'overview'    => 'Visão Geral',
    'vault'       => 'Baú Virtual',
    'wallet'      => 'Carteira',
    'jewels'      => 'Joias',
    'permissions' => 'Permissões',
    'history'     => 'Histórico',
];
$coinName = $coinsCfg[$buyCoin]['name'] ?? 'Moedas';
?>
<div class="rounded border border-zinc-900 bg-zinc-950 font-sans select-none overflow-hidden">
    <div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
        <?= view('_components.web.title', ['title' => 'Sistema da Guild']) ?>
    </div>

    <div class="p-4 space-y-4">

        <?php if (($blocked ?? null) === 'no_guild'): ?>
            <p class="text-sm text-zinc-400">Você precisa ter um personagem em uma guild para usar este sistema.</p>
        <?php elseif (($blocked ?? null) === 'not_purchased'): ?>
            <div class="space-y-3">
                <p class="text-sm text-zinc-300">
                    Guild <span class="text-white font-semibold"><?= e($ctx->guildName) ?></span>
                    ainda não possui o Baú Virtual + Carteira.
                </p>
                <?php if ($ctx->isMaster): ?>
                    <p class="text-xs text-zinc-500">Aquisição permanente: <span class="text-amber-400 font-bold"><?= e(number_format($price, 0, ',', '.')) ?> <?= e($coinName) ?></span></p>
                    <form method="POST" action="<?= e(to('plugins.guild_bank.purchase')) ?>">
                        <?= csrf() ?>
                        <button type="submit" class="px-4 py-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 hover:from-brand-500 hover:to-brand-300 text-white text-sm font-semibold">
                            Adquirir agora
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-sm text-zinc-500">Somente o Guild Master (<?= e($ctx->guildMaster) ?>) pode adquirir.</p>
                <?php endif; ?>
            </div>
        <?php elseif (($blocked ?? null) === 'suspended'): ?>
            <p class="text-sm text-rose-400">Sistema suspenso pela administração. Recursos preservados.</p>
        <?php else: ?>
            <div class="flex flex-wrap gap-1 border-b border-zinc-800 pb-2">
                <?php foreach ($tabs as $key => $label): ?>
                    <?php if ($key === 'permissions' && empty($perms['is_master'])) continue; ?>
                    <a href="<?= e(to('plugins.guild_bank.index', ['tab' => $key])) ?>"
                        class="px-3 py-1.5 rounded text-xs font-semibold uppercase tracking-wider <?= $tab === $key ? 'bg-blue-900/50 text-blue-300' : 'text-zinc-500 hover:text-zinc-200' ?>">
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($online)): ?>
                <div class="text-xs text-amber-400 bg-amber-950/30 border border-amber-900/40 rounded px-3 py-2">
                    Conta online no jogo — depósitos/retiradas de itens e joias ficam bloqueados.
                </div>
            <?php endif; ?>

            <?php if ($tab === 'overview'): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded border border-zinc-800 bg-zinc-900/50 p-3">
                        <p class="text-[10px] uppercase text-zinc-500">Guild</p>
                        <p class="text-white font-bold"><?= e($account->guild_name) ?></p>
                        <p class="text-xs text-zinc-400 mt-1">Master: <?= e($ctx->guildMaster) ?></p>
                    </div>
                    <div class="rounded border border-zinc-800 bg-zinc-900/50 p-3">
                        <p class="text-[10px] uppercase text-zinc-500">Baú Virtual</p>
                        <p class="text-white font-bold"><?= e($usedSlots) ?> / <?= e($totalCapacity) ?></p>
                        <p class="text-xs text-zinc-400 mt-1">
                            <?= e((int) ($account->vault_pages ?: 1)) ?> página(s) ·
                            <?= e((int) $account->vault_capacity) ?> células/página
                        </p>
                    </div>
                    <div class="rounded border border-zinc-800 bg-zinc-900/50 p-3">
                        <p class="text-[10px] uppercase text-zinc-500">Status</p>
                        <p class="text-emerald-400 font-bold">Ativo</p>
                        <p class="text-xs text-zinc-400 mt-1">Compra permanente</p>
                    </div>
                </div>

                <?php if ($perms['view_wallet']): ?>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mt-2">
                        <?php foreach ($account->wallets as $w): ?>
                            <div class="rounded border border-zinc-800 p-3 text-center">
                                <p class="text-[10px] uppercase text-zinc-500"><?= e($coinsCfg[$w->coin_key]['name'] ?? ('Coin #' . $w->coin_key)) ?></p>
                                <p class="text-lg font-bold text-zinc-100"><?= e(number_format($w->balance, 0, ',', '.')) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($tab === 'vault' && $perms['view_vault']): ?>
                <?= view('guild_bank.user.partials.vault', [
                    'perms'         => $perms,
                    'ctx'           => $ctx,
                    'personalVault' => $personalVault,
                    'guildVault'    => $guildVault,
                    'online'        => $online,
                    'account'       => $account,
                    'usedSlots'     => $usedSlots,
                    'totalCapacity' => $totalCapacity,
                    'pagePrice'     => $pagePrice,
                    'pageCoin'      => $pageCoin,
                    'coinsCfg'      => $coinsCfg,
                ]) ?>
            <?php elseif ($tab === 'vault'): ?>
                <p class="text-sm text-zinc-500">Sem permissão para ver o baú.</p>
            <?php endif; ?>

            <?php if ($tab === 'wallet' && $perms['view_wallet']): ?>
                <?= view('guild_bank.user.partials.wallet', compact('account', 'perms', 'coinsCfg')) ?>
            <?php elseif ($tab === 'wallet'): ?>
                <p class="text-sm text-zinc-500">Sem permissão para ver a carteira.</p>
            <?php endif; ?>

            <?php if ($tab === 'jewels'): ?>
                <?= view('guild_bank.user.partials.jewels', compact('account', 'perms', 'jewelCfg', 'personalVault', 'online')) ?>
            <?php endif; ?>

            <?php if ($tab === 'permissions' && $perms['is_master']): ?>
                <?= view('guild_bank.user.partials.permissions', compact('ctx', 'memberPerms')) ?>
            <?php endif; ?>

            <?php if ($tab === 'history' && $perms['history']): ?>
                <?= view('guild_bank.user.partials.history', compact('history')) ?>
            <?php elseif ($tab === 'history'): ?>
                <p class="text-sm text-zinc-500">Sem permissão para ver o histórico.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
