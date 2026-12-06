<div class="um-card">
    <div class="um-card__head">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="um-card__body">
        <?= $content ?? '' ?>
    </div>
</div>
