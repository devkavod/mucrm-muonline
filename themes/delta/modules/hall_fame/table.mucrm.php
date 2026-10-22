
<div class="grid grid-cols-1 gap-3 font-sans select-none sm:grid-cols-2">

    <?php if (count($rankings ?? []) > 0): ?>

        <?php foreach ($rankings as $group): ?>

            <section class="min-w-0 overflow-hidden rounded-lg border border-white/10 bg-[#151619]">

                <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#1C1D21] px-4 py-3.5">

                    <h2 class="min-w-0 truncate text-xs font-bold uppercase tracking-wider text-[#F0ECE7]">
                        <?= e($group['title']) ?>
                    </h2>

                    <span class="shrink-0 rounded border border-[#70583B] bg-[#2B251F] px-2 py-1 text-xs font-bold uppercase tracking-wide text-[#D7B083]">
                        Top <?= e(config('rankings.home_stats.limit')) ?>
                    </span>

                </div>

                <div class="space-y-1.5 p-2.5">

                    <?php if (count($group['rankings'] ?? []) > 0): ?>

                        <?php $position = 0; ?>

                        <?php foreach ($group['rankings'] as $ranking): ?>

                            <?php
                            $position++;

                            $positionColor = match ($position) {
                                1 => 'text-[#EAC18A]',
                                2 => 'text-[#C5C8CF]',
                                3 => 'text-[#CD9771]',
                                default => 'text-[#77777C]',
                            };

                            $rowStyle = $position === 1
                                ? 'border-[#6D5437] bg-[#29241E] hover:border-[#A68152]'
                                : 'border-white/5 bg-[#202125] hover:border-[#64503A] hover:bg-[#25262A]';
                            ?>

                            <div class="group flex min-w-0 items-center gap-2.5 rounded-md border px-2.5 py-2 transition-colors <?= $rowStyle ?>">

                                <span class="w-5 shrink-0 text-center text-xs font-bold tabular-nums <?= $positionColor ?>">
                                    <?= str_pad((string) $position, 2, '0', STR_PAD_LEFT) ?>
                                </span>

                                <?php if ($ranking['type'] == 'char'): ?>

                                    <div class="flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#725A3F] bg-[#101114] p-0.5">

                                        <img
                                            src="<?= e($ranking['avatar']) ?>"
                                            alt="<?= e($ranking['name']) ?>"
                                            class="size-full rounded-full object-cover" />

                                    </div>

                                <?php else: ?>

                                    <div class="flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#725A3F] bg-[#101114]">

                                        <?= mark($ranking['gmark'], 24) ?>

                                    </div>

                                <?php endif; ?>

                                <div class="min-w-0 flex-1">

                                    <?php if ($ranking['type'] == 'char'): ?>

                                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $ranking['name']])) ?>"
                                            title="<?= e($ranking['name']) ?>"
                                            class="block truncate text-xs font-semibold text-[#EDEAE6] transition-colors hover:text-[#E7BC88]">

                                            <?= e($ranking['name']) ?>

                                        </a>

                                    <?php else: ?>

                                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $ranking['guild']])) ?>"
                                            title="<?= e($ranking['guild']) ?>"
                                            class="block truncate text-xs font-semibold text-[#EDEAE6] transition-colors hover:text-[#E7BC88]">

                                            <?= e($ranking['guild']) ?>

                                        </a>

                                    <?php endif; ?>

                                </div>

                                <div class="flex max-w-[48%] shrink-0 items-center gap-1.5 rounded border border-white/5 bg-[#111215] px-2 py-1.5">

                                    <span class="min-w-0 truncate text-xs font-bold tabular-nums text-[#F0E9DE]">
                                        <?= e($ranking['score']) ?>
                                    </span>

                                    <span class="shrink-0 text-xs font-semibold uppercase text-[#C6A077]">
                                        <?= e($ranking['tag']) ?>
                                    </span>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="py-8 text-center">
                            <p class="text-xs font-medium text-[#88858A]">
                                Nenhum registro encontrado.
                            </p>
                        </div>

                    <?php endif; ?>

                </div>

            </section>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="col-span-full rounded-lg border border-white/10 bg-[#151619] px-5 py-10 text-center">
            <p class="text-sm text-[#969398]">
                Nenhum ranking foi encontrado no momento.
            </p>
        </div>

    <?php endif; ?>

</div>
