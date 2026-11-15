<?php
/* RankRow.vue — params: rank (linha do hall_fame), position. */
require_once base_path('themes/muvoke/_helpers.php');

$isGuild = ($rank['type'] ?? 'guild') !== 'char';
$name    = $isGuild ? ($rank['guild'] ?? '') : ($rank['name'] ?? '');
$medal   = ['text-blue-300', 'text-zinc-200', 'text-[#d08a4e]'][$position - 1] ?? 'text-zinc-600';
$href    = to('profile.show', ['type' => $isGuild ? 'guild' : 'char', 'name' => $name]);
?>
<li class="flex items-center gap-3 px-5 py-2.5 transition-colors hover:bg-zinc-900/50">
    <span class="w-5 shrink-0 text-center font-display text-sm font-extrabold <?= e($medal) ?>"><?= e($position) ?></span>

    <?php if ($isGuild): ?>
        <?= muvoke_mark($rank['gmark'] ?? null, 'h-9 w-9 shrink-0') ?>
    <?php else: ?>
        <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-9 w-9 shrink-0 rounded-lg border border-zinc-800 object-cover" />
    <?php endif; ?>

    <div class="min-w-0 flex-1">
        <a href="<?= e($href) ?>" class="block truncate text-sm font-semibold text-white hover:text-blue-300"><?= e($name) ?></a>
        <div class="flex min-w-0 items-center gap-x-2.5 text-[11px] text-zinc-500">
            <?php if ($isGuild && !empty($rank['master'])): ?>
                <span class="truncate">GM <?= e($rank['master']) ?></span>
            <?php elseif (!$isGuild): ?>
                <?php if (!empty($rank['level'])): ?><span class="shrink-0">Lv. <?= e($rank['level']) ?></span><?php endif; ?>
                <?php if (!empty($rank['guild'])): ?>
                    <span class="flex min-w-0 items-center gap-1">
                        <?= muvoke_mark($rank['gmark'] ?? null, 'h-3 w-3 shrink-0', 24) ?>
                        <span class="truncate"><?= e($rank['guild']) ?></span>
                    </span>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <span class="shrink-0 text-right">
        <span class="font-display text-sm font-extrabold tabular-nums text-white"><?= e(muvoke_score($rank['score'] ?? '')) ?></span>
        <?php if (!empty($rank['tag'])): ?><span class="ml-1 font-display text-[10px] font-bold uppercase text-blue-400"><?= e($rank['tag']) ?></span><?php endif; ?>
    </span>
</li>
