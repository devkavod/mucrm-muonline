
<?php
$totalOnline = count($players_online ?? []);
?>

<section class="w-full min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-4 border border-[#1a1a1a] bg-[#101010] px-4 py-4">

        <div class="min-w-0 flex-1">

            <h1 class="text-sm font-bold uppercase tracking-wide text-[#9A9A9A]">
                Jogadores Online
            </h1>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Confira os personagens conectados ao servidor.
            </p>

        </div>

        <div class="flex shrink-0 items-center gap-2 border border-[#285A35] bg-[#17271B] px-3 py-2">

            <span class="text-sm font-bold tabular-nums text-[#4CD07A]">
                <?= e(number_format($totalOnline, 0, ',', '.')) ?>
            </span>

            <span class="text-xs font-bold uppercase text-[#4CD07A]">
                Online
            </span>

        </div>

    </div>

    <?php if ($totalOnline > 0): ?>

        <div class="mt-4 min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

            <div class="hidden grid-cols-[minmax(0,1.35fr)_minmax(0,0.95fr)_minmax(0,0.5fr)_minmax(0,1.15fr)_minmax(0,0.85fr)_minmax(0,0.65fr)] items-center gap-3 border-b border-[#1a1a1a] bg-[#101010] px-3 py-3 lg:grid">

                <span class="text-xs font-bold uppercase text-[#FFFFFF]">
                    Personagem
                </span>

                <span class="text-xs font-bold uppercase text-[#9A9A9A]">
                    Classe
                </span>

                <span class="text-center text-xs font-bold uppercase text-[#9A9A9A]">
                    Level
                </span>

                <span class="text-xs font-bold uppercase text-[#9A9A9A]">
                    Localização
                </span>

                <span class="text-xs font-bold uppercase text-[#9A9A9A]">
                    Guild
                </span>

                <span class="text-right text-xs font-bold uppercase text-[#9A9A9A]">
                    Plano
                </span>

            </div>

            <div role="list" class="space-y-2 p-2 sm:p-3 lg:space-y-0 lg:p-0">

                <?php foreach ($players_online as $player): ?>

                    <div role="listitem"
                        class="grid min-w-0 grid-cols-2 items-start gap-x-3 gap-y-4 border border-[#161616] bg-[#080808] p-3 transition-colors duration-200 hover:bg-[#0d0d0d] sm:gap-x-5 sm:p-4 lg:grid-cols-[minmax(0,1.35fr)_minmax(0,0.95fr)_minmax(0,0.5fr)_minmax(0,1.15fr)_minmax(0,0.85fr)_minmax(0,0.65fr)] lg:items-center lg:gap-x-3 lg:gap-y-0 lg:border-x-0 lg:border-t-0 lg:border-b lg:px-3 lg:py-3">

                        <div class="order-1 min-w-0">

                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $player->name])) ?>"
                                class="block truncate text-sm font-bold text-[#FFFFFF] transition-colors hover:text-[#EFEFEF]"
                                title="<?= e($player->name) ?>">

                                <?= e($player->name) ?>

                            </a>

                            <p class="mt-1 truncate text-xs text-[#8F8F8F]">
                                <?= e($player->servername) ?>
                            </p>

                        </div>

                        <div class="order-3 min-w-0 lg:order-2">

                            <p class="mb-1 text-xs font-semibold uppercase text-[#8F8F8F] lg:hidden">
                                Classe
                            </p>

                            <p class="truncate text-xs font-medium text-[#C8C8C8]"
                                title="<?= e(config("character.classes.{$player->class}.name")) ?>">
                                <?= e(config("character.classes.{$player->class}.name")) ?>
                            </p>

                        </div>

                        <div class="order-4 min-w-0 lg:order-3 lg:text-center">

                            <p class="mb-1 text-xs font-semibold uppercase text-[#8F8F8F] lg:hidden">
                                Level
                            </p>

                            <p class="text-xs font-bold tabular-nums text-[#EFEFEF]">
                                <?= e($player->level) ?>
                            </p>

                        </div>

                        <div class="order-5 min-w-0 lg:order-4">

                            <p class="mb-1 text-xs font-semibold uppercase text-[#8F8F8F] lg:hidden">
                                Localização
                            </p>

                            <p class="truncate text-xs font-semibold text-[#C8C8C8]"
                                title="<?= e(config("map.{$player->mapnumber}.name")) ?>">
                                <?= e(config("map.{$player->mapnumber}.name")) ?>
                            </p>

                            <p class="mt-1 text-xs tabular-nums text-[#8F8F8F]">
                                X: <?= e($player->mapx) ?> / Y: <?= e($player->mapy) ?>
                            </p>

                        </div>

                        <div class="order-6 min-w-0 lg:order-5">

                            <p class="mb-1 text-xs font-semibold uppercase text-[#8F8F8F] lg:hidden">
                                Guild
                            </p>

                            <?php if ($player->guild && $player->mark): ?>

                                <a href="<?= e(to('profile.show', [
                                    'type' => 'guild',
                                    'name' => $player->guild
                                ])) ?>"
                                    class="flex min-w-0 items-center gap-2 text-xs font-semibold text-[#D4D4D4] transition-colors hover:text-[#FFFFFF]">

                                    <span class="flex size-5 shrink-0 items-center justify-center">
                                        <?= mark($player->mark, 16) ?>
                                    </span>

                                    <span class="min-w-0 truncate" title="<?= e($player->guild) ?>">
                                        <?= e($player->guild) ?>
                                    </span>

                                </a>

                            <?php else: ?>

                                <p class="text-xs text-[#8F8F8F]">
                                    Sem guild
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="order-2 flex min-w-0 justify-end lg:order-6">

                            <?php if ((int) $player->vip === 0): ?>

                                <span class="inline-flex max-w-full items-center justify-center truncate border border-[#1a1a1a] bg-[#141414] px-2.5 py-1.5 text-xs font-bold text-[#9A9A9A]"
                                    title="<?= e(config("app.vip.types.{$player->vip}")) ?>">

                                    <?= e(config("app.vip.types.{$player->vip}")) ?>

                                </span>

                            <?php else: ?>

                                <span class="inline-flex max-w-full items-center justify-center truncate border border-[#444444] bg-[#111111] px-2.5 py-1.5 text-xs font-bold text-[#FFFFFF]"
                                    title="<?= e(config("app.vip.types.{$player->vip}")) ?>">

                                    <?= e(config("app.vip.types.{$player->vip}")) ?>

                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#0d0d0d] px-4 py-3">

            <p class="text-xs text-[#9A9A9A]">

                Exibindo

                <span class="font-bold tabular-nums text-[#4CD07A]">
                    <?= e(number_format($totalOnline, 0, ',', '.')) ?>
                </span>

                <?= $totalOnline === 1 ? 'personagem' : 'personagens' ?>

            </p>

            <span class="text-xs text-[#8F8F8F]">
                <?= e(config('app.server.name')) ?> Mu Online
            </span>

        </div>

    <?php else: ?>

        <div class="mt-4 flex flex-col items-center justify-center border border-[#1a1a1a] bg-[#0d0d0d] px-5 py-12 text-center">

            <h2 class="text-sm font-bold uppercase text-[#C8C8C8]">
                Nenhum jogador online
            </h2>

            <p class="mt-3 max-w-sm text-xs leading-6 text-[#9A9A9A]">
                Não há personagens conectados ao servidor neste momento.
            </p>

        </div>

    <?php endif; ?>

</section>
