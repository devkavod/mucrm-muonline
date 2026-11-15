<?php
/* Account/Classe.vue */
require_once base_path('themes/muvoke/_helpers.php');

$classes = array_filter((array) config('character.classes'), fn($item) => !empty($item['active']));
$current = (string) $character->Class;
$name    = muvoke_class_name($character->Class);
?>
<?= view('_components.web.page-start', [
    'title'       => 'Alterar classe',
    'description' => $name !== '' ? 'Classe atual: ' . $name : '',
    'crumbs'      => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => $character->Name, 'href' => (string) to('user.character.profile', ['name' => $character->Name])],
    ],
]) ?>
    <form action="<?= e(to('user.character.profile.classe.update', ['name' => $character->Name])) ?>" method="POST" class="space-y-5"
        x-data="{ classe: '<?= e($current) ?>', current: '<?= e($current) ?>' }">
        <?= csrf() ?>

        <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($classes as $id => $item): ?>
                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-3 transition-colors"
                    :class="classe === '<?= e($id) ?>' ? 'border-blue-400/70 bg-blue-950/60 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600'">
                    <span class="truncate text-sm font-semibold"><?= e($item['name']) ?></span>
                    <?php if ($current === (string) $id): ?><span class="chip shrink-0">Atual</span><?php endif; ?>
                    <input type="radio" name="classe" value="<?= e($id) ?>" x-model="classe" class="sr-only" />
                </label>
            <?php endforeach; ?>
        </div>
        <?php if (($classeError = error('classe')) !== ''): ?>
            <p class="text-xs text-blood-300"><?= e($classeError) ?></p>
        <?php endif; ?>

        <button type="submit" class="btn-primary" :disabled="classe === current">Alterar classe</button>
    </form>
<?= view('_components.web.page-end') ?>
