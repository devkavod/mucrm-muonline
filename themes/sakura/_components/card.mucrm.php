<div class="sk-card">
    <div class="sk-card__head">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="sk-card__body">
        <?= $content ?? '' ?>
    </div>
</div>
