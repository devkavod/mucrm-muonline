<?php
$columns    = config('user.character.columns_profile');
$privileges = config('user.character.previlegy');
$route      = static fn (string $name): string => (string) to($name, ['name' => $character->Name]);

$attributes = ['Força' => $character->Strength, 'Agilidade' => $character->Dexterity, 'Vitalidade' => $character->Vitality, 'Energia' => $character->Energy];

if (in_array((int) $character->Class, [64, 66], true)) {
    $attributes['Comando'] = $character->Leadership;
}

$stats = [
    'Resets'        => $character->{$columns['resets']},
    'Master Resets' => $character->{$columns['mresets']},
    'Kills (PK)'    => $character->{$columns['pk']},
    'Herói'         => $character->{$columns['hero']},
];

$actions = array_values(array_filter([
    ['url' => $route('user.character.profile.banner'), 'label' => 'Banner', 'icon' => 'image'],
    $isGuildMaster ? ['url' => $route('user.character.profile.guild-banner'), 'label' => 'Banner da Guild', 'icon' => 'shield'] : null,
    $privileges['avatar']['active'] ? ['url' => $route('user.character.profile.avatar'), 'label' => 'Avatar', 'icon' => 'image-up'] : null,
    $privileges['nickname']['active'] ? ['url' => $route('user.character.profile.nickname'), 'label' => 'Nickname', 'icon' => 'signature'] : null,
    $privileges['classe']['active'] ? ['url' => $route('user.character.profile.classe'), 'label' => 'Classe', 'icon' => 'user-star'] : null,
    $privileges['move']['active'] ? ['url' => $route('user.character.profile.move'), 'label' => 'Mover', 'icon' => 'arrow-right-left'] : null,
]));

$sectionTitle = 'mb-3 font-serif text-sm font-bold uppercase tracking-wide text-bronze-100';
$card         = 'rounded-sm border border-zinc-800/60 bg-card';
$autoGrid     = 'grid grid-cols-[repeat(auto-fit,minmax(9rem,1fr))] gap-2';
?>
<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Gerenciar Personagem', 'link' => to('user.panel'), 'link_label' => 'voltar']) ?>

    <div class="space-y-6 p-6">

        <section class="<?= e($card) ?> flex flex-col items-center gap-4 p-4 text-center sm:flex-row sm:text-left">
            <img src="<?= e(avatar($character->Avatar)) ?>" alt="<?= e($character->Name) ?>" class="h-24 w-24 shrink-0 rounded-sm bg-zinc-900 object-cover ring-2 ring-bronze-500/50" />
            <div class="min-w-0 flex-1">
                <h2 class="truncate font-serif text-3xl font-bold text-white"><?= e($character->Name) ?></h2>
                <div class="mt-1 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs text-zinc-400 sm:justify-start">
                    <span class="font-semibold uppercase tracking-wide text-bronze-300"><?= e(config('character.classes')[$character->Class]['name'] ?? 'Personagem') ?></span>
                    <span class="inline-flex items-center gap-1"><i data-lucide="map-pin" class="h-3.5 w-3.5"></i><?= e(config('map')[$character->MapNumber]['name'] ?? 'Mapa ' . $character->MapNumber) ?> <span class="text-zinc-500">[<?= e($character->MapPosX) ?>x<?= e($character->MapPosY) ?>]</span></span>
                </div>
            </div>
            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $character->Name])) ?>" class="inline-flex h-10 shrink-0 items-center gap-2 rounded bg-zinc-800 px-4 text-sm font-semibold text-zinc-200 transition-colors hover:bg-zinc-200 hover:text-zinc-950">
                <i data-lucide="eye" class="h-4 w-4"></i>
                <span>Ver perfil público</span>
            </a>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Gerenciar</h2>
            <nav class="grid grid-cols-2 gap-2 sm:grid-cols-3" aria-label="Ações do personagem">
                <?php foreach ($actions as $action): ?>
                    <a href="<?= e($action['url']) ?>" class="<?= e($card) ?> group flex items-center gap-3 p-3 transition-colors hover:border-brand-400 hover:bg-gradient-to-r hover:from-brand-600 hover:to-brand-400">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-bronze-500/40 bg-zinc-900 text-bronze-300 transition-colors group-hover:border-white/50 group-hover:bg-white/15 group-hover:text-white"><i data-lucide="<?= e($action['icon']) ?>" class="h-4 w-4"></i></span>
                        <span class="text-sm font-semibold leading-tight text-zinc-200 transition-colors group-hover:text-white"><?= e($action['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </section>

        <?php foreach (['Atributos' => $attributes, 'Estatísticas' => $stats] as $title => $values): ?>
            <section>
                <h2 class="<?= e($sectionTitle) ?>"><?= e($title) ?></h2>
                <dl class="<?= e($autoGrid) ?>">
                    <?php foreach ($values as $label => $value): ?>
                        <div class="<?= e($card) ?> p-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500"><?= e($label) ?></dt>
                            <dd class="mt-1 font-serif text-xl font-bold text-white"><?= e(number_format((float) $value, 0, ',', '.')) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </section>
        <?php endforeach; ?>
    </div>
</div>
