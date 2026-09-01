<div class="grid grid-cols-5 gap-2">
    <?php foreach (config('rankings.geral_stats.rankings') as $button): ?>
    <a href="<?= e(to('rankings.show', ['slug' => $button['slug']])) ?>"
        class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
        <?= e($button['title']) ?></a>
    <?php endforeach; ?>
</div>