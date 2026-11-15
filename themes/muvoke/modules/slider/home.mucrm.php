<?php
/*
 * Carrossel principal da home (coluna esquerda do HomeNews.vue).
 * Sem sliders cadastrados, mostra o banner do tema.
 */
require_once base_path('themes/muvoke/_helpers.php');

$slides = muvoke_rows(plug('slider::slider@sliders'));
$total  = count($slides);
$banner = theme_src('images/banner.jpg');
?>
<div x-data="MUCRMSlider(<?= e(max(1, $total)) ?>)" class="group relative min-h-[300px] overflow-hidden rounded-2xl border border-zinc-800 bg-panel lg:min-h-[440px]">
    <?php if ($total): ?>
        <?php foreach ($slides as $index => $slide): ?>
            <div x-show="active === <?= e($index) ?>" <?= $index ? 'x-cloak' : '' ?> x-transition.opacity.duration.700ms class="absolute inset-0">
                <img src="<?= e(src('platform/sliders/' . $slide->image)) ?>" alt="" class="absolute inset-0 h-full w-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-transparent"></div>

                <?php if ($slide->description || $slide->url): ?>
                    <div class="absolute inset-x-0 bottom-0 flex flex-wrap items-end justify-between gap-4 p-6 sm:p-8">
                        <?php if ($slide->description): ?>
                            <p class="max-w-lg font-display text-xl font-extrabold leading-snug text-white sm:text-2xl"><?= e($slide->description) ?></p>
                        <?php endif; ?>
                        <?php if ($slide->url): ?>
                            <a href="<?= e($slide->url) ?>" class="btn-primary btn-sm shrink-0">Saiba mais</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <img src="<?= e($banner) ?>" alt="" class="absolute inset-0 h-full w-full object-cover opacity-60" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-transparent"></div>
    <?php endif; ?>

    <?php if ($total > 1): ?>
        <button type="button" aria-label="Anterior" @click="prev()"
            class="absolute left-4 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white opacity-0 transition-opacity hover:border-blue-400/60 group-hover:opacity-100">
            <i data-lucide="chevron-left" class="h-5 w-5"></i>
        </button>
        <button type="button" aria-label="Próximo" @click="next()"
            class="absolute right-4 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white opacity-0 transition-opacity hover:border-blue-400/60 group-hover:opacity-100">
            <i data-lucide="chevron-right" class="h-5 w-5"></i>
        </button>
        <div class="absolute right-6 top-5 z-10 flex gap-1.5">
            <?php foreach ($slides as $index => $slide): ?>
                <button type="button" aria-label="Slide <?= e($index + 1) ?>" @click="jump(<?= e($index) ?>)"
                    :class="active === <?= e($index) ?> ? 'w-7 bg-blue-400' : 'w-1.5 bg-white/50 hover:bg-white'"
                    class="h-1.5 rounded-full transition-all"></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
