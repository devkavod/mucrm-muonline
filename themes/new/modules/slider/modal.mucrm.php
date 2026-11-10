<?php if (($modals = plug('slider::slider@modals')) && $modals->is_not_empty()): ?>
    <?php
    $total  = count($modals);
    $width  = max(1, (int) config('system.images.modal.width', 800));
    $height = max(1, (int) config('system.images.modal.height', 800));
    $arrow  = 'absolute top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center bg-surface/70 text-zinc-200 transition-colors hover:bg-surface hover:text-brand-400';
    ?>
    <div
        x-data="MUCRMModal(<?= e($total) ?>)"
        x-show="open"
        x-effect="document.body.classList.toggle('overflow-hidden', open)"
        x-transition.opacity.duration.300ms
        @keydown.escape.window="closeModal()"
        class="fixed inset-0 z-[999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        x-cloak>
        <div @click.away="closeModal()" class="relative aspect-[<?= e($width) ?>/<?= e($height) ?>] w-[min(100%,<?= e($width) ?>px,calc((100vh-2rem)*<?= e(round($width / $height, 4)) ?>))] overflow-hidden rounded-lg border border-zinc-800 bg-zinc-950 shadow-nav">
            <?php foreach ($modals as $index => $modal): ?>
                <div x-show="active === <?= e($index) ?>" x-transition.opacity.duration.500ms class="absolute inset-0" <?= $index > 0 ? 'x-cloak' : '' ?>>
                    <img src="<?= e(src('platform/sliders/' . $modal->image)) ?>" alt="<?= e($modal->description) ?>" class="block h-full w-full object-cover" />

                    <?php if ($modal->description || $modal->url): ?>
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent"></div>
                        <div class="absolute inset-x-14 bottom-8 z-10 flex flex-col items-start gap-3">
                            <?php if ($modal->description): ?>
                                <p class="line-clamp-3 font-serif text-base font-bold leading-tight text-bronze-50 drop-shadow-text sm:text-2xl"><?= e($modal->description) ?></p>
                            <?php endif; ?>
                            <?php if ($modal->url): ?>
                                <a href="<?= e($modal->url) ?>" class="inline-flex h-11 items-center gap-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 px-6 text-sm font-semibold text-white transition-colors hover:from-brand-500 hover:to-brand-300">
                                    <span>Saiba mais</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <button type="button" @click="closeModal()" class="absolute right-0 top-0 z-20 flex h-11 w-11 items-center justify-center bg-surface/70 text-zinc-200 transition-colors hover:bg-surface hover:text-brand-400" aria-label="Fechar"><i data-lucide="x" class="h-5 w-5"></i></button>

            <?php if ($total > 1): ?>
                <button type="button" @click="prev()" class="<?= e($arrow) ?> left-0" aria-label="Anterior"><i data-lucide="arrow-left" class="h-5 w-5"></i></button>
                <button type="button" @click="next()" class="<?= e($arrow) ?> right-0" aria-label="Próximo"><i data-lucide="arrow-right" class="h-5 w-5"></i></button>
                <div class="absolute bottom-3 left-1/2 z-10 flex -translate-x-1/2 gap-1.5">
                    <?php foreach ($modals as $index => $modal): ?>
                        <button type="button" @click="jump(<?= e($index) ?>)" :class="active === <?= e($index) ?> ? 'w-6 bg-white' : 'w-2 bg-white/30'" class="h-1.5 rounded-full transition-all duration-300" aria-label="Aviso <?= e($index + 1) ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
