<?php
/* Título de seção centralizado com diamante (SectionTitle.vue). Params: title, gold, subtitle, extra (HTML). */
$title    = $title ?? '';
$gold     = $gold ?? '';
$subtitle = $subtitle ?? '';
$extra    = $extra ?? '';
?>
<div class="mb-9 text-center">
    <div class="mx-auto mb-4 flex max-w-sm items-center justify-center gap-4" aria-hidden="true">
        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-blue-500/50"></span>
        <i data-lucide="diamond" class="h-[22px] w-[22px] text-blue-400" stroke-width="1.5"></i>
        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-blue-500/50"></span>
    </div>

    <h2 class="display text-3xl sm:text-4xl"><?= e($title) ?><?php if ($gold !== ''): ?>&nbsp;<span class="text-gold"><?= e($gold) ?></span><?php endif; ?></h2>
    <?php if ($subtitle !== ''): ?>
        <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-zinc-300"><?= e($subtitle) ?></p>
    <?php endif; ?>
    <?= $extra ?>
</div>
