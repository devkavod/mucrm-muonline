<div class="sr-card">
    <div class="sr-card__head">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="sr-card__body">
        <?= $content ?? '' ?>
    </div>
</div>
