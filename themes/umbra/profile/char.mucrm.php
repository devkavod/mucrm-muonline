
<?php
$characterStats = [
    [
        'label' => 'Level',
        'value' => $profile->cLevel,
    ],
    [
        'label' => 'Resets',
        'value' => $profile->{config('user.character.columns_profile.resets')},
    ],
    [
        'label' => 'Diário',
        'value' => $profile->{config('user.character.columns_profile.resets_daily')},
    ],
    [
        'label' => 'Semanal',
        'value' => $profile->{config('user.character.columns_profile.resets_weekly')},
    ],
    [
        'label' => 'Mensal',
        'value' => $profile->{config('user.character.columns_profile.resets_monthly')},
    ],
    [
        'label' => 'Master Reset',
        'value' => $profile->{config('user.character.columns_profile.mresets')},
    ],
];

$characterAttributes = [
    ['label' => 'Força', 'value' => $profile->Strength],
    ['label' => 'Agilidade', 'value' => $profile->Dexterity],
    ['label' => 'Vitalidade', 'value' => $profile->Vitality],
    ['label' => 'Energia', 'value' => $profile->Energy],
];
?>

<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', ['title' => $profile->Name]) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Perfil e estatísticas do personagem
        </p>

    </div>

    <div class="mt-3 border border-[#361e4c] bg-[#1a0e25]">

        <div class="flex flex-col items-center gap-4 p-4 sm:flex-row sm:items-center sm:gap-5 sm:p-5">

            <div class="flex size-28 shrink-0 items-center justify-center border border-[#4e2676] bg-[#20112D] p-1.5 sm:size-32">

                <div class="flex size-full items-center justify-center overflow-hidden border border-[#2E1940] bg-[#241432]">

                    <img
                        src="<?= e(avatar($profile->Avatar)) ?>"
                        alt="<?= e($profile->Name) ?>"
                        class="size-full object-contain" />

                </div>

            </div>

            <div class="min-w-0 flex-1 text-center sm:text-left">

                <p class="mb-2 text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                    Personagem
                </p>

                <h2 class="break-words text-xl font-bold leading-tight text-[#EFE7F7] sm:text-2xl">
                    <?= e($profile->Name) ?>
                </h2>

                <p class="mt-2 text-sm font-medium text-[#D5C3E6]">
                    <?= e(config('character.classes')[$profile->Class]['name']) ?>
                </p>

                <?php if (!is_null($profile->G_Name)): ?>

                    <a href="<?= e(to('profile.show', [
                        'type' => 'guild',
                        'name' => $profile->G_Name
                    ])) ?>"
                        class="mt-4 inline-flex max-w-full items-center gap-2 border border-[#4e2676] bg-[#200B39] px-3 py-2 text-xs font-semibold text-[#873BEF] transition-colors hover:border-[#873BEF] hover:bg-[#873BEF] hover:text-white">

                        <span class="flex size-5 shrink-0 items-center justify-center">
                            <?= mark($profile->G_Mark, 20) ?>
                        </span>

                        <span class="min-w-0 truncate">
                            <?= e($profile->G_Name) ?>
                        </span>

                    </a>

                <?php else: ?>

                    <p class="mt-3 text-xs text-[#9177A7]">
                        Sem guild
                    </p>

                <?php endif; ?>

            </div>

            <div class="w-full min-w-0 border-t border-[#2E1940] pt-4 sm:w-auto sm:min-w-36 sm:border-l sm:border-t-0 sm:py-2 sm:pl-5">

                <p class="text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                    Localização
                </p>

                <p class="mt-2 break-words text-sm font-bold text-[#EFE7F7]">
                    <?= e(config('map')[$profile->MapNumber]['name']) ?>
                </p>

                <p class="mt-1 font-mono text-xs font-medium tabular-nums text-[#873BEF]">
                    <?= e($profile->MapPosX) ?> x <?= e($profile->MapPosY) ?>
                </p>

            </div>

        </div>

    </div>

    <div class="mt-3 space-y-3">

        <section class="min-w-0 border border-[#361e4c] bg-[#1a0e25]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                <div class="min-w-0">

                    <h3 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                        Estatísticas do personagem
                    </h3>

                    <p class="mt-1 text-xs text-[#9C82B2]">
                        Nível e progresso de resets
                    </p>

                </div>

                <span class="border border-[#4e2676] bg-[#200B39] px-3 py-1.5 text-xs font-semibold text-[#873BEF]">
                    Progressão
                </span>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:grid-cols-3 sm:p-4">

                <?php foreach ($characterStats as $index => $stat): ?>

                    <div class="group min-w-0 border p-3 transition-colors sm:p-4 <?= $index === 1
                        ? 'border-[#4e2676] bg-[#200B39] hover:border-[#873BEF]'
                        : 'border-[#2E1940] bg-[#241432] hover:border-[#873BEF] hover:bg-[#1a0e25]' ?>">

                        <p class="truncate text-xs font-semibold uppercase tracking-wide <?= $index === 1 ? 'text-[#873BEF]' : 'text-[#9C82B2]' ?>"
                            title="<?= e($stat['label']) ?>">
                            <?= e($stat['label']) ?>
                        </p>

                        <p class="mt-3 truncate text-xl font-bold tabular-nums <?= $index === 1 ? 'text-[#873BEF]' : 'text-[#EFE7F7]' ?>"
                            title="<?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>">

                            <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>

                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

        <section class="min-w-0 border border-[#361e4c] bg-[#1a0e25]">

            <div class="border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                <h3 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                    Pontos de atributos
                </h3>

                <p class="mt-1 text-xs text-[#9C82B2]">
                    Distribuição dos atributos do personagem
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:grid-cols-4 sm:p-4">

                <?php foreach ($characterAttributes as $attribute): ?>

                    <div class="group min-w-0 border border-[#2E1940] bg-[#241432] p-3 transition-colors hover:border-[#873BEF] hover:bg-[#1a0e25] sm:p-4">

                        <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#9C82B2]"
                            title="<?= e($attribute['label']) ?>">
                            <?= e($attribute['label']) ?>
                        </p>

                        <p class="mt-3 truncate text-lg font-bold tabular-nums text-[#EFE7F7]"
                            title="<?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>">

                            <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>

                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if ($profile->Class == 64 || $profile->Class == 65): ?>

                <div class="mx-3 mb-3 flex flex-wrap items-center justify-between gap-3 border border-[#4e2676] bg-[#200B39] px-4 py-3 sm:mx-4 sm:mb-4">

                    <div class="min-w-0">

                        <p class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                            Autoridade Real
                        </p>

                        <p class="mt-1 text-xs text-[#9C82B2]">
                            Comando do Dark Lord
                        </p>

                    </div>

                    <p class="min-w-0 break-all text-xl font-bold tabular-nums text-[#EFE7F7]">
                        <?= e(number_format((float) $profile->Leadership, 0, ',', '.')) ?>
                    </p>

                </div>

            <?php endif; ?>

        </section>

        <?= view('profile.equipment', ['equipment' => $equipment ?? []]) ?>

    </div>

</section>
