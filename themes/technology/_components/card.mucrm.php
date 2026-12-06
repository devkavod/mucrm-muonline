<div class="tc-card">
    <div class="tc-card__head">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="tc-card__body">
        <?= $content ?? '' ?>
    </div>
</div>
