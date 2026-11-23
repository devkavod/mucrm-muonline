<?php
$columns = config('user.character.columns_profile');
$stats   = [
    'Level'        => $profile->cLevel,
    'Resets'       => $profile->{$columns['resets']},
    'Diário'       => $profile->{$columns['resets_daily']},
    'Semanal'      => $profile->{$columns['resets_weekly']},
    'Mensal'       => $profile->{$columns['resets_monthly']},
    'Master Reset' => $profile->{$columns['mresets']},
];
$attributes = ['Força' => $profile->Strength, 'Agilidade' => $profile->Dexterity, 'Vitalidade' => $profile->Vitality, 'Energia' => $profile->Energy];

if (in_array((int) $profile->Class, [64, 66], true)) {
    $attributes['Comando'] = $profile->Leadership;
}

/* Medalhas e troféus: colunas da tabela Character definidas em user.character.columns_profile (medal_gold, trophy_bronze...). */
$tiers = [
    'gold'   => ['label' => 'Gold', 'text' => 'text-amber-400', 'box' => 'border-amber-400/30 from-amber-400/15'],
    'silver' => ['label' => 'Prata', 'text' => 'text-zinc-200', 'box' => 'border-zinc-200/20 from-zinc-200/10'],
    'bronze' => ['label' => 'Bronze', 'text' => 'text-orange-400', 'box' => 'border-orange-400/30 from-orange-400/10'],
];
$sectionTitle = 'mb-3 font-serif text-sm font-bold uppercase tracking-wide text-bronze-100';
$card         = 'rounded-sm border border-zinc-800/60 bg-card p-3';
?>
<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
    <div class="relative h-44 overflow-hidden bg-zinc-950 sm:h-60">
        <div class="absolute inset-0 bg-hero bg-cover bg-center opacity-30"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent"></div>
    </div>

    <div class="relative -mt-14 flex flex-col items-center gap-4 px-6 text-center sm:flex-row sm:items-end sm:text-left">
        <img src="<?= e(avatar($profile->Avatar)) ?>" alt="<?= e($profile->Name) ?>" class="h-28 w-28 shrink-0 rounded-sm bg-zinc-900 object-cover ring-2 ring-bronze-500/50" />
        <div class="min-w-0 flex-1 pb-1">
            <h1 class="truncate font-serif text-3xl font-bold text-white"><?= e($profile->Name) ?></h1>
            <div class="mt-1 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs text-zinc-400 sm:justify-start">
                <span class="font-semibold uppercase tracking-wide text-bronze-300"><?= e(config('character.classes')[$profile->Class]['name']) ?></span>
                <span class="inline-flex items-center gap-1"><i data-lucide="map-pin" class="h-3.5 w-3.5"></i><?= e(config('map')[$profile->MapNumber]['name']) ?> <span class="font-mono text-zinc-500">[<?= e($profile->MapPosX) ?>x<?= e($profile->MapPosY) ?>]</span></span>
                <?php if (!is_null($profile->G_Name)): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $profile->G_Name])) ?>" class="inline-flex items-center gap-1.5 font-medium text-zinc-200 transition-colors hover:text-brand-400"><?= mark($profile->G_Mark, 16) ?><?= e($profile->G_Name) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="space-y-6 p-6">
        <div class="grid grid-cols-1 gap-2 lg:grid-cols-2">
            <?php foreach (['medal' => ['Medalhas', 'medal'], 'trophy' => ['Troféus', 'trophy']] as $group => [$groupTitle, $groupIcon]): ?>
                <section class="<?= e($card) ?>">
                    <h2 class="<?= e($sectionTitle) ?>"><?= e($groupTitle) ?></h2>
                    <div class="grid grid-cols-3 gap-2">
                        <?php foreach ($tiers as $tier => $style): ?>
                            <div class="flex flex-col items-center gap-1 rounded-sm border bg-gradient-to-b to-transparent py-4 <?= e($style['box']) ?>">
                                <i data-lucide="<?= e($groupIcon) ?>" class="h-8 w-8 <?= e($style['text']) ?>"></i>
                                <?php $awardColumn = $columns[$group . '_' . $tier] ?? null; ?>
                                <strong class="font-serif text-2xl font-bold leading-none text-white"><?= e(number_format((float) ($awardColumn ? ($profile->{$awardColumn} ?? 0) : 0), 0, ',', '.')) ?></strong>
                                <span class="text-[10px] font-semibold uppercase tracking-wider <?= e($style['text']) ?>"><?= e($style['label']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Estatísticas de Reset e Nível</h2>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                <?php foreach ($stats as $label => $value): ?>
                    <div class="<?= e($card) ?>">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500"><?= e($label) ?></p>
                        <p class="mt-1 font-serif text-xl font-bold text-white"><?= e(number_format((float) $value, 0, ',', '.')) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Pontos de Atributos</h2>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                <?php foreach ($attributes as $label => $value): ?>
                    <div class="<?= e($card) ?>">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500"><?= e($label) ?></p>
                        <p class="mt-1 font-serif text-xl font-bold text-white"><?= e(number_format((float) $value, 0, ',', '.')) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <?= view('profile.equipment', ['equipment' => $equipment ?? []]) ?>
    </div>
</div>
