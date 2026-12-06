<?php
$fmt = static fn ($value): string => number_format((float) $value, 0, ',', '.');

$rank = static function ($status): string {
    if ($status >= 128) {
        return 'Guild Master';
    }

    if ($status >= 64) {
        return 'Assistente';
    }

    if ($status >= 32) {
        return 'Battle Master';
    }

    return 'Membro';
};
?>

<section class="min-w-0">

    <?= view('_components.web.title', ['title' => $profile->G_Name]) ?>

    <p class="tc-page-desc">Perfil e informações da Guild</p>

    <!-- Dados principais -->
    <div class="tc-profile">

        <span class="tc-profile__img tc-profile__img--mark"><?= mark($profile->G_Mark, 96) ?></span>

        <ul class="list tc-profile__list">
            <li>&raquo; Guild: <span><?= e($profile->G_Name) ?></span></li>
            <li>&raquo; Guild Master: <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $profile->G_Master])) ?>"><b><?= e($profile->G_Master) ?></b></a></li>
            <li>&raquo; Score da Guild: <span><?= e($fmt($profile->G_Score)) ?></span></li>
            <li>&raquo; Membros: <span><?= e($fmt($profile->TotalMembers)) ?></span></li>
            <li>&raquo; Total de Resets: <span><?= e($fmt($profile->TotalResets)) ?></span></li>
        </ul>

    </div>

    <!-- Membros -->
    <div class="header tc-section-head">Membros da Guild</div>

    <table class="tc-table">
        <thead>
            <tr>
                <th>Personagem</th>
                <th>Classe</th>
                <th>Cargo</th>
                <th class="text-right">Level</th>
                <th class="text-right">Resets</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($profile->members as $member): ?>
                <tr>
                    <td><a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $member->Name])) ?>"><b><?= e($member->Name) ?></b></a></td>
                    <td><?= e(config('character.classes')[$member->Class]['short_name']) ?></td>
                    <td class="<?= $member->G_Status >= 128 ? 'tc-accent' : '' ?>"><?= e($rank($member->G_Status)) ?></td>
                    <td class="text-right"><?= e($fmt($member->cLevel)) ?></td>
                    <td class="text-right"><?= e($fmt($member->Resets)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="tc-table-foot">&raquo; Total de membros: <b class="colr"><?= e($fmt($profile->TotalMembers)) ?></b></p>

</section>
