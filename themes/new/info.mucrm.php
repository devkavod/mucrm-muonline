<?php
$server = [
    'Nome'           => config('app.server.name'),
    'Versão'         => config('app.server.version'),
    'Experiência'    => config('app.server.experience'),
    'Bug Bless'      => config('app.server.bug_bless'),
    'Level Máximo'   => config('app.server.max_level'),
    'Pontos Máximos' => number_format((float) config('app.server.max_points'), 0, ',', '.'),
    'Tipo de Reset'  => trim((string) config('app.server.type_reset')),
];

$weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$events   = [];

foreach (config('events.daily') as $event) {
    if ($event['active']) {
        $total    = count($event['times']);
        $events[] = ['name' => $event['name'], 'when' => $total === 1 ? 'Todo dia às ' . $event['times'][0] : $total . ' horários por dia', 'icon' => 'clock'];
    }
}

foreach (config('events.weekly') as $event) {
    if ($event['active']) {
        $days     = implode(', ', array_map(static fn (int $day): string => $weekdays[$day], $event['days']));
        $events[] = ['name' => $event['name'], 'when' => $days . ' · ' . implode(', ', $event['times']), 'icon' => 'calendar-days'];
    }
}

if (config('app.castle_siege.active')) {
    $events[] = ['name' => 'Castle Siege', 'when' => config('app.castle_siege.next_battle'), 'icon' => 'castle'];
}

$plans    = ['Free', 'Silver', 'Gold'];
$features = [
    'Alterar Nickname'    => [false, true, true],
    'Resets Acumulativos' => [true, true, true],
    'Master Reset'        => [false, false, true],
];
$commands = ['/online' => 'Verifica se o servidor está online'];

$sectionTitle = 'mb-3 font-serif text-sm font-bold uppercase tracking-wide text-bronze-100';
$card         = 'rounded-sm border border-zinc-800/60 bg-card p-3';
?>
<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Informações do Servidor']) ?>

    <div class="space-y-6 p-6">
        <section>
            <h2 class="<?= e($sectionTitle) ?>">Servidor</h2>
            <dl class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                <?php foreach ($server as $label => $value): ?>
                    <div class="<?= e($card) ?>">
                        <dt class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500"><?= e($label) ?></dt>
                        <dd class="mt-1 truncate font-serif text-lg font-bold text-white"><?= e($value) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Eventos</h2>
            <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <?php foreach ($events as $event): ?>
                    <li class="<?= e($card) ?> flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-bronze-500/40 bg-zinc-900 text-bronze-300"><i data-lucide="<?= e($event['icon']) ?>" class="h-5 w-5"></i></span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold text-zinc-100"><?= e($event['name']) ?></span>
                            <span class="block truncate text-xs text-zinc-500"><?= e($event['when']) ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section id="vip" class="scroll-mt-28">
            <h2 class="<?= e($sectionTitle) ?>">Comparativo de Planos</h2>
            <div class="overflow-x-auto rounded-sm border border-zinc-800/60">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-800/60 bg-card">
                            <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Recurso</th>
                            <?php foreach ($plans as $index => $plan): ?>
                                <th class="w-24 px-4 py-3 text-center font-serif text-sm font-bold <?= $index === 2 ? 'bg-brand-500/10 text-brand-400' : 'text-zinc-200' ?>"><?= e($plan) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/60">
                        <?php foreach ($features as $feature => $availability): ?>
                            <tr class="transition-colors hover:bg-zinc-900">
                                <td class="px-4 py-3 font-medium text-zinc-200"><?= e($feature) ?></td>
                                <?php foreach ($availability as $index => $available): ?>
                                    <td class="px-4 py-3 text-center <?= $index === 2 ? 'bg-brand-500/10' : '' ?>">
                                        <i data-lucide="<?= $available ? 'check' : 'x' ?>" class="mx-auto h-4 w-4 <?= $available ? 'text-brand-400' : 'text-zinc-600' ?>" aria-hidden="true"></i>
                                        <span class="sr-only"><?= $available ? 'Sim' : 'Não' ?></span>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Comandos</h2>
            <ul class="divide-y divide-zinc-800/60 rounded-sm border border-zinc-800/60">
                <?php foreach ($commands as $command => $description): ?>
                    <li class="flex items-center gap-4 px-4 py-3">
                        <code class="shrink-0 rounded-sm bg-zinc-900 px-2 py-1 font-mono text-xs font-medium text-brand-400"><?= e($command) ?></code>
                        <span class="text-sm text-zinc-400"><?= e($description) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</div>
