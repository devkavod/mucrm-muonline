<?php
/*
 * Rankings da home: 1 ranking inteiro por vez, na mesma tabela da página de rankings (_components/web/ranking-table).
 * A quantidade de linhas vem do limite do painel admin (rankings.home_stats.limit).
 * A seta (ou o autoplay) passa para o próximo ranking, em loop.
 */
$groups = array_values(array_filter((array) plug('hall_fame::home@rankings'), static fn($group): bool => is_array($group) && isset($group['title'], $group['rankings'])));

$arrow   = 'flex h-9 w-9 items-center justify-center bg-surface/70 text-zinc-200 transition-colors hover:bg-surface hover:text-brand-400';
$options = [
    'loop'     => count($groups) > 1,
    'speed'    => 500,
    'autoplay' => ['delay' => 7000, 'disableOnInteraction' => false, 'pauseOnMouseEnter' => true],
];
?>
<section class="flex min-w-0 flex-col rounded-sm border border-zinc-800/60 bg-zinc-950" data-slider="<?= e(json_encode($options)) ?>">
    <?= view('_components.web.panel-head', ['title' => 'Rankings', 'link' => to('rankings'), 'link_label' => 'Todos os rankings']) ?>

    <?php if ($groups): ?>
        <div class="p-2">
            <div class="swiper relative w-full overflow-hidden">
                <div class="swiper-wrapper relative z-10 flex w-full transition-transform ease-[cubic-bezier(.22,.61,.36,1)]">
                    <?php foreach ($groups as $group): ?>
                        <article class="swiper-slide relative h-auto w-full shrink-0">
                            <div class="relative h-full overflow-hidden rounded-sm border border-zinc-800/60 bg-card px-3 pb-3">
                                <span class="pointer-events-none absolute inset-x-0 top-0 h-40 bg-bronze-glow opacity-60"></span>

                                <h3 class="relative flex items-center justify-center gap-3 py-3.5 text-center font-serif text-base font-bold uppercase tracking-wide text-bronze-100">
                                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-bronze-400"></span>
                                    <span class="truncate"><?= e($group['title']) ?></span>
                                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-bronze-400"></span>
                                </h3>

                                <?php if ($group['rankings']): ?>
                                    <?= view('_components.web.ranking-table', ['rows' => $group['rankings']]) ?>
                                <?php else: ?>
                                    <div class="relative px-5 py-9 text-center text-xs text-zinc-500">Nenhum resultado neste ranking.</div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-between gap-3 border-t border-zinc-800/60 px-2 py-2">
            <button type="button" data-slider-prev class="<?= e($arrow) ?>" aria-label="Ranking anterior"><i data-lucide="arrow-left" class="h-5 w-5"></i></button>
            <div data-slider-dots class="flex items-center gap-2.5"></div>
            <button type="button" data-slider-next class="<?= e($arrow) ?>" aria-label="Próximo ranking"><i data-lucide="arrow-right" class="h-5 w-5"></i></button>
        </div>
    <?php else: ?>
        <div class="px-5 py-9 text-center text-xs text-zinc-500">Nenhum ranking disponível.</div>
    <?php endif; ?>
</section>
