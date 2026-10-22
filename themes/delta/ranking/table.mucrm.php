
<?php
$rankingItems = $ranking['rankings'] ?? [];
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => $ranking['title'] ?? 'Ranking']) ?>

        <p class="mt-2 text-xs text-[#969398]">
            Confira a classificação dos jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="space-y-5 p-3 sm:p-5">

        <div class="border-b border-white/10 pb-4">
            <?= view('ranking.links') ?>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 px-1">

            <div>
                <h2 class="text-sm font-bold text-[#F0ECE7]">
                    Classificação
                </h2>

                <p class="mt-1 text-xs text-[#918D91]">
                    <?= e($ranking['title'] ?? 'Ranking') ?>
                </p>
            </div>

            <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold text-[#D6AF80]">
                <?= e(count($rankingItems)) ?> classificados
            </span>

        </div>

        <?php if (count($rankingItems) > 0): ?>

            <div class="space-y-2">

                <?php foreach ($rankingItems as $rank): ?>

                    <?php
                    $position = (int) $rank['count'];

                    $positionColor = match ($position) {
                        1 => 'text-[#EAC18A]',
                        2 => 'text-[#C5C8CF]',
                        3 => 'text-[#CD9771]',
                        default => 'text-[#8C898F]',
                    };

                    $rowStyle = match ($position) {
                        1 => 'border-[#80603D] bg-[#29241F] hover:border-[#C49B6B]',
                        2 => 'border-[#494B52] bg-[#202125] hover:border-[#777981]',
                        3 => 'border-[#614A3E] bg-[#202021] hover:border-[#A37B62]',
                        default => 'border-white/10 bg-[#1C1D21] hover:border-[#766047] hover:bg-[#242529]',
                    };
                    ?>

                    <div class="group flex min-w-0 items-center gap-3 rounded-lg border p-3 transition-colors duration-200 sm:gap-4 sm:px-4 <?= $rowStyle ?>">

                        <div class="flex w-7 shrink-0 items-center justify-center sm:w-10">

                            <span class="text-sm font-bold tabular-nums sm:text-base <?= $positionColor ?>">
                                #<?= e(str_pad((string) $rank['count'], 2, '0', STR_PAD_LEFT)) ?>
                            </span>

                        </div>

                        <?php if ($rank['type'] == 'char'): ?>

                            <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-[#72573C] bg-[#101114] p-0.5 sm:size-14">

                                <img src="<?= e($rank['avatar']) ?>"
                                    alt="<?= e($rank['name']) ?>"
                                    class="size-full rounded-full object-cover" />

                            </div>

                        <?php else: ?>

                            <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-[#72573C] bg-[#101114] sm:size-14">

                                <?= mark($rank['gmark'], 40) ?>

                            </div>

                        <?php endif; ?>

                        <div class="min-w-0 flex-1">

                            <?php if ($rank['type'] == 'char'): ?>

                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>"
                                    title="<?= e($rank['name']) ?>"
                                    class="block truncate text-sm font-bold text-[#F1EEEA] transition-colors hover:text-[#E8BE8B]">

                                    <?= e($rank['name']) ?>

                                </a>

                                <?php if (!is_null($rank['guild'])): ?>

                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                                        class="mt-1.5 flex max-w-full items-center gap-2 text-xs text-[#A7A1A0] transition-colors hover:text-[#DAB487]">

                                        <span class="flex size-4 shrink-0 items-center justify-center">
                                            <?= mark($rank['gmark'], 14) ?>
                                        </span>

                                        <span class="truncate">
                                            <?= e($rank['guild']) ?>
                                        </span>

                                    </a>

                                <?php else: ?>

                                    <p class="mt-1.5 text-xs text-[#77767B]">
                                        Sem guild
                                    </p>

                                <?php endif; ?>

                            <?php else: ?>

                                <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                                    title="<?= e($rank['guild']) ?>"
                                    class="block truncate text-sm font-bold text-[#F1EEEA] transition-colors hover:text-[#E8BE8B]">

                                    <?= e($rank['guild']) ?>

                                </a>

                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>"
                                    class="mt-1.5 flex max-w-full items-center gap-2 text-xs text-[#A7A1A0] transition-colors hover:text-[#DAB487]">

                                    <img src="<?= e($rank['avatar']) ?>"
                                        alt="<?= e($rank['master']) ?>"
                                        class="size-4 shrink-0 rounded-full object-cover" />

                                    <span class="truncate">
                                        <?= e($rank['master']) ?>
                                    </span>

                                </a>

                            <?php endif; ?>

                        </div>

                        <div class="shrink-0 border-l border-white/10 pl-3 text-right sm:min-w-28 sm:pl-5">

                            <p class="text-sm font-bold tabular-nums text-[#F2E8DB] sm:text-base">
                                <?= e($rank['score']) ?>
                            </p>

                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-[#C6A077]">
                                <?= e($ranking['tag'] ?? '') ?>
                            </p>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhum ranking encontrado
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Ainda não existem jogadores ou guilds classificados nesta categoria.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
