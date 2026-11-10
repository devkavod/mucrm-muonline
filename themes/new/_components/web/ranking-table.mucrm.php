<?php
/*
 * Tabela de ranking (Rank | Personagem/Guild | Pontuação), usada na home e na página de rankings.
 * Top 3 com fundo destacado (ouro, prata, bronze). Mostra todas as linhas recebidas: o limite vem do painel admin.
 *
 * @var array  $rows Linhas do ranking (type, name/guild, avatar, gmark, score, tag, count).
 * @var string $tag  Sigla da pontuação no cabeçalho (opcional; padrão: tag da primeira linha).
 */
$rows    = array_values((array) ($rows ?? []));
$first   = $rows[0] ?? [];
$isGuild = ($first['type'] ?? '') === 'guild';
$tag     = (string) (($tag ?? '') !== '' ? $tag : ($first['tag'] ?? 'Pontos'));

$cols = 'grid grid-cols-[52px_minmax(0,1fr)_88px] items-center gap-3 sm:grid-cols-[64px_minmax(0,1fr)_120px]';

$top = [
    0 => ['row' => 'border-amber-500/40 bg-gradient-to-r from-amber-600/45 via-amber-800/30 to-amber-950/20', 'num' => 'text-amber-300'],
    1 => ['row' => 'border-zinc-400/40 bg-gradient-to-r from-zinc-500/45 via-zinc-600/30 to-zinc-800/20', 'num' => 'text-zinc-100'],
    2 => ['row' => 'border-orange-600/40 bg-gradient-to-r from-orange-700/45 via-orange-900/30 to-orange-950/20', 'num' => 'text-orange-300'],
];
?>
<?php if ($rows): ?>
    <div class="<?= e($cols) ?> relative px-2 pb-2 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
        <span class="text-center">Rank</span>
        <span><?= $isGuild ? 'Guild' : 'Personagem' ?></span>
        <span class="pr-4 text-right"><?= e($tag) ?></span>
    </div>

    <ol class="relative flex flex-col gap-1">
        <?php foreach ($rows as $index => $rank): ?>
            <?php
            $guildRow = ($rank['type'] ?? '') === 'guild';
            $name     = (string) ($guildRow ? ($rank['guild'] ?? '') : ($rank['name'] ?? ''));
            $style    = $top[$index] ?? null;
            $score    = $rank['score'] ?? 0;
            ?>
            <li>
                <a href="<?= e(to('profile.show', ['type' => $guildRow ? 'guild' : 'char', 'name' => $name])) ?>"
                    class="<?= e($cols) ?> group rounded-sm border px-2 transition hover:brightness-125 <?= e($style ? $style['row'] . ' py-2' : 'border-zinc-800/60 bg-zinc-900/60 py-1.5') ?>">
                    <span class="text-center font-serif font-bold <?= e($style ? $style['num'] . ' text-xl drop-shadow-text' : 'text-sm text-zinc-400') ?>"><?= e($rank['count'] ?? ($index + 1)) ?></span>

                    <span class="flex min-w-0 items-center gap-3">
                        <?php if ($guildRow): ?>
                            <span class="flex shrink-0 items-center justify-center overflow-hidden rounded-sm border border-zinc-700/70 bg-surface <?= $style ? 'h-12 w-12' : 'h-10 w-10' ?>"><?= mark((string) ($rank['gmark'] ?? ''), $style ? 44 : 36) ?></span>
                        <?php else: ?>
                            <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="shrink-0 rounded-sm border border-zinc-700/70 object-cover <?= $style ? 'h-12 w-12' : 'h-10 w-10' ?>" loading="lazy" />
                        <?php endif; ?>
                        <span class="min-w-0 truncate font-semibold transition-colors group-hover:text-brand-300 <?= $style ? 'text-lg text-white drop-shadow-text' : 'text-sm text-zinc-300' ?>"><?= e($name) ?></span>
                    </span>

                    <span class="pr-4 text-right font-bold tabular-nums <?= $style ? 'text-base text-white' : 'text-sm text-zinc-300' ?>"><?= e(is_numeric($score) ? number_format((float) $score, 0, ',', '.') : $score) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>
