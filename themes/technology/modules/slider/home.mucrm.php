<?php if (($sliders = plug('slider::slider@sliders')) && $sliders->is_not_empty()): ?>

    <!-- Slider no formato do coin-slider do modelo: 745x136 com bolinhas embaixo -->
    <div x-data="MUCRMSlider(<?= e(count($sliders)) ?>)" class="tc-slider">

        <div class="tc-slider__stage">

            <?php foreach ($sliders as $index => $slider): ?>
                <?php $hasDescription = trim((string) ($slider->description ?? '')) !== ''; ?>

                <a href="<?= e($slider->url ?: '#') ?>" class="tc-slider__slide" x-show="active === <?= e($index) ?>" <?= $index > 0 ? 'x-cloak' : '' ?>>
                    <img src="<?= e(src('platform/sliders/' . $slider->image)) ?>" alt="<?= e($hasDescription ? $slider->description : 'Banner do servidor') ?>" />
                    <?php if ($hasDescription): ?>
                        <span class="cs-title"><?= e($slider->description) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <?php if (count($sliders) > 1): ?>
                <button type="button" class="cs-prev" @click="prev()" aria-label="Slide anterior">Anterior</button>
                <button type="button" class="cs-next" @click="next()" aria-label="Próximo slide">Próximo</button>
            <?php endif; ?>

        </div>

        <?php if (count($sliders) > 1): ?>
            <div class="cs-buttons">
                <?php foreach ($sliders as $index => $slider): ?>
                    <button type="button" @click="jump(<?= e($index) ?>)" :class="active === <?= e($index) ?> && 'cs-active'" aria-label="Ir para o slide <?= e($index + 1) ?>"></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

<?php endif; ?>
