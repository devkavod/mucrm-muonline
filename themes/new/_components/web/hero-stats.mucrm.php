<?php
$weosHeroStats = [
    ['label' => 'Experiência', 'value' => config('app.server.experience')],
    ['label' => 'Level máx.', 'value' => config('app.server.max_level')],
    ['label' => 'Reset', 'value' => trim((string) config('app.server.type_reset'))],
    ['label' => 'Versão', 'value' => config('app.server.version')],
];
?>

<dl class="mt-6 grid w-full max-w-2xl grid-cols-2 gap-px overflow-hidden rounded border border-zinc-800/60 bg-zinc-800/60 sm:grid-cols-4">
    <?php foreach ($weosHeroStats as $stat): ?>
        <div class="bg-surface/80 px-4 py-3">
            <dt class="text-[11px] font-medium uppercase tracking-wider text-bronze-300"><?= e($stat['label']) ?></dt>
            <dd class="mt-1 font-serif text-lg font-bold text-white"><?= e($stat['value']) ?></dd>
        </div>
    <?php endforeach; ?>
</dl>
