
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
                ? 'border-[#0D74BC] bg-[#092F4A] text-[#BAD8ED]'
                : 'border-[#3C3C39] bg-[#201F1F] text-[#C5C6BE] hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-[#BAD8ED]' ?>">

            <span class="min-w-0 break-words">
                <?= e($button['title']) ?>
            </span>

        </a>

    <?php endforeach; ?>

</div>
