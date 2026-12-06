<?php
$fmt = static fn ($value): string => number_format((float) $value, 0, ',', '.');

$characterStats = [
    ['label' => 'Level', 'value' => $profile->cLevel],
    ['label' => 'Resets', 'value' => $profile->{config('user.character.columns_profile.resets')}],
    ['label' => 'Resets Diário', 'value' => $profile->{config('user.character.columns_profile.resets_daily')}],
    ['label' => 'Resets Semanal', 'value' => $profile->{config('user.character.columns_profile.resets_weekly')}],
    ['label' => 'Resets Mensal', 'value' => $profile->{config('user.character.columns_profile.resets_monthly')}],
    ['label' => 'Master Reset', 'value' => $profile->{config('user.character.columns_profile.mresets')}],
];

$characterAttributes = [
    ['label' => 'Força', 'value' => $profile->Strength],
    ['label' => 'Agilidade', 'value' => $profile->Dexterity],
    ['label' => 'Vitalidade', 'value' => $profile->Vitality],
    ['label' => 'Energia', 'value' => $profile->Energy],
];

if ($profile->Class == 64 || $profile->Class == 65) {
    $characterAttributes[] = ['label' => 'Comando', 'value' => $profile->Leadership];
}
?>

<section class="min-w-0">

    <?= view('_components.web.title', ['title' => $profile->Name]) ?>

    <p class="tc-page-desc">Perfil e estatísticas do personagem</p>

    <!-- Dados principais -->
    <div class="tc-profile">

        <img src="<?= e(avatar($profile->Avatar)) ?>" alt="<?= e($profile->Name) ?>" class="tc-profile__img" width="110" height="103" />

        <ul class="list tc-profile__list">
            <li>&raquo; Personagem: <span><?= e($profile->Name) ?></span></li>
            <li>&raquo; Classe: <span><?= e(config('character.classes')[$profile->Class]['name']) ?></span></li>
            <li>&raquo; Guild:
                <?php if (!is_null($profile->G_Name)): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $profile->G_Name])) ?>" class="tc-profile__guild">
                        <span class="tc-profile__mark"><?= mark($profile->G_Mark, 14) ?></span><?= e($profile->G_Name) ?>
                    </a>
                <?php else: ?>
                    <b class="tc-muted">Sem guild</b>
                <?php endif; ?>
            </li>
            <li>&raquo; Localização: <span><?= e(config('map')[$profile->MapNumber]['name']) ?> (<?= e($profile->MapPosX) ?> x <?= e($profile->MapPosY) ?>)</span></li>
        </ul>

    </div>

    <!-- Estatísticas -->
    <div class="header tc-section-head">Estatísticas do Personagem</div>
    <ul class="list tc-cols">
        <?php foreach ($characterStats as $stat): ?>
            <li>&raquo; <?= e($stat['label']) ?>: <span><?= e($fmt($stat['value'])) ?></span></li>
        <?php endforeach; ?>
    </ul>

    <!-- Atributos -->
    <div class="header tc-section-head">Pontos de Atributos</div>
    <ul class="list tc-cols">
        <?php foreach ($characterAttributes as $attribute): ?>
            <li>&raquo; <?= e($attribute['label']) ?>: <span><?= e($fmt($attribute['value'])) ?></span></li>
        <?php endforeach; ?>
    </ul>

    <?= view('profile.equipment', ['equipment' => $equipment ?? []]) ?>

</section>
