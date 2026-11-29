
<div class="grid min-w-0 grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

    <?php foreach (config('rankings.geral_stats.rankings') as $button): ?>

        <?php
        $url = to('rankings.show', ['slug' => $button['slug']]);
        $isActive = isset($ranking) && ($ranking['slug'] ?? '') === $button['slug'];
        ?>

        <a href="<?= e($url) ?>"
            <?= $isActive ? 'aria-current="page"' : '' ?>
            class="group flex min-h-11 min-w-0 items-center justify-center border px-3 py-2.5 text-center text-xs font-semibold leading-5 transition-colors duration-200
            <?= $isActive
                ? 'border-[var(--ml-accent)] bg-[var(--ml-wood)] text-[var(--ml-gold)]'
                : 'border-[var(--ml-line)] bg-[var(--ml-surface)] text-[#d7d2c8] hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-gold)]' ?>">

            <span class="min-w-0 break-words">
                <?= e($button['title']) ?>
            </span>

        </a>

    <?php endforeach; ?>

</div>
