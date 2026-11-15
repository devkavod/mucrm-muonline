<?php
/* Abre uma seção (Section.vue / ShellCard.vue). Feche com _components.web.section-end. Params: title, plain (bool), action (HTML). */
$title  = $title ?? '';
$plain  = !empty($plain);
$action = $action ?? '';
?>
<section class="overflow-hidden border border-zinc-800 bg-panel <?= $plain ? '' : 'rounded-2xl' ?>">
    <?php if ($title !== '' || $action !== ''): ?>
        <div class="card-head">
            <h2 class="card-title"><?= e($title) ?></h2>
            <?= $action ?>
        </div>
    <?php endif; ?>
