<?php
/* Servidores: só nome e status (Online/Offline). Quantidade de jogadores não é exibida a pedido do cliente. */
$weosServerOn = (bool) config('app.server.status', 1);
$weosServers  = array_map('strval', array_keys((array) get_accounts_online()));

if (!$weosServers) {
    $weosServers = [(string) config('app.server.name')];
}
?>
<span class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-bronze-300">Servidores</span>

<div class="flex flex-col gap-0.5">
    <?php foreach ($weosServers as $server): ?>
        <div class="flex items-center justify-between gap-2 bg-zinc-900 px-3 py-2.5 text-xs">
            <span class="min-w-0 truncate font-semibold text-white"><?= e($server) ?></span>
            <span class="shrink-0 font-semibold <?= $weosServerOn ? 'text-brand-400' : 'text-red-500' ?>"><?= $weosServerOn ? 'Online' : 'Offline' ?></span>
        </div>
    <?php endforeach; ?>
</div>

<span class="mb-2 mt-5 block text-[11px] font-semibold uppercase tracking-wider text-bronze-300">Servidor</span>
