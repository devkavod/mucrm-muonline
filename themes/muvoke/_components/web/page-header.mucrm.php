<?php
/*
 * Cabeçalho grande das páginas públicas (PageHeader.vue).
 * Params: eyebrow, title, gold, subtitle, banner (bool, padrão true), aside (HTML à direita), footer (HTML).
 */
$eyebrow  = $eyebrow ?? '';
$title    = $title ?? '';
$gold     = $gold ?? '';
$subtitle = $subtitle ?? '';
$banner   = $banner ?? true;
$aside    = $aside ?? '';
$footer   = $footer ?? '';
$image    = theme_src('images/banner.jpg');
?>
<section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
    <?php if ($banner && $image): ?>
        <div class="absolute inset-0 bg-cover bg-center opacity-35" style="background-image: url('<?= e($image) ?>')"></div>
    <?php endif; ?>
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,10,9,0.97)_0%,rgba(11,10,9,0.82)_55%,rgba(11,10,9,0.45)_100%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_90%_10%,rgba(255,138,28,0.16),transparent_45%)]"></div>

    <div class="relative flex flex-col gap-6 px-6 py-9 sm:px-10 sm:py-11 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <?php if ($eyebrow !== ''): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
            <h1 class="display mt-3 break-words text-3xl sm:text-5xl"><?= e($title) ?><?php if ($gold !== ''): ?>&nbsp;<span class="text-gold"><?= e($gold) ?></span><?php endif; ?></h1>
            <?php if ($subtitle !== ''): ?><p class="mt-3 max-w-2xl text-sm leading-relaxed text-zinc-300"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <?php if ($aside !== ''): ?>
            <div class="shrink-0"><?= $aside ?></div>
        <?php endif; ?>
    </div>
    <?= $footer ?>
</section>
