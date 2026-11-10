<?php
$weosOnline    = get_accounts_online();
$weosServerOn  = (bool) config('app.server.status', 1);
$weosMaxOnline = max(1, (int) config('app.server.max_online', 300));
$weosServers   = [];

foreach ($weosOnline as $name => $total) {
    $weosServers[] = ['name' => (string) $name, 'total' => (int) $total, 'online' => $weosServerOn];
}

if (empty($weosServers)) {
    $weosServers[] = ['name' => (string) config('app.server.name'), 'total' => 0, 'online' => $weosServerOn];
}

if (count($weosServers) === 1) {
    $weosServers[] = [
        'name'   => 'Jogadores Online',
        'total'  => array_sum(array_map('intval', $weosOnline)),
        'online' => $weosServerOn,
        'link'   => to('players.online'),
        'desc'   => 'Ver jogadores',
    ];
}

$weosServers = array_slice($weosServers, 0, 2);
?>
<?php foreach ($weosServers as $i => $server): ?>
    <?php
    $pct   = $server['online'] ? min(100, round(($server['total'] / $weosMaxOnline) * 100)) : 0;
    $state = $server['online'] ? 'text-brand-400' : 'text-red-500';
    ?>
    <div class="flex h-[100px] items-center gap-4 rounded-sm border border-zinc-800/60 bg-zinc-950 bg-card px-5 lg:h-[120px]">
        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-bronze-500/40 bg-zinc-900 text-bronze-300">
            <i data-lucide="<?= $i === 0 ? 'shield' : 'crown' ?>" class="h-7 w-7"></i>
        </div>
        <div class="min-w-0 flex-1">
            <div class="flex items-center justify-between gap-2.5">
                <span class="truncate text-xs font-semibold uppercase tracking-wide text-zinc-100"><?= e($server['name']) ?></span>
                <span class="text-xs font-semibold <?= e($state) ?>"><?= $server['online'] ? 'Online' : 'Offline' ?></span>
            </div>
            <div class="my-2.5 h-1 overflow-hidden rounded-full bg-zinc-800">
                <div class="h-full bg-brand-500 transition-all duration-500 w-[<?= e(max($server['online'] ? 4 : 0, $pct)) ?>%]"></div>
            </div>
            <div class="flex items-center justify-between gap-2.5">
                <a href="<?= e($server['link'] ?? to('info')) ?>" class="text-[11px] text-bronze-300 underline underline-offset-2 transition-colors hover:text-white"><?= e($server['desc'] ?? 'Informações do servidor') ?></a>
                <span class="text-xs font-semibold <?= e($state) ?>"><?= e($server['online'] ? $server['total'] : 0) ?></span>
            </div>
        </div>
    </div>
<?php endforeach; ?>
