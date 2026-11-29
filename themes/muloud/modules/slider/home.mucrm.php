<?php if (($sliders = plug('slider::slider@sliders')) && $sliders->is_not_empty()): ?>

    <div x-data="MUCRMSlider(<?= e(count($sliders)) ?>)" class="ml-panel ml-slider">
        <span class="ml-panel__frame-bl"></span>
        <span class="ml-panel__frame-br"></span>

        <div class="ml-slider__stage">
            <?php foreach ($sliders as $index => $slider): ?>
                <?php $description = trim((string) ($slider->description ?? '')); ?>

                <div x-show="active === <?= e($index) ?>"
                    x-transition.opacity.duration.500ms
                    <?= $index === 0 ? '' : 'x-cloak' ?>
                    class="ml-slider__slide">

                    <img src="<?= e(src('platform/sliders/' . $slider->image)) ?>"
                        alt="<?= e($description !== '' ? $description : 'Banner do servidor') ?>" />

                    <?php if ($description !== '' || $slider->url): ?>
                        <div class="ml-slider__caption">
                            <?php if ($description !== ''): ?>
                                <p><?= e($description) ?></p>
                            <?php endif; ?>
                            <?php if ($slider->url): ?>
                                <a href="<?= e($slider->url) ?>" class="ml-btn ml-btn--xs">Saiba mais</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if (count($sliders) > 1): ?>
                <button type="button" @click="prev()" class="ml-slider__arrow is-prev" aria-label="Slide anterior">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5 8 12l7 7" /></svg>
                </button>
                <button type="button" @click="next()" class="ml-slider__arrow is-next" aria-label="Próximo slide">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7" /></svg>
                </button>

                <div class="ml-slider__dots">
                    <?php foreach ($sliders as $index => $slider): ?>
                        <button type="button"
                            @click="jump(<?= e($index) ?>)"
                            aria-label="Ir para o slide <?= e($index + 1) ?>"
                            :class="active === <?= e($index) ?> && 'is-active'"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php endif; ?>
