<nav class="flex gap-1 overflow-x-auto border-b border-zinc-800/60 px-3 [scrollbar-width:none]" aria-label="Rankings">
    <?php foreach (array_column((array) config('rankings.geral_stats.rankings'), null, 'slug') as $item): ?>
        <?php $isActive = ($ranking['title'] ?? null) === $item['title']; ?>
        <a href="<?= e(to('rankings.show', ['slug' => $item['slug']])) ?>" class="whitespace-nowrap border-b-2 px-4 py-3.5 text-sm font-medium transition-colors <?= $isActive ? 'border-brand-400 text-brand-400' : 'border-transparent text-zinc-300 hover:text-brand-400' ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($item['title']) ?></a>
    <?php endforeach; ?>
</nav>
