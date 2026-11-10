<?php
$medals = [
    ['ring' => 'ring-amber-400/70', 'text' => 'text-amber-400', 'bar' => 'bg-amber-400', 'glow' => 'from-amber-400/15', 'place' => 'sm:order-2', 'avatar' => 'h-24 w-24'],
    ['ring' => 'ring-zinc-200/60', 'text' => 'text-zinc-200', 'bar' => 'bg-zinc-200', 'glow' => 'from-zinc-200/10', 'place' => 'sm:order-1 sm:mt-6', 'avatar' => 'h-20 w-20'],
    ['ring' => 'ring-orange-400/60', 'text' => 'text-orange-400', 'bar' => 'bg-orange-400', 'glow' => 'from-orange-400/10', 'place' => 'sm:order-3 sm:mt-6', 'avatar' => 'h-20 w-20'],
];
?>
<div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
    <?php foreach ($rows as $index => $rank): ?>
        <?php
        $medal   = $medals[$index];
        $isGuild = ($rank['type'] ?? '') === 'guild';
        $name    = $isGuild ? $rank['guild'] : $rank['name'];
        $profile = to('profile.show', ['type' => $isGuild ? 'guild' : 'char', 'name' => $name]);
        ?>
        <article class="relative flex flex-col items-center overflow-hidden rounded-sm border border-zinc-800/60 bg-card px-4 pb-5 pt-6 text-center <?= e($medal['place']) ?>">
            <span class="absolute inset-x-0 top-0 h-0.5 <?= e($medal['bar']) ?>"></span>
            <span class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-gradient-to-b to-transparent <?= e($medal['glow']) ?>"></span>
            <span class="relative font-serif text-lg font-bold <?= e($medal['text']) ?>"><?= e($index + 1) ?>º</span>

            <a href="<?= e($profile) ?>" class="relative mt-2 block overflow-hidden rounded-sm ring-2 transition hover:brightness-110 <?= e($medal['ring'] . ' ' . $medal['avatar']) ?>">
                <?php if ($isGuild): ?>
                    <span class="flex h-full w-full items-center justify-center bg-zinc-900"><?= mark((string) ($rank['gmark'] ?? ''), 64) ?></span>
                <?php else: ?>
                    <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-full w-full object-cover" loading="lazy" />
                <?php endif; ?>
            </a>

            <a href="<?= e($profile) ?>" class="relative mt-3 w-full truncate font-serif text-lg font-bold text-white transition-colors hover:text-brand-400"><?= e($name) ?></a>
            <?= view('ranking.meta', ['rank' => $rank, 'class' => 'relative mt-0.5 flex w-full justify-center']) ?>

            <span class="relative mt-4 font-serif text-2xl font-bold leading-none text-white"><?= e(number_format((float) ($rank['score'] ?? 0), 0, ',', '.')) ?></span>
            <span class="relative mt-1 text-[10px] font-semibold uppercase tracking-wider text-bronze-300"><?= e($tag) ?></span>
        </article>
    <?php endforeach; ?>
</div>
