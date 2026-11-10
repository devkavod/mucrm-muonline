<?php
/*
 * Uma vaga de vencedor (avatar/escudo + nome, ou "A definir"). Usada dentro dos cards de evento.
 *
 * @var array  $winner Vaga vinda de events_handler::champion('chave')['winners'][n].
 * @var string $type   'char' ou 'guild'.
 * @var string $size   'lg' (sidebar) ou 'md' (cards da home).
 */
$isGuild = ($type ?? 'char') === 'guild';
$large   = ($size ?? 'md') === 'lg';
$box     = $large ? 'h-24 w-24' : 'h-20 w-20';
?>
<?php if (!empty($winner['found'])): ?>
    <span class="relative flex flex-col items-center gap-1.5 <?= $large ? '' : 'w-20' ?>">
        <a href="<?= e(to('profile.show', ['type' => $isGuild ? 'guild' : 'char', 'name' => $winner['name']])) ?>" class="group flex w-full flex-col items-center gap-1.5" title="<?= e($winner['name']) ?>">
            <?php if ($isGuild): ?>
                <span class="flex <?= $box ?> items-center justify-center overflow-hidden rounded-sm border border-bronze-500/40 bg-surface"><?= mark((string) $winner['gmark'], $large ? 88 : 72) ?></span>
            <?php else: ?>
                <img src="<?= e($winner['avatar']) ?>" alt="" class="<?= $box ?> rounded-sm border border-bronze-500/40 object-cover" loading="lazy" />
            <?php endif; ?>
            <span class="max-w-full truncate font-semibold transition-colors <?= $large ? 'font-serif text-base text-brand-400 group-hover:text-white' : 'text-xs text-zinc-100 group-hover:text-brand-400' ?>"><?= e($winner['name']) ?></span>
        </a>
        <?php if ($large && !$isGuild && !empty($winner['guild'])): ?>
            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $winner['guild']])) ?>" class="flex items-center gap-1.5 text-xs text-zinc-400 transition-colors hover:text-white">
                <?= mark((string) $winner['gmark'], 14) ?>
                <span><?= e($winner['guild']) ?></span>
            </a>
        <?php endif; ?>
    </span>
<?php else: ?>
    <span class="relative flex flex-col items-center gap-1.5 <?= $large ? '' : 'w-20' ?>">
        <span class="flex <?= $box ?> items-center justify-center rounded-sm border border-dashed border-zinc-700 bg-surface/60 text-zinc-600">
            <i data-lucide="<?= $isGuild ? 'shield' : 'user' ?>" class="<?= $large ? 'h-9 w-9' : 'h-8 w-8' ?>"></i>
        </span>
        <span class="max-w-full truncate text-xs text-zinc-500"><?= ($winner['name'] ?? '') === '' ? 'A definir' : e($winner['name']) ?></span>
    </span>
<?php endif; ?>
