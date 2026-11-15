<?php
/* Account/Move.vue */
$maps    = array_filter((array) config('map'), fn($map) => !empty($map['active']));
$current = (string) $character->MapNumber;
$name    = config('map')[$character->MapNumber]['name'] ?? '';
?>
<?= view('_components.web.page-start', [
    'title'       => 'Mover personagem',
    'description' => $name !== '' ? 'Mapa atual: ' . $name : 'Escolha o mapa de destino.',
    'crumbs'      => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => $character->Name, 'href' => (string) to('user.character.profile', ['name' => $character->Name])],
    ],
]) ?>
    <form action="<?= e(to('user.character.profile.move.update', ['name' => $character->Name])) ?>" method="POST" class="space-y-5"
        x-data="{ move: '<?= e($current) ?>' }">
        <?= csrf() ?>

        <div class="grid max-h-[420px] gap-2.5 overflow-y-auto pr-1 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($maps as $id => $map): ?>
                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-3 transition-colors"
                    :class="move === '<?= e($id) ?>' ? 'border-blue-400/70 bg-blue-950/60 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600'">
                    <span class="truncate text-sm font-semibold"><?= e($map['name']) ?></span>
                    <?php if ($current === (string) $id): ?><span class="chip shrink-0">Atual</span><?php endif; ?>
                    <input type="radio" name="move" value="<?= e($id) ?>" x-model="move" class="sr-only" />
                </label>
            <?php endforeach; ?>
        </div>
        <?php if (($moveError = error('move')) !== ''): ?>
            <p class="text-xs text-blood-300"><?= e($moveError) ?></p>
        <?php endif; ?>

        <button type="submit" class="btn-primary">Mover personagem</button>
    </form>
<?= view('_components.web.page-end') ?>
