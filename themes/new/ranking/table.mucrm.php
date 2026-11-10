<?php $rows = array_values((array) ($ranking['rankings'] ?? [])); ?>
<div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => $ranking['title'] ?? '']) ?>
    <?= view('ranking.links', ['ranking' => $ranking]) ?>

    <?php if ($rows): ?>
        <div class="relative overflow-hidden px-3 pb-3 pt-4">
            <span class="pointer-events-none absolute inset-x-0 top-0 h-40 bg-bronze-glow opacity-60"></span>
            <?= view('_components.web.ranking-table', ['rows' => $rows, 'tag' => $ranking['tag'] ?? '']) ?>
        </div>
    <?php else: ?>
        <?= view('ranking.empty') ?>
    <?php endif; ?>
</div>
