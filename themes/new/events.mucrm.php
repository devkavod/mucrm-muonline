<?php
/*
 * Calendário de eventos: uma lista só, uma linha por evento, ordenada pelo próximo horário.
 * Clicar na linha mostra/esconde todos os horários. Faltando 5 minutos ou menos, o timer acende em azul.
 * A lógica (próximo horário, contagem, ordenação) fica no Alpine eventSchedule (assets/js/theme.js).
 */
$json     = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;
$weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$args     = implode(', ', [
    json_encode($timeline ?? [], $json),
    (int) time(),
    json_encode(date('Y-m-d'), $json),
    json_encode(date('Y-m-d', strtotime('+1 day')), $json),
]);
$chip = 'rounded-sm px-2 py-1 font-mono text-[11px] font-semibold';
?>
<section class="rounded-sm border border-zinc-800/60 bg-zinc-950" x-data="eventSchedule(<?= e($args) ?>)">
    <?= view('_components.web.panel-head', ['title' => 'Eventos Automáticos', 'deco' => 'calendar-clock']) ?>

    <?php if (!empty($timeline)): ?>
        <ul class="divide-y divide-zinc-800/60">
            <template x-for="row in rows" :key="row.key">
                <li>
                    <button type="button" @click="toggle(row.key)" :aria-expanded="!!open[row.key]" class="flex w-full items-center gap-4 px-5 py-3 text-left transition-colors hover:bg-zinc-900">
                        <span class="flex w-14 shrink-0 flex-col items-center rounded-sm bg-zinc-900 py-1.5">
                            <span class="font-mono text-sm font-semibold text-white" x-text="row.next ? row.next.time : '--:--'"></span>
                            <span class="text-[10px] uppercase text-zinc-500" x-text="row.day"></span>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-serif text-sm font-bold uppercase text-white" x-text="row.event.name"></span>
                            <span class="block text-[11px] text-bronze-300" x-text="row.event.type === 'weekly' ? 'Evento semanal' : 'Evento diário'"></span>
                        </span>

                        <span :data-soon="row.soon" class="shrink-0 rounded-sm bg-zinc-900 px-2.5 py-1.5 font-mono text-xs font-semibold tabular-nums text-zinc-300 transition-colors data-[soon=true]:bg-gradient-to-r data-[soon=true]:from-brand-600 data-[soon=true]:to-brand-400 data-[soon=true]:text-white data-[soon=true]:shadow-[0_0_16px_rgba(47,152,255,.35)]" x-text="row.countdown"></span>

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0 text-zinc-500 transition-transform" :class="open[row.key] && 'rotate-180'" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                    </button>

                    <div x-show="open[row.key]" class="flex flex-col gap-2 px-5 pb-4 sm:pl-[5.75rem]">
                        <template x-if="row.event.type === 'weekly'">
                            <div class="flex flex-wrap gap-1">
                                <?php foreach ($weekdays as $number => $label): ?>
                                    <span :data-on="row.event.days.includes(<?= $number ?>)" class="<?= e($chip) ?> bg-zinc-900 text-zinc-600 data-[on=true]:bg-bronze-500 data-[on=true]:text-bronze-50"><?= e($label) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </template>

                        <div class="flex flex-wrap gap-1">
                            <template x-for="time in row.event.times" :key="time">
                                <span :data-state="chip(row, time)" class="<?= e($chip) ?> bg-zinc-800 text-zinc-200 data-[state=past]:bg-zinc-900 data-[state=past]:text-zinc-600 data-[state=past]:line-through data-[state=next]:bg-gradient-to-r data-[state=next]:from-brand-600 data-[state=next]:to-brand-400 data-[state=next]:text-white" x-text="time"></span>
                            </template>
                        </div>
                    </div>
                </li>
            </template>
        </ul>
    <?php else: ?>
        <div class="px-5 py-9 text-center text-xs text-zinc-500">Nenhum evento automático configurado.</div>
    <?php endif; ?>
</section>
