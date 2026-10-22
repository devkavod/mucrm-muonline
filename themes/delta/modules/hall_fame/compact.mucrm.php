
<?php
$rankingGroups = $rankings ?? [];
$firstRankingKey = (string) (array_key_first($rankingGroups) ?? 0);
?>

<div x-data="{ activeRanking: <?= e(json_encode($firstRankingKey)) ?> }"
    class="min-w-0 font-sans select-none">

    <?php if (count($rankingGroups) > 0): ?>

        <div class="mb-4 flex flex-wrap gap-2 border-b border-white/10 pb-4">

            <?php foreach ($rankingGroups as $key => $ranking): ?>

                <button type="button"
                    @click="activeRanking = <?= e(json_encode((string) $key)) ?>"
                    :aria-pressed="activeRanking === <?= e(json_encode((string) $key)) ?>"
                    :class="activeRanking === <?= e(json_encode((string) $key)) ?>
                        ? 'border-[#BD9668] bg-[#33291F] text-[#F0CCA0]'
                        : 'border-white/10 bg-[#1C1D21] text-[#969398] hover:border-white/20 hover:text-white'"
                    class="rounded-md border px-3 py-2 text-xs font-semibold uppercase tracking-wide transition-colors">

                    <?= e($ranking['title']) ?>

                </button>

            <?php endforeach; ?>

        </div>

        <?php foreach ($rankingGroups as $key => $group): ?>

            <div x-show="activeRanking === <?= e(json_encode((string) $key)) ?>"
                x-cloak
                x-transition.opacity.duration.200ms
                class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">

                <?php if (count($group['rankings'] ?? []) > 0): ?>

                    <?php $position = 0; ?>

                    <?php foreach ($group['rankings'] as $rank): ?>

                        <?php
                        $position++;

                        $positionColor = match ($position) {
                            1 => 'text-[#EAC18A]',
                            2 => 'text-[#C5C8CF]',
                            3 => 'text-[#CD9771]',
                            default => 'text-[#77777C]',
                        };

                        $cardBorder = match ($position) {
                            1 => 'border-[#8C6944] hover:border-[#D2A46E]',
                            2 => 'border-[#55565D] hover:border-[#888A93]',
                            3 => 'border-[#6D5041] hover:border-[#AB7D63]',
                            default => 'border-white/10 hover:border-[#806348]',
                        };
                        ?>

                        <div class="group relative flex min-w-0 flex-col items-center overflow-hidden rounded-lg border bg-[#1A1B1F] p-3 text-center transition-colors hover:bg-[#212226] <?= $cardBorder ?>">

                            <span class="absolute left-3 top-3 text-xs font-bold tabular-nums <?= $positionColor ?>">
                                #<?= str_pad((string) $position, 2, '0', STR_PAD_LEFT) ?>
                            </span>

                            <div class="relative mb-3 mt-2">

                                <div class="flex size-16 items-center justify-center overflow-hidden rounded-full border-2 border-[#63503C] bg-[#101114] p-1 transition-colors group-hover:border-[#C49B6C] sm:size-20">

                                    <?php if ($rank['type'] === 'char'): ?>

                                        <img src="<?= e($rank['avatar']) ?>"
                                            alt="<?= e($rank['name']) ?>"
                                            class="size-full rounded-full object-cover" />

                                    <?php else: ?>

                                        <div class="flex size-full items-center justify-center rounded-full bg-[#1B1B1F]">
                                            <?= mark($rank['gmark'], 40) ?>
                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <div class="flex w-full min-w-0 flex-1 flex-col items-center">

                                <?php if ($rank['type'] === 'char'): ?>

                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>"
                                        title="<?= e($rank['name']) ?>"
                                        class="block w-full truncate text-sm font-bold text-[#F0ECE7] transition-colors hover:text-[#E6BC87]">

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
                                        class="block w-full truncate text-sm font-bold text-[#F0ECE7] transition-colors hover:text-[#E6BC87]">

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

                            <div class="mt-4 w-full rounded-md border border-white/5 bg-[#111215] px-2 py-2.5">

                                <p class="truncate text-base font-bold tabular-nums text-[#F2E8DB]">
                                    <?= e($rank['score']) ?>
                                </p>

                                <p class="mt-1 truncate text-xs font-semibold uppercase tracking-wide text-[#B99B78]">
                                    <?= e($rank['tag']) ?>
                                </p>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-span-full rounded-lg border border-white/10 bg-[#1A1B1F] px-5 py-10 text-center">
                        <p class="text-sm text-[#969398]">
                            Nenhum registro encontrado neste ranking.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="rounded-lg border border-white/10 bg-[#1A1B1F] px-5 py-10 text-center">
            <p class="text-sm text-[#969398]">
                Nenhum ranking disponível no momento.
            </p>
        </div>

    <?php endif; ?>

</div>
