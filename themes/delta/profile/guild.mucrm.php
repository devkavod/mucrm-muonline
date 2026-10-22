
<?php
$guildStats = [
    ['label' => 'Score da Guild', 'value' => $profile->G_Score],
    ['label' => 'Membros', 'value' => $profile->TotalMembers],
    ['label' => 'Total de Resets', 'value' => $profile->TotalResets],
];
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4">

        <?= view('_components.web.title', ['title' => $profile->G_Name]) ?>

        <p class="mt-2 text-xs text-[#969398]">
            Perfil e informações da Guild
        </p>

    </div>

    <div class="border-b border-white/10 bg-[#191A1E] p-5 sm:p-6">

        <div class="flex flex-col items-center gap-6 sm:flex-row sm:items-center">

            <div class="flex size-32 shrink-0 items-center justify-center rounded-xl border border-[#71583C] bg-[#101114] p-2">
                <?= mark($profile->G_Mark, 112) ?>
            </div>

            <div class="min-w-0 flex-1 text-center sm:text-left">

                <p class="mb-2 text-xs font-bold uppercase tracking-wider text-[#C6A078]">
                    Guild
                </p>

                <h2 class="break-words text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    <?= e($profile->G_Name) ?>
                </h2>

                <div class="mt-4 inline-flex max-w-full items-center gap-2 rounded-md border border-[#6F573C] bg-[#2B251F] px-3 py-2">

                    <span class="shrink-0 text-xs font-medium text-[#B8A18A]">
                        Guild Master
                    </span>

                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $profile->G_Master])) ?>"
                        class="min-w-0 truncate text-xs font-bold text-[#E5BF91] transition-colors hover:text-white">

                        <?= e($profile->G_Master) ?>

                    </a>

                </div>

            </div>

        </div>

        <div class="mt-6 grid grid-cols-2 gap-2 border-t border-white/10 pt-5 sm:grid-cols-3">

            <?php foreach ($guildStats as $index => $stat): ?>

                <div class="min-w-0 rounded-lg border p-4 transition-colors
                    <?= $index === 0
                        ? 'border-[#71583C] bg-[#29241F] hover:border-[#B38A58]'
                        : 'border-white/10 bg-[#202125] hover:border-[#786044]' ?>">

                    <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                        <?= e($stat['label']) ?>
                    </p>

                    <p class="mt-3 truncate text-xl font-bold tabular-nums tracking-tight
                        <?= $index === 0 ? 'text-[#E4BB88]' : 'text-[#F1ECE6]' ?>">

                        <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>

                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <div class="p-4 sm:p-6">

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

            <div>

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Membros da Aliança
                </h3>

                <p class="mt-1 text-xs text-[#918D91]">
                    Personagens e seus respectivos cargos
                </p>

            </div>

            <div class="rounded-md border border-[#655039] bg-[#30281F] px-3 py-2">

                <span class="text-xs font-medium text-[#B9A48A]">
                    Total de Resets:
                </span>

                <span class="ml-1 text-xs font-bold tabular-nums text-[#E8C397]">
                    <?= e(number_format((float) $profile->TotalResets, 0, ',', '.')) ?>
                </span>

            </div>

        </div>

        <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[520px] border-collapse text-left">

                    <thead class="border-b border-white/10 bg-[#25262A]">

                        <tr>

                            <th class="px-4 py-3.5 text-xs font-bold uppercase tracking-wide text-[#C9A77D]">
                                Personagem
                            </th>

                            <th class="px-4 py-3.5 text-center text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                                Cargo
                            </th>

                            <th class="px-4 py-3.5 text-center text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                                Level
                            </th>

                            <th class="px-4 py-3.5 text-right text-xs font-bold uppercase tracking-wide text-[#AAA6A9]">
                                Resets
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/[0.07]">

                        <?php foreach ($profile->members as $member): ?>

                            <?php
                            $isMaster = $member->G_Status >= 128;
                            $isAssistant = !$isMaster && $member->G_Status >= 64;
                            ?>

                            <tr class="group transition-colors hover:bg-white/[0.04]">

                                <td class="px-4 py-3">

                                    <div class="flex min-w-0 flex-col gap-1">

                                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $member->Name])) ?>"
                                            class="w-fit max-w-48 truncate text-xs font-bold transition-colors
                                            <?= $isMaster
                                                ? 'text-[#E5BF91] hover:text-[#F5DAB8]'
                                                : 'text-[#EDE9E3] hover:text-[#E5BD89]' ?>"
                                            title="<?= e($member->Name) ?>">

                                            <?= e($member->Name) ?>

                                        </a>

                                        <span class="text-xs font-medium text-[#8F8B90]">
                                            <?= e(config('character.classes')[$member->Class]['short_name']) ?>
                                        </span>

                                    </div>

                                </td>

                                <td class="px-4 py-3 text-center">

                                    <?php if ($isMaster): ?>

                                        <span class="inline-flex items-center justify-center rounded-md border border-[#80613E] bg-[#33291E] px-2.5 py-1.5 text-xs font-bold text-[#E5BC85]">
                                            Guild Master
                                        </span>

                                    <?php elseif ($isAssistant): ?>

                                        <span class="inline-flex items-center justify-center rounded-md border border-white/15 bg-[#2B2C31] px-2.5 py-1.5 text-xs font-semibold text-[#C9C7CC]">
                                            Assistente
                                        </span>

                                    <?php else: ?>

                                        <span class="text-xs font-medium text-[#959196]">
                                            Membro
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td class="px-4 py-3 text-center">

                                    <span class="text-xs font-semibold tabular-nums text-[#C9C4C0]">
                                        <?= e(number_format((float) $member->cLevel, 0, ',', '.')) ?>
                                    </span>

                                </td>

                                <td class="px-4 py-3 text-right">

                                    <span class="text-xs font-bold tabular-nums text-[#EAE3D9]">
                                        <?= e(number_format((float) $member->Resets, 0, ',', '.')) ?>
                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">

            <p class="text-xs text-[#969398]">
                Total de membros:
                <span class="font-bold tabular-nums text-[#D8C6B0]">
                    <?= e(number_format((float) $profile->TotalMembers, 0, ',', '.')) ?>
                </span>
            </p>

            <span class="text-xs text-[#868287]">
                <?= e(config('app.server.name')) ?>
            </span>

        </div>

    </div>

</section>
