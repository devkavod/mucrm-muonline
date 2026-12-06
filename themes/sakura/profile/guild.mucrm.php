
<?php
$guildStats = [
    ['label' => 'Score da Guild', 'value' => $profile->G_Score],
    ['label' => 'Membros', 'value' => $profile->TotalMembers],
    ['label' => 'Total de Resets', 'value' => $profile->TotalResets],
];
?>

<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <?= view('_components.web.title', ['title' => $profile->G_Name]) ?>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Perfil e informações da Guild
        </p>

    </div>

    <div class="mt-3 border border-[#D7DEDF] bg-[#FFFFFF]">

        <div class="flex flex-col items-center gap-4 p-4 sm:flex-row sm:gap-5 sm:p-5">

            <div class="flex size-32 shrink-0 items-center justify-center border border-[#D4DCDD] bg-[#F4F8F8] p-2">

                <?= mark($profile->G_Mark, 112) ?>

            </div>

            <div class="min-w-0 flex-1 text-center sm:text-left">

                <p class="mb-2 text-xs font-bold uppercase tracking-wide text-[#34989D]">
                    Guild
                </p>

                <h2 class="break-words text-xl font-bold leading-tight text-[#202525] sm:text-2xl">
                    <?= e($profile->G_Name) ?>
                </h2>

                <div class="mt-4 inline-flex max-w-full flex-wrap items-center justify-center gap-2 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2 sm:justify-start">

                    <span class="shrink-0 text-xs font-medium text-[#6E7576]">
                        Guild Master
                    </span>

                    <a href="<?= e(to('profile.show', [
                        'type' => 'char',
                        'name' => $profile->G_Master
                    ])) ?>"
                        class="min-w-0 truncate text-xs font-bold text-[#34989D] transition-colors hover:text-[#202525]">

                        <?= e($profile->G_Master) ?>

                    </a>

                </div>

            </div>

        </div>

        <div class="grid grid-cols-2 gap-2 border-t border-[#D7DEDF] p-3 sm:grid-cols-3 sm:p-4">

            <?php foreach ($guildStats as $index => $stat): ?>

                <div class="group min-w-0 border p-3 transition-colors sm:p-4 <?= $index === 0
                    ? 'border-[#D4DCDD] bg-[#EFF4F5] hover:border-[#34989D]'
                    : 'border-[#DEE5E6] bg-[#EFF3F3] hover:border-[#34989D] hover:bg-[#FFFFFF]' ?>">

                    <p class="truncate text-xs font-semibold uppercase tracking-wide <?= $index === 0 ? 'text-[#34989D]' : 'text-[#6E7576]' ?>"
                        title="<?= e($stat['label']) ?>">
                        <?= e($stat['label']) ?>
                    </p>

                    <p class="mt-3 truncate text-xl font-bold tabular-nums <?= $index === 0 ? 'text-[#34989D]' : 'text-[#202525]' ?>"
                        title="<?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>">

                        <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>

                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <div class="mt-3 border border-[#D7DEDF] bg-[#FFFFFF]">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

            <div class="min-w-0">

                <h3 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                    Membros da Aliança
                </h3>

                <p class="mt-1 text-xs text-[#6E7576]">
                    Personagens e seus respectivos cargos
                </p>

            </div>

            <div class="flex items-center gap-2 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2">

                <span class="text-xs font-medium text-[#34989D]">
                    Total de Resets:
                </span>

                <span class="text-xs font-bold tabular-nums text-[#202525]">
                    <?= e(number_format((float) $profile->TotalResets, 0, ',', '.')) ?>
                </span>

            </div>

        </div>

        <div class="hidden sm:block">

            <table class="w-full table-fixed border-collapse text-left">

                <thead class="border-b border-[#D7DEDF] bg-[#EFF3F3]">

                    <tr>

                        <th class="w-[36%] px-4 py-3 text-xs font-bold uppercase tracking-wide text-[#34989D]">
                            Personagem
                        </th>

                        <th class="w-[28%] px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#6E7576]">
                            Cargo
                        </th>

                        <th class="w-[16%] px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#6E7576]">
                            Level
                        </th>

                        <th class="w-[20%] px-4 py-3 text-right text-xs font-bold uppercase tracking-wide text-[#6E7576]">
                            Resets
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#DEE5E6]">

                    <?php foreach ($profile->members as $member): ?>

                        <?php
                        $isMaster = $member->G_Status >= 128;
                        $isAssistant = !$isMaster && $member->G_Status >= 64;
                        ?>

                        <tr class="group transition-colors hover:bg-[#FFFFFF]">

                            <td class="px-4 py-3">

                                <div class="flex min-w-0 flex-col gap-1">

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'char',
                                        'name' => $member->Name
                                    ])) ?>"
                                        class="w-fit max-w-full truncate text-xs font-bold transition-colors <?= $isMaster
                                            ? 'text-[#34989D] hover:text-[#202525]'
                                            : 'text-[#E8EBEB] hover:text-[#34989D]' ?>"
                                        title="<?= e($member->Name) ?>">

                                        <?= e($member->Name) ?>

                                    </a>

                                    <span class="text-xs font-medium text-[#7D8485]">
                                        <?= e(config('character.classes')[$member->Class]['short_name']) ?>
                                    </span>

                                </div>

                            </td>

                            <td class="px-3 py-3 text-center">

                                <?php if ($isMaster): ?>

                                    <span class="inline-flex max-w-full items-center justify-center border border-[#D4DCDD] bg-[#EFF4F5] px-2 py-1.5 text-xs font-bold text-[#34989D]">
                                        Guild Master
                                    </span>

                                <?php elseif ($isAssistant): ?>

                                    <span class="inline-flex max-w-full items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-2 py-1.5 text-xs font-semibold text-[#313636]">
                                        Assistente
                                    </span>

                                <?php else: ?>

                                    <span class="text-xs font-medium text-[#6E7576]">
                                        Membro
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td class="px-3 py-3 text-center">

                                <span class="text-xs font-semibold tabular-nums text-[#313636]">
                                    <?= e(number_format((float) $member->cLevel, 0, ',', '.')) ?>
                                </span>

                            </td>

                            <td class="px-4 py-3 text-right">

                                <span class="text-xs font-bold tabular-nums text-[#202525]">
                                    <?= e(number_format((float) $member->Resets, 0, ',', '.')) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <div class="divide-y divide-[#DEE5E6] sm:hidden">

            <?php foreach ($profile->members as $member): ?>

                <?php
                $isMaster = $member->G_Status >= 128;
                $isAssistant = !$isMaster && $member->G_Status >= 64;
                ?>

                <div class="min-w-0 p-3">

                    <div class="flex min-w-0 flex-wrap items-start justify-between gap-3">

                        <div class="min-w-0 flex-1">

                            <a href="<?= e(to('profile.show', [
                                'type' => 'char',
                                'name' => $member->Name
                            ])) ?>"
                                class="block w-fit max-w-full truncate text-sm font-bold transition-colors <?= $isMaster
                                    ? 'text-[#34989D] hover:text-[#202525]'
                                    : 'text-[#202525] hover:text-[#34989D]' ?>"
                                title="<?= e($member->Name) ?>">

                                <?= e($member->Name) ?>

                            </a>

                            <p class="mt-1 text-xs text-[#6E7576]">
                                <?= e(config('character.classes')[$member->Class]['short_name']) ?>
                            </p>

                        </div>

                        <?php if ($isMaster): ?>

                            <span class="shrink-0 border border-[#D4DCDD] bg-[#EFF4F5] px-2 py-1.5 text-xs font-bold text-[#34989D]">
                                Guild Master
                            </span>

                        <?php elseif ($isAssistant): ?>

                            <span class="shrink-0 border border-[#D7DEDF] bg-[#FFFFFF] px-2 py-1.5 text-xs font-semibold text-[#313636]">
                                Assistente
                            </span>

                        <?php else: ?>

                            <span class="shrink-0 border border-[#DEE5E6] bg-[#EFF3F3] px-2 py-1.5 text-xs font-medium text-[#6E7576]">
                                Membro
                            </span>

                        <?php endif; ?>

                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-2">

                            <p class="text-xs font-medium text-[#6E7576]">
                                Level
                            </p>

                            <p class="mt-1 truncate text-sm font-bold tabular-nums text-[#202525]">
                                <?= e(number_format((float) $member->cLevel, 0, ',', '.')) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-2">

                            <p class="text-xs font-medium text-[#6E7576]">
                                Resets
                            </p>

                            <p class="mt-1 truncate text-sm font-bold tabular-nums text-[#34989D]">
                                <?= e(number_format((float) $member->Resets, 0, ',', '.')) ?>
                            </p>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

            <p class="text-xs text-[#6E7576]">
                Total de membros:
                <span class="font-bold tabular-nums text-[#34989D]">
                    <?= e(number_format((float) $profile->TotalMembers, 0, ',', '.')) ?>
                </span>
            </p>

            <span class="text-xs text-[#7D8485]">
                <?= e(config('app.server.name')) ?>
            </span>

        </div>

    </div>

</section>
