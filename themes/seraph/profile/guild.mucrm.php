
<?php
$guildStats = [
    ['label' => 'Score da Guild', 'value' => $profile->G_Score],
    ['label' => 'Membros', 'value' => $profile->TotalMembers],
    ['label' => 'Total de Resets', 'value' => $profile->TotalResets],
];
?>

<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="border border-[#263244] bg-[#161D28] px-4 py-3">

        <?= view('_components.web.title', ['title' => $profile->G_Name]) ?>

        <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
            Perfil e informações da Guild
        </p>

    </div>

    <div class="mt-3 border border-[#263244] bg-[#121821]">

        <div class="flex flex-col items-center gap-4 p-4 sm:flex-row sm:gap-5 sm:p-5">

            <div class="flex size-32 shrink-0 items-center justify-center border border-[#335069] bg-[#161D28] p-2">

                <?= mark($profile->G_Mark, 112) ?>

            </div>

            <div class="min-w-0 flex-1 text-center sm:text-left">

                <p class="mb-2 text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                    Guild
                </p>

                <h2 class="break-words text-xl font-bold leading-tight text-[#E8EEF6] sm:text-2xl">
                    <?= e($profile->G_Name) ?>
                </h2>

                <div class="mt-4 inline-flex max-w-full flex-wrap items-center justify-center gap-2 border border-[#335069] bg-[#0E2A36] px-3 py-2 sm:justify-start">

                    <span class="shrink-0 text-xs font-medium text-[#8A97AA]">
                        Guild Master
                    </span>

                    <a href="<?= e(to('profile.show', [
                        'type' => 'char',
                        'name' => $profile->G_Master
                    ])) ?>"
                        class="min-w-0 truncate text-xs font-bold text-[#38D3F2] transition-colors hover:text-[#E8EEF6]">

                        <?= e($profile->G_Master) ?>

                    </a>

                </div>

            </div>

        </div>

        <div class="grid grid-cols-2 gap-2 border-t border-[#263244] p-3 sm:grid-cols-3 sm:p-4">

            <?php foreach ($guildStats as $index => $stat): ?>

                <div class="group min-w-0 border p-3 transition-colors sm:p-4 <?= $index === 0
                    ? 'border-[#335069] bg-[#0E2A36] hover:border-[#38D3F2]'
                    : 'border-[#202B3A] bg-[#19212D] hover:border-[#38D3F2] hover:bg-[#121821]' ?>">

                    <p class="truncate text-xs font-semibold uppercase tracking-wide <?= $index === 0 ? 'text-[#38D3F2]' : 'text-[#8A97AA]' ?>"
                        title="<?= e($stat['label']) ?>">
                        <?= e($stat['label']) ?>
                    </p>

                    <p class="mt-3 truncate text-xl font-bold tabular-nums <?= $index === 0 ? 'text-[#38D3F2]' : 'text-[#E8EEF6]' ?>"
                        title="<?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>">

                        <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>

                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

    <div class="mt-3 border border-[#263244] bg-[#121821]">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#263244] bg-[#161D28] px-4 py-3">

            <div class="min-w-0">

                <h3 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                    Membros da Aliança
                </h3>

                <p class="mt-1 text-xs text-[#8A97AA]">
                    Personagens e seus respectivos cargos
                </p>

            </div>

            <div class="flex items-center gap-2 border border-[#335069] bg-[#0E2A36] px-3 py-2">

                <span class="text-xs font-medium text-[#38D3F2]">
                    Total de Resets:
                </span>

                <span class="text-xs font-bold tabular-nums text-[#E8EEF6]">
                    <?= e(number_format((float) $profile->TotalResets, 0, ',', '.')) ?>
                </span>

            </div>

        </div>

        <div class="hidden sm:block">

            <table class="w-full table-fixed border-collapse text-left">

                <thead class="border-b border-[#263244] bg-[#19212D]">

                    <tr>

                        <th class="w-[36%] px-4 py-3 text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                            Personagem
                        </th>

                        <th class="w-[28%] px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#8A97AA]">
                            Cargo
                        </th>

                        <th class="w-[16%] px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#8A97AA]">
                            Level
                        </th>

                        <th class="w-[20%] px-4 py-3 text-right text-xs font-bold uppercase tracking-wide text-[#8A97AA]">
                            Resets
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#202B3A]">

                    <?php foreach ($profile->members as $member): ?>

                        <?php
                        $isMaster = $member->G_Status >= 128;
                        $isAssistant = !$isMaster && $member->G_Status >= 64;
                        ?>

                        <tr class="group transition-colors hover:bg-[#121821]">

                            <td class="px-4 py-3">

                                <div class="flex min-w-0 flex-col gap-1">

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'char',
                                        'name' => $member->Name
                                    ])) ?>"
                                        class="w-fit max-w-full truncate text-xs font-bold transition-colors <?= $isMaster
                                            ? 'text-[#38D3F2] hover:text-[#E8EEF6]'
                                            : 'text-[#EDEAE6] hover:text-[#38D3F2]' ?>"
                                        title="<?= e($member->Name) ?>">

                                        <?= e($member->Name) ?>

                                    </a>

                                    <span class="text-xs font-medium text-[#7F8C9F]">
                                        <?= e(config('character.classes')[$member->Class]['short_name']) ?>
                                    </span>

                                </div>

                            </td>

                            <td class="px-3 py-3 text-center">

                                <?php if ($isMaster): ?>

                                    <span class="inline-flex max-w-full items-center justify-center border border-[#335069] bg-[#0E2A36] px-2 py-1.5 text-xs font-bold text-[#38D3F2]">
                                        Guild Master
                                    </span>

                                <?php elseif ($isAssistant): ?>

                                    <span class="inline-flex max-w-full items-center justify-center border border-[#263244] bg-[#121821] px-2 py-1.5 text-xs font-semibold text-[#C9D3E0]">
                                        Assistente
                                    </span>

                                <?php else: ?>

                                    <span class="text-xs font-medium text-[#8A97AA]">
                                        Membro
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td class="px-3 py-3 text-center">

                                <span class="text-xs font-semibold tabular-nums text-[#C9D3E0]">
                                    <?= e(number_format((float) $member->cLevel, 0, ',', '.')) ?>
                                </span>

                            </td>

                            <td class="px-4 py-3 text-right">

                                <span class="text-xs font-bold tabular-nums text-[#E8EEF6]">
                                    <?= e(number_format((float) $member->Resets, 0, ',', '.')) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <div class="divide-y divide-[#202B3A] sm:hidden">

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
                                    ? 'text-[#38D3F2] hover:text-[#E8EEF6]'
                                    : 'text-[#E8EEF6] hover:text-[#38D3F2]' ?>"
                                title="<?= e($member->Name) ?>">

                                <?= e($member->Name) ?>

                            </a>

                            <p class="mt-1 text-xs text-[#8A97AA]">
                                <?= e(config('character.classes')[$member->Class]['short_name']) ?>
                            </p>

                        </div>

                        <?php if ($isMaster): ?>

                            <span class="shrink-0 border border-[#335069] bg-[#0E2A36] px-2 py-1.5 text-xs font-bold text-[#38D3F2]">
                                Guild Master
                            </span>

                        <?php elseif ($isAssistant): ?>

                            <span class="shrink-0 border border-[#263244] bg-[#121821] px-2 py-1.5 text-xs font-semibold text-[#C9D3E0]">
                                Assistente
                            </span>

                        <?php else: ?>

                            <span class="shrink-0 border border-[#202B3A] bg-[#19212D] px-2 py-1.5 text-xs font-medium text-[#8A97AA]">
                                Membro
                            </span>

                        <?php endif; ?>

                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">

                        <div class="min-w-0 border border-[#202B3A] bg-[#19212D] px-3 py-2">

                            <p class="text-xs font-medium text-[#8A97AA]">
                                Level
                            </p>

                            <p class="mt-1 truncate text-sm font-bold tabular-nums text-[#E8EEF6]">
                                <?= e(number_format((float) $member->cLevel, 0, ',', '.')) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#202B3A] bg-[#19212D] px-3 py-2">

                            <p class="text-xs font-medium text-[#8A97AA]">
                                Resets
                            </p>

                            <p class="mt-1 truncate text-sm font-bold tabular-nums text-[#38D3F2]">
                                <?= e(number_format((float) $member->Resets, 0, ',', '.')) ?>
                            </p>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#263244] bg-[#161D28] px-4 py-3">

            <p class="text-xs text-[#8A97AA]">
                Total de membros:
                <span class="font-bold tabular-nums text-[#38D3F2]">
                    <?= e(number_format((float) $profile->TotalMembers, 0, ',', '.')) ?>
                </span>
            </p>

            <span class="text-xs text-[#7F8C9F]">
                <?= e(config('app.server.name')) ?>
            </span>

        </div>

    </div>

</section>
