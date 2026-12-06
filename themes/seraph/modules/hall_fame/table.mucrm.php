<?php
$rankingGroups = $rankings ?? [];
?>

<div class="grid min-w-0 grid-cols-1 gap-3 select-none sm:grid-cols-2">

    <?php if (count($rankingGroups) > 0): ?>

        <?php foreach ($rankingGroups as $group): ?>

            <section class="min-w-0 border border-[#263244] bg-[#121821]">

                <div class="flex min-w-0 items-center justify-between gap-3 border-b border-[#263244] bg-[#161D28] px-3 py-3">

                    <h2 class="min-w-0 truncate text-xs font-bold uppercase tracking-wide text-[#8A97AA]"
                        title="<?= e($group['title']) ?>">
                        <?= e($group['title']) ?>
                    </h2>

                </div>

                <div class="space-y-1.5 p-2.5">

                    <?php $items = $group['rankings'] ?? []; ?>

                    <?php if (count($items) > 0): ?>

                        <?php foreach ($items as $ranking): ?>

                            <div
                                class="group flex min-w-0 items-center gap-3 border border-[#202B3A] bg-[#19212D] px-2.5 py-2.5 transition-colors duration-200 hover:border-[#38D3F2] hover:bg-[#1C2533]">

                                <div
                                    class="flex size-11 shrink-0 items-center justify-center overflow-hidden border border-[#263244] bg-[#243042]">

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
                                            class="block truncate text-xs font-bold text-[#E8EEF6] transition-colors hover:text-[#38D3F2]">

                                            <?= e($ranking['name']) ?>

                                        </a>

                                        <?php if (!empty($ranking['guild'])): ?>

                                            <p class="mt-1 truncate text-xs text-[#7F8C9F]" title="<?= e($ranking['guild']) ?>">
                                                <?= e($ranking['guild']) ?>
                                            </p>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <a href="<?= e(to('profile.show', [
                                            'type' => 'guild',
                                            'name' => $ranking['guild']
                                        ])) ?>" title="<?= e($ranking['guild']) ?>"
                                            class="block truncate text-xs font-bold text-[#E8EEF6] transition-colors hover:text-[#38D3F2]">

                                            <?= e($ranking['guild']) ?>

                                        </a>

                                        <?php if (!empty($ranking['master'])): ?>

                                            <p class="mt-1 truncate text-xs text-[#7F8C9F]" title="<?= e($ranking['master']) ?>">
                                                <?= e($ranking['master']) ?>
                                            </p>

                                        <?php endif; ?>

                                    <?php endif; ?>

                                </div>

                                <div class="flex max-w-[50%] min-w-0 shrink-0 items-center justify-center">

                                    <div
                                        class="inline-flex max-w-full items-center justify-center gap-1.5 border border-[#202B3A] bg-[#161D28] px-2.5 py-2">

                                        <span class="min-w-0 truncate text-xs font-bold tabular-nums text-[#E8EEF6]"
                                            title="<?= e($ranking['score']) ?>">
                                            <?= e($ranking['score']) ?>
                                        </span>

                                        <span class="shrink-0 whitespace-nowrap text-xs font-semibold uppercase text-[#8A97AA]">
                                            <?= e($ranking['tag']) ?>
                                        </span>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[#202B3A] bg-[#19212D] px-4 py-8 text-center">

                            <p class="text-xs text-[#8A97AA]">
                                Nenhum registro encontrado.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </section>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="border border-[#263244] bg-[#121821] px-5 py-10 text-center sm:col-span-2">

            <p class="text-sm text-[#8A97AA]">
                Nenhum ranking foi encontrado no momento.
            </p>

        </div>

    <?php endif; ?>

</div>