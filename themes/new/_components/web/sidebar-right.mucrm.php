<div x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)" x-init="start()" class="flex flex-col gap-2">
    <div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
        <?= view('_components.web.panel-head', ['title' => 'Eventos Diários']) ?>
        <div class="p-5">
            <template x-for="event in dailyList" :key="event.name">
                <div class="mb-0.5 flex items-center justify-between gap-2.5 bg-zinc-900 px-3 py-2 text-xs">
                    <span x-text="event.name" :class="event.diff <= 60 ? 'text-white' : 'text-zinc-400'"></span>
                    <span x-text="event.countdown" class="text-right font-semibold" :class="event.diff <= 60 ? 'text-brand-400' : 'text-white'"></span>
                </div>
            </template>
        </div>
    </div>

    <div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
        <?= view('_components.web.panel-head', ['title' => 'Eventos Semanais']) ?>
        <div class="p-5">
            <template x-for="event in weeklyList" :key="event.name">
                <div class="mb-0.5 flex items-center justify-between gap-2.5 bg-zinc-900 px-3 py-2 text-xs">
                    <span class="flex flex-col">
                        <span x-text="event.name" :class="event.diff <= 60 ? 'text-white' : 'text-zinc-400'"></span>
                        <span x-text="event.dayName" class="text-[10.5px] text-zinc-500"></span>
                    </span>
                    <span x-text="event.countdown" class="text-right font-semibold" :class="event.diff <= 60 ? 'text-brand-400' : 'text-white'"></span>
                </div>
            </template>
        </div>
    </div>
</div>
