<?php
$groupLabel = 'px-5 pb-1 pt-3 text-[10px] font-semibold uppercase tracking-wider text-bronze-300';
$row        = 'flex items-center gap-3 px-5 py-2.5 transition-colors hover:bg-zinc-900';
$countdown  = "event.diff <= 60 ? 'text-brand-400' : 'text-zinc-300'";
?>
<section class="flex min-w-0 flex-col rounded-sm border border-zinc-800/60 bg-zinc-950 lg:col-span-2 xl:col-span-1" x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)" x-init="start()">
    <?= view('_components.web.panel-head', ['title' => 'Eventos Automáticos']) ?>

    <div class="flex-1 pb-2">
        <p class="<?= e($groupLabel) ?>">Diários</p>
        <template x-for="event in dailyList" :key="event.name">
            <div class="<?= e($row) ?>">
                <span class="min-w-0 flex-1 truncate text-sm font-semibold text-zinc-100" x-text="event.name"></span>
                <span class="shrink-0 text-sm font-semibold tabular-nums" :class="<?= e($countdown) ?>" x-text="event.countdown"></span>
            </div>
        </template>

        <p class="<?= e($groupLabel) ?>">Semanais</p>
        <template x-for="event in weeklyList" :key="event.name">
            <div class="<?= e($row) ?>">
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold text-zinc-100" x-text="event.name"></span>
                    <span class="block text-[11px] capitalize text-zinc-500" x-text="event.dayName"></span>
                </span>
                <span class="shrink-0 text-sm font-semibold tabular-nums" :class="<?= e($countdown) ?>" x-text="event.countdown"></span>
            </div>
        </template>
    </div>
</section>
