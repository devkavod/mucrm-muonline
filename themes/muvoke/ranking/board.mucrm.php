<?php
/*
 * Rankings.vue — um ranking aberto, com alternância Cards (pódio) / Tabela.
 * Params: ranking (title, tag, rankings[]), style ('cards' | 'table' — visualização padrão).
 * A escolha do visitante fica salva no localStorage (muvoke.rankings.view).
 */
require_once base_path('themes/muvoke/_helpers.php');

$ranks  = muvoke_rows($ranking['rankings'] ?? []);
$tag    = (string) ($ranking['tag'] ?? '');
$style  = ($style ?? 'cards') === 'table' ? 'table' : 'cards';
$guilds = (bool) array_filter($ranks, static fn($rank) => ($rank['type'] ?? '') !== 'char');

$medals = [
    1 => ['text' => 'text-blue-300', 'ring' => 'border-blue-400/60', 'glow' => 'shadow-[0_0_50px_-12px_rgba(255,120,28,0.6)]', 'bg' => 'from-blue-950/80'],
    2 => ['text' => 'text-zinc-200', 'ring' => 'border-zinc-400/50', 'glow' => '', 'bg' => 'from-zinc-800/60'],
    3 => ['text' => 'text-[#e0a06b]', 'ring' => 'border-[#b8703c]/60', 'glow' => '', 'bg' => 'from-[#3a2112]/70'],
];

$position = static fn(array $rank, int $index): int => (int) ($rank['count'] ?? 0) ?: $index + 1;
$title    = static fn(array $rank): string => ($rank['type'] ?? '') === 'char' ? (string) $rank['name'] : (string) ($rank['guild'] ?? '');
$profile  = static fn(array $rank): string => (string) to('profile.show', ['type' => ($rank['type'] ?? '') === 'char' ? 'char' : 'guild', 'name' => $title($rank)]);

/* Pódio: 2º, 1º, 3º em telas largas. */
$top    = array_slice($ranks, 0, 3);
$podium = count($top) === 3 ? [$top[1], $top[0], $top[2]] : $top;
$rest   = array_slice($ranks, 3);
?>
<div class="card min-w-0 overflow-hidden" x-data="{ view: '<?= $style ?>',
    init() { try { const v = window.localStorage.getItem('muvoke.rankings.view'); if (v === 'table' || v === 'cards') this.view = v; } catch (e) {} },
    set(v) { this.view = v; try { window.localStorage.setItem('muvoke.rankings.view', v); } catch (e) {} } }">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4">
        <h2 class="font-display text-lg font-extrabold uppercase text-white"><?= e($ranking['title'] ?? '') ?></h2>
        <div class="flex rounded-full border border-zinc-800 bg-black/40 p-1">
            <button type="button" @click="set('cards')"
                :class="view === 'cards' ? 'bg-blue-500 text-[#2a0c00]' : 'text-zinc-400 hover:text-white'"
                class="flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-display text-[11px] font-bold uppercase transition-colors">
                <i data-lucide="layout-grid" class="h-3.5 w-3.5"></i> Cards
            </button>
            <button type="button" @click="set('table')"
                :class="view === 'table' ? 'bg-blue-500 text-[#2a0c00]' : 'text-zinc-400 hover:text-white'"
                class="flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-display text-[11px] font-bold uppercase transition-colors">
                <i data-lucide="list" class="h-3.5 w-3.5"></i> Tabela
            </button>
        </div>
    </div>

    <?php if (!$ranks): ?>
        <div class="flex flex-col items-center px-6 py-16 text-center">
            <p class="font-display text-lg font-extrabold uppercase text-white">Ranking vazio</p>
            <p class="mt-1 text-sm text-zinc-500">Ninguém pontuou nesta categoria ainda.</p>
        </div>
    <?php else: ?>
        <!-- Cards: pódio com os 3 primeiros + demais em grade -->
        <div x-show="view === 'cards'" <?= $style === 'cards' ? '' : 'x-cloak' ?> class="space-y-5 p-5">
            <div class="grid items-end gap-4 sm:grid-cols-3">
                <?php foreach ($podium as $rank): ?>
                    <?php
                    $count = (int) ($rank['count'] ?? 0);
                    $medal = $medals[$count] ?? ['text' => '', 'ring' => 'border-zinc-800', 'glow' => '', 'bg' => 'from-zinc-900'];
                    $char  = ($rank['type'] ?? '') === 'char';
                    ?>
                    <article class="relative flex flex-col items-center overflow-hidden rounded-2xl border bg-gradient-to-b to-transparent px-4 text-center <?= e($medal['ring'] . ' ' . $medal['glow'] . ' ' . $medal['bg']) ?> <?= $count === 1 ? 'order-first pb-6 pt-8 sm:order-none' : 'pb-5 pt-6' ?>">
                        <span class="font-display text-xs font-black uppercase <?= e($medal['text']) ?>">#<?= e($count) ?></span>

                        <div class="relative mt-3 rounded-2xl border-2 bg-black/40 p-1 <?= e($medal['ring']) ?> <?= $count === 1 ? 'h-24 w-24' : 'h-20 w-20' ?>">
                            <?php if (!$char): ?>
                                <?= muvoke_mark($rank['gmark'] ?? null, 'h-full w-full overflow-hidden rounded-xl', 96) ?>
                            <?php else: ?>
                                <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-full w-full rounded-xl object-cover" />
                            <?php endif; ?>
                        </div>

                        <a href="<?= e($profile($rank)) ?>" class="mt-4 block max-w-full truncate font-display font-extrabold text-white hover:text-blue-300 <?= $count === 1 ? 'text-xl' : 'text-lg' ?>"><?= e($title($rank)) ?></a>

                        <div class="mt-1.5 flex min-h-5 flex-wrap items-center justify-center gap-x-2.5 gap-y-1 text-xs text-zinc-400">
                            <?php if ($char && !empty($rank['level'])): ?><span>Level <?= e($rank['level']) ?></span><?php endif; ?>
                            <?php if ($char && !empty($rank['guild'])): ?>
                                <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>" class="flex items-center gap-1 hover:text-zinc-100">
                                    <?= muvoke_mark($rank['gmark'] ?? null, 'h-3.5 w-3.5', 28) ?>
                                    <?= e($rank['guild']) ?>
                                </a>
                            <?php endif; ?>
                            <?php if (!$char && !empty($rank['master'])): ?>
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>" class="flex items-center gap-1.5 hover:text-zinc-100">
                                    <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-4 w-4 rounded object-cover" />
                                    GM <?= e($rank['master']) ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <p class="mt-4 inline-flex items-baseline gap-1.5 rounded-full border border-zinc-700 bg-black/50 px-4 py-1.5">
                            <span class="font-display text-lg font-black tabular-nums <?= e($medal['text'] ?: 'text-white') ?>"><?= e(muvoke_score($rank['score'] ?? '')) ?></span>
                            <span class="font-display text-[10px] font-bold uppercase text-zinc-400"><?= e($tag) ?></span>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($rest): ?>
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <?php foreach ($rest as $index => $rank): ?>
                        <?php $char = ($rank['type'] ?? '') === 'char'; ?>
                        <article class="flex items-center gap-3 rounded-xl border border-zinc-800 bg-black/25 p-3 transition-colors hover:border-zinc-700">
                            <span class="w-8 shrink-0 text-center font-display text-sm font-black text-zinc-500">#<?= e($position($rank, $index + 3)) ?></span>
                            <?php if (!$char): ?>
                                <?= muvoke_mark($rank['gmark'] ?? null, 'h-11 w-11 shrink-0', 88) ?>
                            <?php else: ?>
                                <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-11 w-11 shrink-0 rounded-lg border border-zinc-800 object-cover" />
                            <?php endif; ?>
                            <div class="min-w-0 flex-1">
                                <a href="<?= e($profile($rank)) ?>" class="block truncate text-sm font-semibold text-white hover:text-blue-300"><?= e($title($rank)) ?></a>
                                <p class="truncate text-[11px] text-zinc-500">
                                    <?php if ($char): ?>
                                        <?php if (!empty($rank['level'])): ?>Lv. <?= e($rank['level']) ?><?php endif; ?>
                                        <?php if (!empty($rank['level']) && !empty($rank['guild'])): ?> · <?php endif; ?>
                                        <?= e($rank['guild'] ?? '') ?>
                                    <?php elseif (!empty($rank['master'])): ?>
                                        GM <?= e($rank['master']) ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="shrink-0 text-right">
                                <span class="block font-display text-sm font-extrabold tabular-nums text-white"><?= e(muvoke_score($rank['score'] ?? '')) ?></span>
                                <span class="block font-display text-[10px] font-bold uppercase text-blue-400"><?= e($tag) ?></span>
                            </span>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tabela -->
        <div x-show="view === 'table'" <?= $style === 'table' ? '' : 'x-cloak' ?> class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-800 font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-500">
                        <th class="w-20 px-5 py-3.5 text-center">Pos.</th>
                        <th class="px-3 py-3.5"><?= $guilds ? 'Guild' : 'Personagem' ?></th>
                        <th class="px-3 py-3.5"><?= $guilds ? 'Guild Master' : 'Guild' ?></th>
                        <?php if (!$guilds): ?><th class="w-24 px-3 py-3.5 text-center">Level</th><?php endif; ?>
                        <th class="w-36 px-5 py-3.5 text-right"><?= e($tag ?: 'Pontos') ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/70">
                    <?php foreach ($ranks as $index => $rank): ?>
                        <?php
                        $pos  = $position($rank, $index);
                        $char = ($rank['type'] ?? '') === 'char';
                        ?>
                        <tr class="transition-colors hover:bg-zinc-900/50 <?= $pos === 1 ? 'bg-blue-950/30' : '' ?>">
                            <td class="px-5 py-3 text-center">
                                <?php if ($pos <= 3): ?>
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border-2 bg-black/40 font-display text-sm font-black <?= e($medals[$pos]['ring'] . ' ' . $medals[$pos]['text']) ?>"><?= e($pos) ?></span>
                                <?php else: ?>
                                    <span class="font-display text-sm font-bold text-zinc-500"><?= e($pos) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <?php if (!$char): ?>
                                        <?= muvoke_mark($rank['gmark'] ?? null, 'h-10 w-10 shrink-0', 80) ?>
                                    <?php else: ?>
                                        <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-10 w-10 shrink-0 rounded-lg border border-zinc-800 object-cover" />
                                    <?php endif; ?>
                                    <a href="<?= e($profile($rank)) ?>" class="truncate font-semibold text-white hover:text-blue-300"><?= e($title($rank)) ?></a>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-zinc-400">
                                <?php if ($char && !empty($rank['guild'])): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>" class="flex items-center gap-2 hover:text-zinc-100">
                                        <?= muvoke_mark($rank['gmark'] ?? null, 'h-5 w-5', 40) ?>
                                        <?= e($rank['guild']) ?>
                                    </a>
                                <?php elseif (!$char && !empty($rank['master'])): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>" class="flex items-center gap-2 hover:text-zinc-100">
                                        <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-6 w-6 rounded object-cover" />
                                        <?= e($rank['master']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-zinc-700">—</span>
                                <?php endif; ?>
                            </td>
                            <?php if (!$guilds): ?><td class="px-3 py-3 text-center text-zinc-300"><?= e($rank['level'] ?? '—') ?></td><?php endif; ?>
                            <td class="px-5 py-3 text-right font-display font-extrabold tabular-nums text-white"><?= e(muvoke_score($rank['score'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
