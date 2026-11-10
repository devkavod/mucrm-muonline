<?php

use MUCRM\http\web\handlers\events_handler;

$upcoming = events_handler::upcoming(15);
$now      = time();
$today    = date('Y-m-d', $now);
$tomorrow = date('Y-m-d', strtotime('+1 day', $now));
$weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

$arrow   = 'flex h-9 w-9 items-center justify-center bg-surface/70 text-zinc-200 transition-colors hover:bg-surface hover:text-brand-400';
$options = [
    'slidesPerView' => 1.3,
    'autoplay'      => ['delay' => 4000, 'disableOnInteraction' => false, 'pauseOnMouseEnter' => true],
    'breakpoints'   => [
        '480'  => ['slidesPerView' => 2],
        '768'  => ['slidesPerView' => 3],
        '1280' => ['slidesPerView' => 4],
    ],
];
?>
<section class="rounded-sm border border-zinc-800/60 bg-zinc-950" data-slider="<?= e(json_encode($options)) ?>">
    <?= view('_components.web.panel-head', ['title' => 'Próximos Eventos', 'link' => to('events'), 'link_label' => 'Calendário de eventos']) ?>

    <?php if ($upcoming): ?>
        <div class="p-2">
            <div class="swiper relative w-full overflow-hidden">
                <div class="swiper-wrapper relative z-10 flex w-full transition-transform ease-[cubic-bezier(.22,.61,.36,1)]">
                    <?php foreach ($upcoming as $index => $event): ?>
                        <?php
                        $date  = date('Y-m-d', $event['starts_at']);
                        $day   = $date === $today ? '' : ($date === $tomorrow ? 'Amanhã' : $weekdays[(int) $event['day']]);
                        $diff  = $event['starts_at'] - $now;
                        $clock = sprintf('%02d:%02d:%02d', intdiv($diff % 86400, 3600), intdiv($diff % 3600, 60), $diff % 60);
                        $label = $diff > 0 ? ($diff >= 86400 ? intdiv($diff, 86400) . 'd ' . $clock : $clock) : 'Em andamento';
                        ?>
                        <article class="swiper-slide h-auto w-full shrink-0" x-data="eventCountdown(<?= (int) $event['starts_at'] ?>, <?= (int) $event['duration'] ?>, <?= (int) $now ?>)">
                            <div class="relative flex h-[150px] flex-col justify-end overflow-hidden rounded-sm border p-4 transition-colors"
                                :class="state === 'live' ? 'border-brand-600/50 bg-gradient-to-br from-brand-700/70 via-zinc-950 to-zinc-950' : 'border-zinc-800/60 bg-card'">
                                <img src="<?= e(src('images/top_class/' . ($index % 5) . '.png')) ?>" alt="" class="pointer-events-none absolute -right-10 -top-6 h-[190px] w-auto max-w-none opacity-15 grayscale" loading="lazy" />

                                <span class="absolute left-4 top-4 rounded-sm px-2 py-1 font-mono text-xs font-semibold"
                                    :class="state === 'live' ? 'bg-zinc-200 text-zinc-950' : 'bg-surface/80 text-zinc-200'"><?= e(trim($day . ' ' . $event['time'])) ?></span>

                                <?php if ($event['image'] !== ''): ?>
                                    <img src="<?= e(src($event['image'])) ?>" alt="" class="absolute right-3 top-3 h-14 w-14 object-contain drop-shadow-logo" loading="lazy" />
                                <?php else: ?>
                                    <span class="absolute right-5 top-5 flex h-10 w-10 rotate-45 items-center justify-center border border-bronze-400/60 bg-zinc-900/90">
                                        <i data-lucide="<?= $event['type'] === 'weekly' ? 'crown' : 'swords' ?>" class="h-5 w-5 -rotate-45 text-bronze-200"></i>
                                    </span>
                                <?php endif; ?>

                                <h3 class="relative line-clamp-2 font-serif text-base font-bold uppercase leading-tight text-white"><?= e($event['name']) ?></h3>
                                <p class="relative mt-1 flex items-center gap-1.5 font-mono text-xs font-semibold"
                                    :class="{ 'text-brand-400': state === 'live', 'text-zinc-400': state === 'soon', 'text-zinc-600': state === 'ended' }">
                                    <span x-show="state === 'live'" class="h-1.5 w-1.5 animate-pulse rounded-full bg-brand-400"></span>
                                    <span x-text="label" class="uppercase"><?= e($label) ?></span>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-between gap-3 border-t border-zinc-800/60 px-2 py-2">
            <button type="button" data-slider-prev class="<?= e($arrow) ?>" aria-label="Eventos anteriores"><i data-lucide="arrow-left" class="h-5 w-5"></i></button>
            <button type="button" data-slider-next class="<?= e($arrow) ?>" aria-label="Próximos eventos"><i data-lucide="arrow-right" class="h-5 w-5"></i></button>
        </div>
    <?php else: ?>
        <div class="px-5 py-9 text-center text-xs text-zinc-500">Nenhum evento automático configurado.</div>
    <?php endif; ?>
</section>
