<?php
$sliders = plug('slider::slider@sliders');
$total   = $sliders && $sliders->is_not_empty() ? count($sliders) : 0;
$frame   = 'relative h-60 overflow-hidden rounded-sm bg-zinc-950 sm:h-[364px]';
$shade   = 'pointer-events-none absolute inset-0 bg-gradient-to-t from-surface via-surface/70 to-transparent';
$content = 'absolute inset-x-14 bottom-8 z-10 flex flex-col items-start gap-3 sm:inset-x-16 sm:bottom-10';
$caption = 'line-clamp-3 max-w-2xl font-serif text-base font-bold leading-tight text-bronze-50 drop-shadow-text sm:text-2xl';
$arrow   = 'absolute top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center bg-surface/70 text-zinc-200 transition-colors hover:bg-surface hover:text-brand-400';
$options = [
    'effect'        => 'fade',
    'fadeEffect'    => ['crossFade' => true],
    'speed'         => 700,
    'spaceBetween'  => 0,
    'slidesPerView' => 1,
];

if ($total > 1) {
    $options += ['loop' => true, 'autoplay' => ['delay' => 5000, 'disableOnInteraction' => false, 'pauseOnMouseEnter' => true]];
}
?>
<?php if ($total): ?>
    <section class="<?= e($frame) ?>" data-slider="<?= e(json_encode($options)) ?>">
        <div class="swiper relative h-full w-full overflow-hidden">
            <div class="swiper-wrapper relative z-10 flex h-full w-full">
                <?php foreach ($sliders as $slider): ?>
                    <div class="swiper-slide pointer-events-none relative h-full w-full shrink-0 overflow-hidden transition-opacity [&.swiper-slide-active]:pointer-events-auto">
                        <img src="<?= e(src('platform/sliders/' . $slider->image)) ?>" alt="<?= e($slider->description) ?>" class="block h-full w-full object-cover" />
                        <?php if ($slider->description || $slider->url): ?>
                            <div class="<?= e($shade) ?>"></div>
                            <div class="<?= e($content) ?>">
                                <?php if ($slider->description): ?>
                                    <p class="<?= e($caption) ?>"><?= e($slider->description) ?></p>
                                <?php endif; ?>
                                <?php if ($slider->url): ?>
                                    <a href="<?= e($slider->url) ?>" class="inline-flex h-11 items-center gap-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 px-6 text-sm font-semibold text-white transition-colors hover:from-brand-500 hover:to-brand-300">
                                        <span>Saiba mais</span>
                                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($total > 1): ?>
            <button type="button" data-slider-prev class="<?= e($arrow) ?> left-0" aria-label="Anterior"><i data-lucide="arrow-left" class="h-5 w-5"></i></button>
            <button type="button" data-slider-next class="<?= e($arrow) ?> right-0" aria-label="Próximo"><i data-lucide="arrow-right" class="h-5 w-5"></i></button>
            <div class="absolute inset-x-0 bottom-0 z-20 h-1 bg-black/40"><div data-slider-progress class="h-full w-0 bg-bronze-100"></div></div>
        <?php endif; ?>
    </section>
<?php else: ?>
    <section class="<?= e($frame) ?>">
        <div class="absolute inset-0 bg-hero bg-cover bg-[position:70%_20%]"></div>
        <div class="<?= e($shade) ?>"></div>
        <div class="<?= e($content) ?>">
            <p class="<?= e($caption) ?>">Em breve novidades aqui</p>
        </div>
    </section>
<?php endif; ?>
