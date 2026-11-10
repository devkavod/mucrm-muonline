<?php
/* Servidores (status, jogadores e lotação) + total online e botão para a página de jogadores online. */
$weosOnline    = (array) get_accounts_online();
$weosServerOn  = (bool) config('app.server.status', 1);
$weosMaxOnline = max(1, (int) config('app.server.max_online', 300));
$weosServers   = [];

foreach ($weosOnline as $name => $total) {
    $weosServers[] = ['name' => (string) $name, 'total' => (int) $total];
}

if (!$weosServers) {
    $weosServers[] = ['name' => (string) config('app.server.name'), 'total' => 0];
}

$weosTotal = array_sum(array_column($weosServers, 'total'));
?>
<span class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-bronze-300">Servidores</span>

<div class="flex flex-col gap-0.5">
    <?php foreach ($weosServers as $server): ?>
        <?php $pct = $weosServerOn ? min(100, (int) round($server['total'] / $weosMaxOnline * 100)) : 0; ?>
        <div class="bg-zinc-900 px-3 py-2.5">
            <div class="flex items-center justify-between gap-2 text-xs">
                <span class="min-w-0 truncate font-semibold text-white"><?= e($server['name']) ?></span>
                <span class="shrink-0 font-semibold <?= $weosServerOn ? 'text-brand-400' : 'text-red-500' ?>"><?= $weosServerOn ? e($server['total']) . ' online' : 'Offline' ?></span>
            </div>
            <div class="mt-2 h-1 overflow-hidden rounded-full bg-zinc-800">
                <div class="h-full rounded-full bg-brand-500 transition-all duration-500 w-[<?= e(max($weosServerOn ? 3 : 0, $pct)) ?>%]"></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<a href="<?= e(to('players.online')) ?>" class="group mt-2 flex items-center justify-between gap-3 rounded bg-gradient-to-r from-brand-600 to-brand-400 px-4 py-2.5 text-white transition-colors hover:from-brand-500 hover:to-brand-300">
    <span class="flex items-center gap-2.5">
        <i data-lucide="users" class="h-4 w-4"></i>
        <span class="text-sm font-semibold">Ver todos online</span>
    </span>
    <span class="flex items-center gap-1.5">
        <span class="rounded-sm bg-surface/25 px-2 py-0.5 text-xs font-bold"><?= e($weosTotal) ?></span>
        <i data-lucide="chevron-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5"></i>
    </span>
</a>

<span class="mb-2 mt-5 block text-[11px] font-semibold uppercase tracking-wider text-bronze-300">Servidor</span>
