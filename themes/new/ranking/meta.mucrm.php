<div class="<?= e($class) ?> flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-zinc-500">
    <?php if (($rank['type'] ?? '') === 'guild'): ?>
        <span>Master: <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>" class="text-zinc-300 transition-colors hover:text-brand-400"><?= e($rank['master']) ?></a></span>
    <?php else: ?>
        <span><?= e(config('character.classes')[$rank['class'] ?? -1]['name'] ?? 'Personagem') ?> · Lv. <?= e($rank['level'] ?? 0) ?></span>
        <?php if (!empty($rank['guild'])): ?>
            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>" class="inline-flex items-center gap-1 text-zinc-300 transition-colors hover:text-brand-400"><?= mark((string) ($rank['gmark'] ?? ''), 12) ?><?= e($rank['guild']) ?></a>
        <?php endif; ?>
    <?php endif; ?>
</div>
