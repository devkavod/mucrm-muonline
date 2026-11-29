<div class="wr-card">
    <div class="wr-card__head">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="wr-card__body">
        <?= $content ?? '' ?>
    </div>
</div>
