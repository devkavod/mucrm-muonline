
<?php
$rankingItems = $ranking['rankings'] ?? [];
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => $ranking['title'] ?? 'Ranking']) ?>

        <p class="mt-2 text-xs text-[#969398]">
            Confira os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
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

            <span class="text-xs font-semibold text-[#C6A078]">
                <?= e(count($rankingItems)) ?> classificados
            </span>

        </div>

        <?php if (count($rankingItems) > 0): ?>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

                <?php foreach ($rankingItems as $index => $rank): ?>

                    <?php
                    $position = (int) ($rank['count'] ?? ($index + 1));

                    $positionColor = match ($position) {
                        1 => 'text-[#EAC18A]',
                        2 => 'text-[#C5C8CF]',
                        3 => 'text-[#CD9771]',
                        default => 'text-[#8C898F]',
                    };

                    $cardStyle = match ($position) {
                        1 => 'border-[#8C6944] bg-[#24211D] hover:border-[#D2A46E]',
                        2 => 'border-[#55565D] bg-[#1D1E22] hover:border-[#888A93]',
                        3 => 'border-[#6D5041] bg-[#1D1E22] hover:border-[#AB7D63]',
                        default => 'border-white/10 bg-[#1C1D21] hover:border-[#806348]',
                    };

                    $avatarBorder = match ($position) {
                        1 => 'border-[#C49B6C]',
                        2 => 'border-[#85878E]',
                        3 => 'border-[#A77C61]',
                        default => 'border-[#62503E]',
                    };
                    ?>

                    <div class="group relative flex min-w-0 flex-col items-center rounded-lg border p-3 text-center transition-colors duration-200 hover:bg-[#25262A] <?= $cardStyle ?>">

                        <div class="mb-3 flex w-full items-center justify-between gap-2">

                            <span class="text-xs font-bold tabular-nums <?= $positionColor ?>">
                                #<?= e(str_pad((string) $position, 2, '0', STR_PAD_LEFT)) ?>
                            </span>

                            <?php if ($position <= 3): ?>

                                <span class="text-xs font-semibold uppercase tracking-wide <?= $positionColor ?>">
                                    <?= match ($position) {
                                        1 => '1º Lugar',
                                        2 => '2º Lugar',
                                        3 => '3º Lugar',
                                    } ?>
                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="mb-3 flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 bg-[#101114] p-1 transition-colors sm:size-24 <?= $avatarBorder ?>">

                            <div class="flex size-full items-center justify-center overflow-hidden rounded-full bg-[#202125]">

                                <?php if ($rank['type'] === 'char'): ?>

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

                            <?php if ($rank['type'] === 'char'): ?>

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

                            <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#F2E8DB]">
                                <?= e($rank['score']) ?>
                            </span>

                            <span class="shrink-0 text-xs font-semibold uppercase text-[#B99B78]">
                                <?= e($ranking['tag'] ?? '') ?>
                            </span>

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
