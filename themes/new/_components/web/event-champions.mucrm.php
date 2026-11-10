<?php
/*
 * Cards de campeões da sidebar, escritos um a um.
 * Só os dados (título, dica e vencedores) vêm de config/events_custom.php via events_handler::champion('chave').
 */
use MUCRM\http\web\handlers\events_handler;

$reiDoMu     = events_handler::champion('rei_do_mu');
$battleGuild = events_handler::champion('battle_guild');
?>
<div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => $reiDoMu['title'] ?: 'Rei do Mu', 'hint' => $reiDoMu['hint']]) ?>
    <div class="relative flex flex-col items-center gap-2.5 overflow-hidden px-6 py-5 text-center">
        <span class="pointer-events-none absolute inset-0 bg-bronze-glow opacity-60"></span>
        <?= view('_components.web.champion-slot', ['winner' => $reiDoMu['winners'][0] ?? [], 'type' => $reiDoMu['type'], 'size' => 'lg']) ?>
    </div>
</div>

<div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => $battleGuild['title'] ?: 'Battle Guild', 'hint' => $battleGuild['hint']]) ?>
    <div class="relative flex flex-col items-center gap-2.5 overflow-hidden px-6 py-5 text-center">
        <span class="pointer-events-none absolute inset-0 bg-bronze-glow opacity-60"></span>
        <?= view('_components.web.champion-slot', ['winner' => $battleGuild['winners'][0] ?? [], 'type' => $battleGuild['type'], 'size' => 'lg']) ?>
    </div>
</div>
