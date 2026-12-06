<div class="ds-card">
    <div class="ds-card__head">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="ds-card__body">
        <?= $content ?? '' ?>
    </div>
</div>
