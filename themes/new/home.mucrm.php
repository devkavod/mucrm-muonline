<div class="flex flex-col gap-7">
    <div class="flex flex-col gap-2">
        <?= module('slider.home') ?>
        <?= view('_components.web.home.news') ?>
    </div>

    <?= view('_components.web.home.rankings') ?>

    <?= view('_components.web.home.events') ?>

    <?= view('_components.web.home.top-class', ['top_class' => $top_class ?? null]) ?>

    <?= view('_components.web.home.faq', ['faq' => $faq ?? []]) ?>
</div>
