<div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
    <?= view('_components.web.title', ['title' => $title]) ?>
    <?php if (!empty($link)): ?>
        <a href="<?= e($link) ?>" class="shrink-0 text-xs font-medium text-bronze-300 underline underline-offset-4 transition-colors hover:text-white"><?= e($link_label ?? 'ver todos') ?></a>
    <?php elseif (!empty($hint)): ?>
        <span class="shrink-0 cursor-help text-bronze-400 transition-colors hover:text-white" title="<?= e($hint) ?>"><i data-lucide="info" class="h-5 w-5" aria-hidden="true"></i><span class="sr-only"><?= e($hint) ?></span></span>
    <?php elseif (!empty($deco)): ?>
        <i data-lucide="<?= e($deco) ?>" class="h-5 w-5 shrink-0 text-bronze-400" aria-hidden="true"></i>
    <?php endif; ?>
</div>
