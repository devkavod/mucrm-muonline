<?php
/**
 * Card de ranking: Top 1 em destaque + demais posições.
 *
 * @var array $group ['title' => string, 'rankings' => array]
 */
$rows = array_values($group['rankings'] ?? []);
$first = $rows[0] ?? null;
$rest = array_slice($rows, 1);
$isGuild = is_array($first) && ($first['type'] ?? '') === 'guild';
$tag = (string) ($first['tag'] ?? '');

$nameOf = static fn (array $r): string => (string) (($r['type'] ?? '') === 'guild' ? ($r['guild'] ?? '') : ($r['name'] ?? ''));
$profileOf = static fn (array $r): string => (string) to('profile.show', [
    'type' => ($r['type'] ?? '') === 'guild' ? 'guild' : 'char',
    'name' => $nameOf($r),
]);
$fmtScore = static fn ($v): string => is_numeric($v) ? number_format((float) $v, 0, ',', '.') : (string) $v;
?>

<article class="ml-panel ml-rank">
    <div class="ml-panel__head">
        <h3><?= e($group['title'] ?? 'Ranking') ?></h3>
        <span class="ml-rank__kind"><?= $isGuild ? 'Guilds' : 'Personagens' ?></span>
    </div>

    <?php if ($first): ?>
        <a href="<?= e($profileOf($first)) ?>" class="ml-rank__top">
            <span class="ml-rank__crown" aria-hidden="true">1</span>
            <span class="ml-rank__portrait">
                <?php if ($isGuild): ?>
                    <?= mark($first['gmark'] ?? '', 40) ?>
                <?php else: ?>
                    <img src="<?= e($first['avatar'] ?? '') ?>" alt="" loading="lazy" />
                <?php endif; ?>
            </span>
            <span class="ml-rank__who">
                <strong><?= e($nameOf($first)) ?></strong>
                <small>
                    <?php if ($isGuild): ?>
                        Mestre: <?= e($first['master'] ?? '—') ?>
                    <?php else: ?>
                        <?= e(!empty($first['guild']) ? $first['guild'] : 'Sem guild') ?>
                    <?php endif; ?>
                </small>
            </span>
            <span class="ml-rank__score">
                <?= e($fmtScore($first['score'] ?? 0)) ?>
                <small><?= e($tag) ?></small>
            </span>
        </a>

        <?php if ($rest): ?>
            <ol class="ml-rank__list">
                <?php foreach ($rest as $i => $rank): ?>
                    <li>
                        <span class="ml-rank__pos"><?= e($i + 2) ?></span>
                        <a href="<?= e($profileOf($rank)) ?>" class="ml-rank__name"><?= e($nameOf($rank)) ?></a>
                        <span class="ml-rank__sub">
                            <?= e($isGuild ? ($rank['master'] ?? '—') : (!empty($rank['guild']) ? $rank['guild'] : '—')) ?>
                        </span>
                        <span class="ml-rank__val"><?= e($fmtScore($rank['score'] ?? 0)) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    <?php else: ?>
        <p class="ml-empty">Nenhum registro neste ranking.</p>
    <?php endif; ?>
</article>
