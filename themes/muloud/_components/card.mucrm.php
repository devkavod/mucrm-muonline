<section class="ml-panel overflow-hidden">
    <span class="ml-panel__frame-bl"></span>
    <span class="ml-panel__frame-br"></span>
    <?= view('_components.web.title', ['title' => $title]) ?>
    <div class="ml-panel__body font-body">
        <?= $content ?? '' ?>
    </div>
</section>
