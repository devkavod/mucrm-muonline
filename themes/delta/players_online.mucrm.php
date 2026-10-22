
<?php
$totalOnline = count($players_online ?? []);
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4">

        <div>
            <?= view('_components.web.title', ['title' => 'Jogadores Online']) ?>

            <p class="mt-2 text-xs text-[#969398]">
                Confira os personagens conectados ao servidor.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-md border border-emerald-500/20 bg-emerald-500/[0.07] px-3 py-2">

            <span class="size-2 rounded-full bg-emerald-400"></span>

            <span class="text-xs font-bold tabular-nums text-emerald-400">
                <?= e(number_format($totalOnline, 0, ',', '.')) ?>
            </span>

            <span class="text-xs font-medium text-[#B3C2B8]">
                Online
            </span>

        </div>

    </div>

    <?php if ($totalOnline > 0): ?>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[800px] border-collapse text-left">

                <thead class="border-b border-white/10 bg-[#202125]">

                    <tr>
                        <th class="px-4 py-3.5 text-xs font-bold uppercase tracking-wide text-[#C9A77D]">
                            Personagem
                        </th>

                        <th class="px-4 py-3.5 text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                            Classe
                        </th>

                        <th class="px-4 py-3.5 text-center text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                            Level
                        </th>

                        <th class="px-4 py-3.5 text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                            Localização
                        </th>

                        <th class="px-4 py-3.5 text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                            Guild
                        </th>

                        <th class="px-4 py-3.5 text-right text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                            Plano
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/[0.07]">

                    <?php foreach ($players_online as $player): ?>

                        <tr class="transition-colors duration-200 hover:bg-white/[0.04]">

                            <td class="px-4 py-3">

                                <div class="flex min-w-0 flex-col gap-1">

                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $player->name])) ?>"
                                        class="w-fit max-w-48 truncate text-xs font-bold text-[#EDE9E3] transition-colors hover:text-[#E5BD89]"
                                        title="<?= e($player->name) ?>">

                                        <?= e($player->name) ?>

                                    </a>

                                    <span class="text-xs text-[#89858A]">
                                        <?= e($player->servername) ?>
                                    </span>

                                </div>

                            </td>

                            <td class="px-4 py-3">

                                <span class="text-xs font-medium text-[#C8C3C0]">
                                    <?= e(config("character.classes.{$player->class}.name")) ?>
                                </span>

                            </td>

                            <td class="px-4 py-3 text-center">

                                <span class="text-xs font-bold tabular-nums text-[#E8DFD3]">
                                    <?= e($player->level) ?>
                                </span>

                            </td>

                            <td class="px-4 py-3">

                                <div class="flex flex-col gap-1">

                                    <span class="text-xs font-semibold text-[#D4CDC5]">
                                        <?= e(config("map.{$player->mapnumber}.name")) ?>
                                    </span>

                                    <span class="text-xs tabular-nums text-[#8F8B90]">
                                        X: <?= e($player->mapx) ?> / Y: <?= e($player->mapy) ?>
                                    </span>

                                </div>

                            </td>

                            <td class="px-4 py-3">

                                <?php if ($player->guild && $player->mark): ?>

                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $player->guild])) ?>"
                                        class="flex w-fit max-w-40 items-center gap-2 text-xs font-semibold text-[#C9AE8C] transition-colors hover:text-[#E9C99D]">

                                        <span class="flex size-5 shrink-0 items-center justify-center">
                                            <?= mark($player->mark, 16) ?>
                                        </span>

                                        <span class="truncate">
                                            <?= e($player->guild) ?>
                                        </span>

                                    </a>

                                <?php else: ?>

                                    <span class="text-xs text-[#77747A]">
                                        Sem guild
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td class="px-4 py-3 text-right">

                                <?php if ((int) $player->vip === 0): ?>

                                    <span class="inline-flex items-center rounded-md border border-white/10 bg-[#25262A] px-2.5 py-1.5 text-xs font-semibold text-[#AAA6AA]">
                                        <?= e(config("app.vip.types.{$player->vip}")) ?>
                                    </span>

                                <?php else: ?>

                                    <span class="inline-flex items-center rounded-md border border-[#8B6B46]/50 bg-[#30281F] px-2.5 py-1.5 text-xs font-bold text-[#DEB784]">
                                        <?= e(config("app.vip.types.{$player->vip}")) ?>
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-white/10 bg-[#191A1E] px-4 py-3">

            <p class="text-xs text-[#969398]">
                Exibindo
                <span class="font-bold tabular-nums text-[#D8C6B0]">
                    <?= e($totalOnline) ?>
                </span>
                <?= $totalOnline === 1 ? 'personagem' : 'personagens' ?>
            </p>

            <span class="text-xs text-[#868287]">
                <?= config('app.server.name') ?> Mu Online
            </span>

        </div>

    <?php else: ?>

        <div class="flex flex-col items-center justify-center px-5 py-14 text-center">

            <div class="mb-4 flex size-12 items-center justify-center rounded-full border border-white/10 bg-[#202125]">

                <span class="size-3 rounded-full bg-[#66646B]"></span>

            </div>

            <h3 class="text-sm font-semibold text-[#E4DED8]">
                Nenhum jogador online
            </h3>

            <p class="mt-2 max-w-sm text-xs leading-6 text-[#969398]">
                Não há personagens conectados ao servidor neste momento.
            </p>

        </div>

    <?php endif; ?>

</section>
