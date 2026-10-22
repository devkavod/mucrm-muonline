
<?php
$items = $rankings['rankings'] ?? [];
$columns = max(1, min(6, (int) config('rankings.home_stats.limit', 4)));
?>

<style>
    @media (min-width: 1024px) {
        .web-ranking-grid {
            grid-template-columns: repeat(var(--ranking-columns), minmax(0, 1fr));
        }
    }
</style>

<div class="web-ranking-grid grid grid-cols-2 gap-2 font-sans select-none sm:grid-cols-3"
    style="--ranking-columns: <?= $columns ?>;">

    <?php if (count($items) > 0): ?>

        <?php foreach ($items as $rank): ?>

            <div class="group flex min-w-0 flex-col items-center rounded-lg border border-white/10 bg-[#1A1B1F] p-3 text-center transition-colors hover:border-[#A68055] hover:bg-[#202125]">

                <span class="mb-3 block w-full truncate text-center text-xs font-bold uppercase tracking-wide text-[#C9A77D]"
                    title="<?= e($rank['title']) ?>">
                    <?= e($rank['title']) ?>
                </span>

                <div class="relative mb-3 flex size-20 shrink-0 items-center justify-center rounded-full border-2 border-[#72573C] bg-[#101114] p-1 transition-colors group-hover:border-[#C49B6C]">

                    <div class="flex size-full items-center justify-center overflow-hidden rounded-full bg-[#202125]">

                        <?php if ($rank['type'] == 'char'): ?>

                            <img src="<?= e($rank['avatar']) ?>"
                                alt="<?= e($rank['name']) ?>"
                                class="size-full rounded-full object-cover" />

                        <?php else: ?>

                            <div class="flex size-full items-center justify-center">
                                <?= mark($rank['gmark'], 48) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="flex w-full min-w-0 flex-1 flex-col items-center">

                    <?php if ($rank['type'] == 'char'): ?>

                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>"
                            title="<?= e($rank['name']) ?>"
                            class="block w-full truncate text-sm font-bold text-[#F1EEEA] transition-colors hover:text-[#E6BC87]">
                            <?= e($rank['name']) ?>
                        </a>

                        <?php if (!is_null($rank['guild'])): ?>

                            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                                title="<?= e($rank['guild']) ?>"
                                class="mt-2 flex max-w-full items-center justify-center gap-1.5 text-xs text-[#A9A2A0] transition-colors hover:text-[#D8B288]">

                                <span class="flex size-4 shrink-0 items-center justify-center">
                                    <?= mark($rank['gmark'], 14) ?>
                                </span>

                                <span class="truncate">
                                    <?= e($rank['guild']) ?>
                                </span>

                            </a>

                        <?php else: ?>

                            <span class="mt-2 text-xs text-[#77767B]">
                                Sem guild
                            </span>

                        <?php endif; ?>

                    <?php else: ?>

                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                            title="<?= e($rank['guild']) ?>"
                            class="block w-full truncate text-sm font-bold text-[#F1EEEA] transition-colors hover:text-[#E6BC87]">
                            <?= e($rank['guild']) ?>
                        </a>

                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>"
                            class="mt-2 flex max-w-full items-center justify-center gap-1.5 text-xs text-[#A9A2A0] transition-colors hover:text-[#D8B288]">

                            <img src="<?= e($rank['avatar']) ?>"
                                alt="<?= e($rank['master']) ?>"
                                class="size-4 shrink-0 rounded-full object-cover" />

                            <span class="truncate">
                                <?= e($rank['master']) ?>
                            </span>

                        </a>

                    <?php endif; ?>

                </div>

                <div class="mt-4 flex w-full min-w-0 items-center justify-center gap-1.5 rounded-md border border-white/5 bg-[#111215] px-2 py-2.5">

                    <span class="truncate text-sm font-bold tabular-nums text-[#F2E8DB]">
                        <?= e($rank['score']) ?>
                    </span>

                    <span class="truncate text-xs font-semibold uppercase text-[#B99B78]">
                        <?= e($rank['tag']) ?>
                    </span>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="col-span-full rounded-lg border border-white/10 bg-[#1A1B1F] px-5 py-10 text-center">
            <p class="text-sm text-[#969398]">
                Nenhum ranking foi encontrado no momento.
            </p>
        </div>

    <?php endif; ?>

</div>
