
<div class="grid grid-cols-2 gap-2 font-sans sm:grid-cols-3 lg:grid-cols-4">

    <?php foreach (config('rankings.geral_stats.rankings') as $button): ?>

        <?php
        $url = to('rankings.show', ['slug' => $button['slug']]);
        $isActive = isset($ranking) && ($ranking['slug'] ?? '') === $button['slug'];
        ?>

        <a href="<?= e($url) ?>"
            <?= $isActive ? 'aria-current="page"' : '' ?>
            class="group flex min-h-11 min-w-0 items-center justify-center rounded-md border px-3 py-2.5 text-center text-xs font-semibold leading-5 transition-colors duration-200
            <?= $isActive
                ? 'border-[#B68F5F] bg-[#33291F] text-[#E8C294]'
                : 'border-white/10 bg-[#1C1D21] text-[#AAA6A9] hover:border-[#8B6B46] hover:bg-[#29241F] hover:text-[#E8C294]' ?>">

            <span class="break-words">
                <?= e($button['title']) ?>
            </span>

        </a>

    <?php endforeach; ?>

</div>
