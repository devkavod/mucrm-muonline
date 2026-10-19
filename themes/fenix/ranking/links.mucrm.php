<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2">
    <?php foreach (config('rankings.geral_stats.rankings') as $button):
        $url = to('rankings.show', ['slug' => $button['slug']]);
        $isActive = isset($ranking) && ($ranking['slug'] ?? '') === $button['slug'];
    ?>
    <a href="<?= e($url) ?>"
        class="p-2 flex items-center justify-center gap-2 rounded border text-xs text-center font-medium transition-colors <?= $isActive
            ? 'border-blue-500/30 bg-blue-950/40 text-blue-400'
            : 'border-zinc-700 text-zinc-400 hover:text-white hover:border-blue-500/10 hover:bg-blue-950/30' ?>">
        <?= e($button['title']) ?>
    </a>
    <?php endforeach; ?>
</div>
