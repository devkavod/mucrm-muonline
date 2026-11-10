<div class="min-w-0 rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => $title]) ?>
    <div class="p-6">
        <?= $content ?? '' ?>
    </div>
</div>
