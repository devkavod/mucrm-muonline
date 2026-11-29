
<?php
$rankingGroups = $rankings ?? [];
$firstRankingKey = (string) (array_key_first($rankingGroups) ?? 0);
?>

<div x-data="{ activeRanking: <?= e(json_encode($firstRankingKey)) ?> }"
    class="w-full min-w-0 select-none">

    <?php if (count($rankingGroups) > 0): ?>

        <div class="mb-4 flex flex-wrap gap-2 border-b border-[var(--ml-line)] pb-4">

            <?php foreach ($rankingGroups as $key => $ranking): ?>

                <button type="button"
                    @click="activeRanking = <?= e(json_encode((string) $key)) ?>"
                    :aria-pressed="activeRanking === <?= e(json_encode((string) $key)) ?>"
                    :class="activeRanking === <?= e(json_encode((string) $key)) ?>
                        ? 'border-[var(--ml-accent)] bg-[var(--ml-accent)] text-[var(--ml-on-accent)]'
                        : 'border-[var(--ml-line)] bg-[var(--ml-panel-2)] text-[var(--ml-mute)] hover:border-[var(--ml-accent)] hover:text-[var(--ml-text)]'"
                    class="min-h-9 cursor-pointer border px-3 py-2 text-xs font-semibold uppercase tracking-wide transition-colors">

                    <?= e($ranking['title']) ?>

                </button>

            <?php endforeach; ?>

        </div>

        <?php foreach ($rankingGroups as $key => $group): ?>

            <div x-show="activeRanking === <?= e(json_encode((string) $key)) ?>"
                x-cloak
                class="grid min-w-0 grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5">

                <?php if (count($group['rankings'] ?? []) > 0): ?>

                    <?php foreach ($group['rankings'] as $rank): ?>

                        <div class="group flex min-w-0 flex-col items-center border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 text-center transition-colors duration-200 hover:border-[var(--ml-accent)] hover:bg-[var(--ml-line)]">

                            <div class="mb-3 flex size-20 shrink-0 items-center justify-center overflow-hidden border border-[var(--ml-line)] bg-[var(--ml-line)] sm:size-24">

                                <?php if ($rank['type'] === 'char'): ?>

                                    <img src="<?= e($rank['avatar']) ?>"
                                        alt="<?= e($rank['name']) ?>"
                                        loading="lazy"
                                        class="size-full object-cover" />

                                <?php else: ?>

                                    <div class="flex size-full items-center justify-center">
                                        <?= mark($rank['gmark'], 64) ?>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="flex w-full min-w-0 flex-1 flex-col items-center">

                                <?php if ($rank['type'] === 'char'): ?>

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'char',
                                        'name' => $rank['name']
                                    ])) ?>"
                                        title="<?= e($rank['name']) ?>"
                                        class="block w-full truncate text-sm font-bold text-[var(--ml-text)] transition-colors hover:text-[var(--ml-gold)]">

                                        <?= e($rank['name']) ?>

                                    </a>

                                    <?php if (!empty($rank['guild'])): ?>

                                        <a href="<?= e(to('profile.show', [
                                            'type' => 'guild',
                                            'name' => $rank['guild']
                                        ])) ?>"
                                            title="<?= e($rank['guild']) ?>"
                                            class="mt-2 flex max-w-full min-w-0 items-center justify-center gap-1.5 text-xs text-[var(--ml-mute)] transition-colors hover:text-[var(--ml-gold)]">

                                            <span class="flex size-4 shrink-0 items-center justify-center">
                                                <?= mark($rank['gmark'], 14) ?>
                                            </span>

                                            <span class="min-w-0 truncate">
                                                <?= e($rank['guild']) ?>
                                            </span>

                                        </a>

                                    <?php else: ?>

                                        <span class="mt-2 text-xs text-[#7a756c]">
                                            Sem guild
                                        </span>

                                    <?php endif; ?>

                                <?php else: ?>

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'guild',
                                        'name' => $rank['guild']
                                    ])) ?>"
                                        title="<?= e($rank['guild']) ?>"
                                        class="block w-full truncate text-sm font-bold text-[var(--ml-text)] transition-colors hover:text-[var(--ml-gold)]">

                                        <?= e($rank['guild']) ?>

                                    </a>

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'char',
                                        'name' => $rank['master']
                                    ])) ?>"
                                        title="<?= e($rank['master']) ?>"
                                        class="mt-2 flex max-w-full min-w-0 items-center justify-center gap-1.5 text-xs text-[var(--ml-mute)] transition-colors hover:text-[var(--ml-gold)]">

                                        <img src="<?= e($rank['avatar']) ?>"
                                            alt="<?= e($rank['master']) ?>"
                                            loading="lazy"
                                            class="size-4 shrink-0 object-cover" />

                                        <span class="min-w-0 truncate">
                                            <?= e($rank['master']) ?>
                                        </span>

                                    </a>

                                <?php endif; ?>

                            </div>

                            <div class="mt-3 flex max-w-full items-center justify-center">

                                <div class="inline-flex max-w-full items-center justify-center gap-1.5 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-3 py-2">

                                    <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[var(--ml-text)]">
                                        <?= e($rank['score']) ?>
                                    </span>

                                    <span class="shrink-0 text-xs font-semibold uppercase text-[var(--ml-mute)]">
                                        <?= e($rank['tag']) ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-span-full border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-10 text-center">

                        <p class="text-sm text-[var(--ml-mute)]">
                            Nenhum registro encontrado neste ranking.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-10 text-center">

            <p class="text-sm text-[var(--ml-mute)]">
                Nenhum ranking disponível no momento.
            </p>

        </div>

    <?php endif; ?>

</div>
