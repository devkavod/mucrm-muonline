<?php
$rankingGroups = $rankings ?? [];
?>

<div class="grid min-w-0 grid-cols-1 gap-3 select-none sm:grid-cols-2">

    <?php if (count($rankingGroups) > 0): ?>

        <?php foreach ($rankingGroups as $group): ?>

            <section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF]">

                <div class="flex min-w-0 items-center justify-between gap-3 border-b border-[#D7DEDF] bg-[#F4F8F8] px-3 py-3">

                    <h2 class="min-w-0 truncate text-xs font-bold uppercase tracking-wide text-[#6E7576]"
                        title="<?= e($group['title']) ?>">
                        <?= e($group['title']) ?>
                    </h2>

                </div>

                <div class="space-y-1.5 p-2.5">

                    <?php $items = $group['rankings'] ?? []; ?>

                    <?php if (count($items) > 0): ?>

                        <?php foreach ($items as $ranking): ?>

                            <div
                                class="group flex min-w-0 items-center gap-3 border border-[#DEE5E6] bg-[#EFF3F3] px-2.5 py-2.5 transition-colors duration-200 hover:border-[#34989D] hover:bg-[#E8EEEF]">

                                <div
                                    class="flex size-11 shrink-0 items-center justify-center overflow-hidden border border-[#D1D9DA] bg-[#DBE4E4]">

                                    <?php if ($ranking['type'] === 'char'): ?>

                                        <img src="<?= e($ranking['avatar']) ?>" alt="<?= e($ranking['name']) ?>" loading="lazy"
                                            class="size-full object-cover" />

                                    <?php else: ?>

                                        <div class="flex size-full items-center justify-center">
                                            <?= mark($ranking['gmark'], 32) ?>
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <div class="min-w-0 flex-1">

                                    <?php if ($ranking['type'] === 'char'): ?>

                                        <a href="<?= e(to('profile.show', [
                                            'type' => 'char',
                                            'name' => $ranking['name']
                                        ])) ?>" title="<?= e($ranking['name']) ?>"
                                            class="block truncate text-xs font-bold text-[#202525] transition-colors hover:text-[#34989D]">

                                            <?= e($ranking['name']) ?>

                                        </a>

                                        <?php if (!empty($ranking['guild'])): ?>

                                            <p class="mt-1 truncate text-xs text-[#7D8485]" title="<?= e($ranking['guild']) ?>">
                                                <?= e($ranking['guild']) ?>
                                            </p>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <a href="<?= e(to('profile.show', [
                                            'type' => 'guild',
                                            'name' => $ranking['guild']
                                        ])) ?>" title="<?= e($ranking['guild']) ?>"
                                            class="block truncate text-xs font-bold text-[#202525] transition-colors hover:text-[#34989D]">

                                            <?= e($ranking['guild']) ?>

                                        </a>

                                        <?php if (!empty($ranking['master'])): ?>

                                            <p class="mt-1 truncate text-xs text-[#7D8485]" title="<?= e($ranking['master']) ?>">
                                                <?= e($ranking['master']) ?>
                                            </p>

                                        <?php endif; ?>

                                    <?php endif; ?>

                                </div>

                                <div class="flex max-w-[50%] min-w-0 shrink-0 items-center justify-center">

                                    <div
                                        class="inline-flex max-w-full items-center justify-center gap-1.5 border border-[#DEE5E6] bg-[#F4F8F8] px-2.5 py-2">

                                        <span class="min-w-0 truncate text-xs font-bold tabular-nums text-[#202525]"
                                            title="<?= e($ranking['score']) ?>">
                                            <?= e($ranking['score']) ?>
                                        </span>

                                        <span class="shrink-0 whitespace-nowrap text-xs font-semibold uppercase text-[#6E7576]">
                                            <?= e($ranking['tag']) ?>
                                        </span>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[#DEE5E6] bg-[#EFF3F3] px-4 py-8 text-center">

                            <p class="text-xs text-[#6E7576]">
                                Nenhum registro encontrado.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </section>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="border border-[#D7DEDF] bg-[#FFFFFF] px-5 py-10 text-center sm:col-span-2">

            <p class="text-sm text-[#6E7576]">
                Nenhum ranking foi encontrado no momento.
            </p>

        </div>

    <?php endif; ?>

</div>