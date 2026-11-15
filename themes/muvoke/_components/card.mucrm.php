<?php /* Params: title, content (HTML). Equivale ao ShellCard.vue. */ ?>
<section class="card overflow-hidden">
    <div class="card-head">
        <?= view('_components.web.title', ['title' => $title ?? '']) ?>
    </div>
    <?= $content ?? '' ?>
</section>
