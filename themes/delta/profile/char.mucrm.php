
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

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4">

        <?= view('_components.web.title', ['title' => $profile->Name]) ?>

        <p class="mt-2 text-xs text-[#969398]">
            Perfil e estatísticas do personagem
        </p>

    </div>

    <div class="border-b border-white/10 bg-[#191A1E] p-5 sm:p-6">

        <div class="flex flex-col items-center gap-6 sm:flex-row sm:items-center">

            <div class="relative shrink-0">

                <div class="flex size-28 items-center justify-center rounded-full border-2 border-[#9B774E] bg-[#101114] p-1.5 sm:size-32">

                    <div class="flex size-full items-center justify-center overflow-hidden rounded-full bg-[#22201E]">

                        <img src="<?= e(avatar($profile->Avatar)) ?>"
                            alt="<?= e($profile->Name) ?>"
                            class="size-full object-contain" />

                    </div>

                </div>

            </div>

            <div class="min-w-0 flex-1 text-center sm:text-left">

                <p class="mb-2 text-xs font-bold uppercase tracking-wider text-[#C6A078]">
                    Personagem
                </p>

                <h2 class="break-words text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    <?= e($profile->Name) ?>
                </h2>

                <p class="mt-2 text-sm font-medium text-[#B9B2AC]">
                    <?= e(config('character.classes')[$profile->Class]['name']) ?>
                </p>

                <?php if (!is_null($profile->G_Name)): ?>

                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $profile->G_Name])) ?>"
                        class="mt-4 inline-flex max-w-full items-center gap-2 rounded-md border border-[#6F573C] bg-[#2B251F] px-3 py-2 text-xs font-semibold text-[#DAB58A] transition-colors hover:border-[#C49B6B] hover:text-white">

                        <span class="flex size-5 shrink-0 items-center justify-center">
                            <?= mark($profile->G_Mark, 20) ?>
                        </span>

                        <span class="truncate">
                            <?= e($profile->G_Name) ?>
                        </span>

                    </a>

                <?php else: ?>

                    <p class="mt-3 text-xs text-[#8F8A8F]">
                        Sem guild
                    </p>

                <?php endif; ?>

            </div>

            <div class="w-full shrink-0 border-t border-white/10 pt-4 sm:w-auto sm:min-w-40 sm:border-l sm:border-t-0 sm:py-2 sm:pl-5">

                <p class="text-xs font-semibold uppercase tracking-wider text-[#A8A1A0]">
                    Localização
                </p>

                <p class="mt-2 text-sm font-bold text-[#F0EAE2]">
                    <?= e(config('map')[$profile->MapNumber]['name']) ?>
                </p>

                <p class="mt-1 font-mono text-xs tabular-nums text-[#B99A76]">
                    <?= e($profile->MapPosX) ?> x <?= e($profile->MapPosY) ?>
                </p>

            </div>

        </div>

    </div>

    <div class="space-y-7 p-4 sm:p-6">

        <section>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h3 class="text-sm font-bold text-[#F0ECE7]">
                        Estatísticas do personagem
                    </h3>

                    <p class="mt-1 text-xs text-[#918D91]">
                        Nível e progresso de resets
                    </p>
                </div>

                <span class="text-xs font-semibold uppercase tracking-wider text-[#B99A76]">
                    Progressão
                </span>

            </div>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">

                <?php foreach ($characterStats as $index => $stat): ?>

                    <div class="group min-w-0 rounded-lg border p-4 transition-colors
                        <?= $index === 1
                            ? 'border-[#71583C] bg-[#29241F] hover:border-[#B38A58]'
                            : 'border-white/10 bg-[#1C1D21] hover:border-[#786044] hover:bg-[#222327]' ?>">

                        <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                            <?= e($stat['label']) ?>
                        </p>

                        <p class="mt-3 truncate text-xl font-bold tabular-nums tracking-tight
                            <?= $index === 1 ? 'text-[#E4BB88]' : 'text-[#F1ECE6]' ?>">

                            <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>

                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

        <section>

            <div class="mb-4 border-t border-white/10 pt-6">

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Pontos de atributos
                </h3>

                <p class="mt-1 text-xs text-[#918D91]">
                    Distribuição dos atributos do personagem
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                <?php foreach ($characterAttributes as $attribute): ?>

                    <div class="group min-w-0 rounded-lg border border-white/10 bg-[#1C1D21] p-4 transition-colors hover:border-[#786044] hover:bg-[#222327]">

                        <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                            <?= e($attribute['label']) ?>
                        </p>

                        <p class="mt-3 truncate text-lg font-bold tabular-nums tracking-tight text-[#F1ECE6]">
                            <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if ($profile->Class == 64 || $profile->Class == 65): ?>

                <div class="mt-2 flex flex-wrap items-center justify-between gap-4 rounded-lg border border-[#71583C] bg-[#29241F] px-5 py-4">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-wider text-[#D4AC7B]">
                            Autoridade Real
                        </p>

                        <p class="mt-1 text-xs text-[#A69B91]">
                            Comando do Dark Lord
                        </p>

                    </div>

                    <p class="text-xl font-bold tabular-nums tracking-tight text-[#E8C397]">
                        <?= e(number_format((float) $profile->Leadership, 0, ',', '.')) ?>
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </div>

</section>
