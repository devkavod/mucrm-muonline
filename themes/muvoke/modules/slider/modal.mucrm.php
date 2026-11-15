<?php
/*
 * Modal de anúncios da home (HomeModal.vue). Usa o MUCRMModal do core: abre ao carregar
 * e só volta a aparecer depois de 10 minutos desde que foi fechado.
 */
require_once base_path('themes/muvoke/_helpers.php');

$modals = muvoke_rows(plug('slider::slider@modals'));
$width  = config('system.images.modal.width', 800);
$height = config('system.images.modal.height', 800);
?>
<?php if ($modals): ?>
    <div x-data="MUCRMModal(<?= e(count($modals)) ?>)" x-show="open" x-cloak x-transition.opacity.duration.300ms
        @keydown.escape.window="open && closeModal()" @click.self="closeModal()"
        class="fixed inset-0 z-[999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm">
        <div class="group relative flex h-full w-full items-center justify-center overflow-hidden rounded-2xl border border-zinc-800 bg-panel"
            style="max-width: <?= e($width) ?>px; max-height: <?= e($height) ?>px;">
            <button type="button" aria-label="Fechar" @click="closeModal()"
                class="absolute right-4 top-4 z-[60] flex h-9 w-9 items-center justify-center rounded-full border border-zinc-700 bg-black/70 text-zinc-200 hover:text-white">✕</button>

            <?php foreach ($modals as $index => $modal): ?>
                <div x-show="active === <?= e($index) ?>" <?= $index ? 'x-cloak' : '' ?> x-transition.opacity.duration.700ms class="absolute inset-0">
                    <img src="<?= e(src('platform/sliders/' . $modal->image)) ?>" alt="" class="h-full w-full object-cover" />

                    <?php if ($modal->description || $modal->url): ?>
                        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 bg-gradient-to-t from-zinc-950 to-transparent p-8">
                            <?php if ($modal->description): ?>
                                <p class="max-w-md text-sm text-zinc-200"><?= e($modal->description) ?></p>
                            <?php endif; ?>
                            <?php if ($modal->url): ?>
                                <a href="<?= e($modal->url) ?>" class="btn-primary btn-sm shrink-0">Saiba mais ↗</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if (count($modals) > 1): ?>
                <button type="button" aria-label="Anterior" @click="prev()"
                    class="absolute left-4 top-1/2 z-50 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white opacity-0 transition-opacity hover:border-blue-400/60 group-hover:opacity-100">
                    <i data-lucide="chevron-left" class="h-5 w-5"></i>
                </button>
                <button type="button" aria-label="Próximo" @click="next()"
                    class="absolute right-4 top-1/2 z-50 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white opacity-0 transition-opacity hover:border-blue-400/60 group-hover:opacity-100">
                    <i data-lucide="chevron-right" class="h-5 w-5"></i>
                </button>
                <div class="absolute bottom-4 left-1/2 z-50 flex -translate-x-1/2 gap-2">
                    <?php foreach ($modals as $index => $modal): ?>
                        <button type="button" @click="jump(<?= e($index) ?>)"
                            :class="active === <?= e($index) ?> ? 'w-6 bg-white' : 'w-2 bg-white/30'"
                            class="h-1.5 rounded-full transition-all duration-300"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
