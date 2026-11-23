<?php
/* ProfileChar.vue — perfil público do personagem. Variáveis do handler: $profile, $canEdit. */
require_once base_path('themes/muvoke/_helpers.php');

$columns    = (array) (config('user.character.columns_profile') ?: []);
$classId    = $profile->Class ?? null;
$leadership = in_array((int) $classId, [64, 65], true);
$image      = theme_src('images/banner.jpg');

$value = static function (?string $column) use ($profile) {
    return $column && isset($profile->{$column}) ? $profile->{$column} : null;
};

$stats = array_filter([
    ['Level', $profile->cLevel ?? null],
    ['Resets', $value($columns['resets'] ?? null)],
    ['Diário', $value($columns['resets_daily'] ?? null)],
    ['Semanal', $value($columns['resets_weekly'] ?? null)],
    ['Mensal', $value($columns['resets_monthly'] ?? null)],
    ['Master reset', $value($columns['mresets'] ?? null)],
], static fn($row) => $row[1] !== null);

$points = array_filter([
    ['Força', $profile->Strength ?? null],
    ['Agilidade', $profile->Dexterity ?? null],
    ['Vitalidade', $profile->Vitality ?? null],
    ['Energia', $profile->Energy ?? null],
    $leadership ? ['Comando', $profile->Leadership ?? null] : null,
]);

$map = (string) config("map.{$profile->MapNumber}.name", '');
?>
<section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
    <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('<?= e($image) ?>')"></div>
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,10,9,0.97)_0%,rgba(11,10,9,0.8)_60%,rgba(11,10,9,0.5)_100%)]"></div>

    <div class="relative flex flex-col items-center gap-6 p-6 sm:p-10 md:flex-row">
        <img src="<?= e(avatar($profile->Avatar ?? null)) ?>" alt="" class="h-32 w-32 shrink-0 rounded-2xl border-2 border-blue-500/50 object-cover shadow-[0_0_40px_-10px_rgba(255,120,28,0.6)]" />
        <div class="min-w-0 text-center md:text-left">
            <p class="eyebrow"><?= e(muvoke_class_name($classId) ?: 'Personagem') ?></p>
            <h1 class="display mt-2 break-words text-4xl sm:text-5xl"><?= e($profile->Name ?? '') ?></h1>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-2 md:justify-start">
                <?php if (!empty($profile->G_Name)): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $profile->G_Name])) ?>" class="chip transition-colors hover:border-blue-500/50 hover:text-white">
                        <?= muvoke_mark($profile->G_Mark ?? null, 'h-4 w-4', 32) ?>
                        <?= e($profile->G_Name) ?>
                    </a>
                <?php endif; ?>
                <?php if ($map !== ''): ?>
                    <span class="chip"><?= e($map) ?> · <?= e($profile->MapPosX ?? '') ?> × <?= e($profile->MapPosY ?? '') ?></span>
                <?php endif; ?>
                <?php if (!empty($canEdit)): ?>
                    <a href="<?= e(to('user.character.profile', ['name' => $profile->Name])) ?>" class="chip-gold transition-colors hover:text-white">Gerenciar personagem</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="grid gap-5 lg:grid-cols-2">
    <div class="card overflow-hidden">
        <div class="card-head"><h2 class="card-title">Level e resets</h2></div>
        <div class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-3">
            <?php foreach ($stats as [$label, $stat]): ?>
                <div class="rounded-2xl border border-zinc-800 bg-black/25 px-4 py-3">
                    <p class="text-xs text-zinc-500"><?= e($label) ?></p>
                    <p class="mt-0.5 font-display text-2xl font-extrabold text-white"><?= e(muvoke_money($stat)) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-head"><h2 class="card-title">Atributos</h2></div>
        <div class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-3">
            <?php foreach ($points as [$label, $point]): ?>
                <div class="rounded-2xl border border-zinc-800 bg-black/25 px-4 py-3">
                    <p class="text-xs text-zinc-500"><?= e($label) ?></p>
                    <p class="mt-0.5 font-display text-2xl font-extrabold text-blue-400"><?= e(muvoke_money($point)) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= view('profile.equipment', ['equipment' => $equipment ?? []]) ?>
