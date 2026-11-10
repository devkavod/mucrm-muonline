<?php $weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb']; ?>
<div class="rounded-md border border-zinc-900 bg-zinc-950 font-sans overflow-hidden">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Calendário de Eventos']) ?>
    </div>

    <div class="p-3 space-y-3">
        <?php foreach (['daily' => 'Diários', 'weekly' => 'Semanais'] as $type => $label): ?>
            <?php if (!$schedule[$type]) continue; ?>
            <div class="space-y-1.5">
                <?= view('_components.web.sub_title', ['title' => $label]) ?>
                <?php foreach ($schedule[$type] as $event): ?>
                    <div class="rounded border border-zinc-800 bg-zinc-900/90 p-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-white font-medium"><?= e($event['name']) ?></span>
                            <?php if ($type === 'weekly'): ?>
                                <span class="text-zinc-400"><?= e(implode(', ', array_map(static fn(int $day): string => $weekdays[$day] ?? '', $event['days']))) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-1.5 flex flex-wrap gap-1">
                            <?php foreach ($event['times'] as $time): ?>
                                <span class="px-1.5 py-0.5 rounded bg-zinc-950 border border-zinc-800 text-[11px] text-zinc-300"><?= e($time) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
