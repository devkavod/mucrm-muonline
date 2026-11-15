<?php
/* Account/Character.vue — gerenciar personagem. Variáveis do handler: $character, $isGuildMaster. */
require_once base_path('themes/muvoke/_helpers.php');

$name       = $character->Name;
$className  = muvoke_class_name($character->Class);
$leadership = in_array((int) ($character->Class ?? $character->class ?? 0), [64, 65], true);
$map        = config('map')[$character->MapNumber]['name'] ?? null;
$previlegy  = fn(string $key): bool => (bool) config('user.character.previlegy.' . $key . '.active');

$stats = [
    ['Força', $character->Strength],
    ['Agilidade', $character->Dexterity],
    ['Vitalidade', $character->Vitality],
    ['Energia', $character->Energy],
];
if ($leadership) {
    $stats[] = ['Comando', $character->Leadership];
}

$lines = [];
foreach (['Resets' => 'resets', 'Master resets' => 'mresets', 'PK' => 'pk', 'Herói' => 'hero'] as $label => $key) {
    $column = config('user.character.columns_profile.' . $key);
    if ($column && isset($character->{$column})) {
        $lines[] = [$label, $character->{$column}];
    }
}

$links = array_values(array_filter([
    $previlegy('avatar') ? ['user.character.profile.avatar', 'Trocar avatar'] : null,
    $previlegy('nickname') ? ['user.character.profile.nickname', 'Alterar nickname'] : null,
    $previlegy('classe') ? ['user.character.profile.classe', 'Alterar classe'] : null,
    $previlegy('move') ? ['user.character.profile.move', 'Mover personagem'] : null,
]));
?>
<?= view('_components.web.page-start', [
    'title'       => $name,
    'description' => $className,
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
]) ?>
    <div class="grid gap-6 lg:grid-cols-[260px_1fr]">
        <div class="space-y-4">
            <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-black/30 p-5 text-center">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(255,120,28,0.18),transparent_60%)]"></div>
                <img src="<?= e(avatar($character->Avatar)) ?>" alt="" class="relative mx-auto h-36 w-36 rounded-2xl border-2 border-blue-500/40 object-cover" />
                <p class="relative mt-4 font-display text-xl font-extrabold text-white"><?= e($name) ?></p>
                <span class="chip-gold relative mt-2"><?= e($className) ?></span>
            </div>
            <?php if ($map): ?>
                <div class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                    <p class="text-xs text-zinc-500">Localização</p>
                    <p class="mt-0.5 font-semibold text-zinc-100"><?= e($map) ?> <span class="text-xs font-normal text-zinc-500"><?= e($character->MapPosX) ?> × <?= e($character->MapPosY) ?></span></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="space-y-6">
            <div>
                <p class="label mb-3">Atributos</p>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-5">
                    <?php foreach ($stats as [$label, $value]): ?>
                        <div class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                            <p class="text-xs text-zinc-500"><?= e($label) ?></p>
                            <p class="mt-0.5 font-display text-xl font-extrabold text-white"><?= e(muvoke_money($value)) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($lines): ?>
                <div>
                    <p class="label mb-3">Estatísticas</p>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <?php foreach ($lines as [$label, $value]): ?>
                            <div class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                                <p class="text-xs text-zinc-500"><?= e($label) ?></p>
                                <p class="mt-0.5 font-display text-xl font-extrabold text-blue-400"><?= e(muvoke_money($value)) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div>
                <p class="label mb-3">Ações</p>
                <div class="flex flex-wrap gap-2.5">
                    <?php foreach ($links as [$route, $label]): ?>
                        <a href="<?= e(to($route, ['name' => $name])) ?>" class="btn-ghost btn-sm"><?= e($label) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
<?= view('_components.web.page-end') ?>
