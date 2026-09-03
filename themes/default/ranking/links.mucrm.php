<div class="grid grid-cols-4 gap-2">
    <?php foreach (config('rankings.geral_stats.rankings') as $button): ?>
    <a href="<?= e(to('rankings.show', ['slug' => $button['slug']])) ?>"
        class="p-1 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center   hover:text-white hover:border-blue-500/10 hover:bg-blue-950/30 transition-colors">
        <?= e($button['title']) ?></a>
    <?php endforeach; ?>
</div>