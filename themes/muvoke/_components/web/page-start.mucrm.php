<?php
/*
 * Abre a página padrão (Page.vue): cartão com cabeçalho (trilha, título, descrição, ações) e corpo.
 * Feche com _components.web.page-end.
 * Params: title, description, crumbs [[label, href]], back (href → vira "Voltar" na trilha), actions (HTML).
 */
$title       = $title ?? '';
$description = $description ?? '';
$crumbs      = $crumbs ?? [];
$back        = $back ?? '';
$actions     = $actions ?? '';
?>
<section class="card overflow-hidden">
    <div class="relative overflow-hidden border-b border-zinc-800 px-5 py-5 sm:px-6">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-950/60 to-transparent"></div>
        <div class="relative flex flex-wrap items-end justify-between gap-3">
            <div class="min-w-0">
                <?php if ($crumbs || $back): ?>
                    <nav class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs text-zinc-500" aria-label="Trilha">
                        <?php if ($crumbs): ?>
                            <?php foreach ($crumbs as $crumb): ?>
                                <a href="<?= e($crumb['href']) ?>" class="transition-colors hover:text-blue-300"><?= e($crumb['label']) ?></a>
                                <span class="text-zinc-700">/</span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <a href="<?= e($back) ?>" class="transition-colors hover:text-blue-300">Voltar</a>
                            <span class="text-zinc-700">/</span>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
                <h1 class="font-display text-xl font-extrabold uppercase text-white"><?= e($title) ?></h1>
                <?php if ($description !== ''): ?>
                    <p class="mt-1 text-sm text-zinc-400"><?= e($description) ?></p>
                <?php endif; ?>
            </div>
            <?= $actions ?>
        </div>
    </div>
    <div class="space-y-5 p-5 text-sm text-zinc-300 sm:p-6">
