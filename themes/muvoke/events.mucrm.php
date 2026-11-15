<?php
/* Calendário de eventos (no Vue o calendário vive na aba "Eventos" de Info). Variáveis: $schedule, $timeline. */
require_once base_path('themes/muvoke/_helpers.php');

$weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$groups   = ['daily' => 'Eventos diários', 'weekly' => 'Eventos semanais'];
$now      = time();
?>
<?= view('_components.web.page-start', [
    'title'       => 'Calendário de eventos',
    'description' => 'Horários dos eventos automáticos do servidor (horário de Brasília).',
]) ?>
    <?php $any = false; ?>
    <?php foreach ($groups as $type => $label): ?>
        <?php if (empty($schedule[$type])) continue; ?>
        <?php $any = true; ?>
        <div class="space-y-3">
            <p class="label"><?= e($label) ?></p>
            <div class="grid gap-3 md:grid-cols-2">
                <?php foreach ($schedule[$type] as $event): ?>
                    <?php
                    $next   = $event['next'] ?? null;
                    $active = $next && $next['starts_at'] <= $now;
                    ?>
                    <article class="rounded-2xl border border-zinc-800 bg-black/25 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="min-w-0 truncate font-display text-base font-extrabold text-white"><?= e($event['name']) ?></h3>
                            <?php if ($active): ?>
                                <span class="chip-ok shrink-0">Em andamento</span>
                            <?php elseif ($next): ?>
                                <span class="chip-gold shrink-0">Próximo <?= e($next['time']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ($type === 'weekly'): ?>
                            <p class="mt-1 text-xs text-zinc-500"><?= e(implode(', ', array_map(static fn(int $day): string => $weekdays[$day] ?? '', $event['days']))) ?></p>
                        <?php endif; ?>
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <?php foreach ($event['times'] as $time): ?>
                                <span class="chip"><?= e($time) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (!$any): ?>
        <p class="empty">Nenhum evento configurado.</p>
    <?php endif; ?>
<?= view('_components.web.page-end') ?>
