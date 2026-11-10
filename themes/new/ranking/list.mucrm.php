<ol class="divide-y divide-zinc-800/60 border-t border-zinc-800/60">
    <?php foreach ($rows as $index => $rank): ?>
        <?php
        $isGuild = ($rank['type'] ?? '') === 'guild';
        $name    = $isGuild ? $rank['guild'] : $rank['name'];
        $profile = to('profile.show', ['type' => $isGuild ? 'guild' : 'char', 'name' => $name]);
        ?>
        <li class="flex items-center gap-4 px-5 py-3 transition-colors hover:bg-zinc-900">
            <span class="w-7 shrink-0 text-center font-serif text-sm font-bold text-zinc-500"><?= e($rank['count'] ?? ($index + 1)) ?>º</span>

            <a href="<?= e($profile) ?>" class="block h-11 w-11 shrink-0 overflow-hidden rounded-sm ring-1 ring-zinc-700">
                <?php if ($isGuild): ?>
                    <span class="flex h-full w-full items-center justify-center bg-zinc-900"><?= mark((string) ($rank['gmark'] ?? ''), 32) ?></span>
                <?php else: ?>
                    <img src="<?= e($rank['avatar'] ?? '') ?>" alt="" class="h-full w-full object-cover" loading="lazy" />
                <?php endif; ?>
            </a>

            <div class="min-w-0 flex-1">
                <a href="<?= e($profile) ?>" class="block truncate text-sm font-semibold text-zinc-100 transition-colors hover:text-brand-400"><?= e($name) ?></a>
                <?= view('ranking.meta', ['rank' => $rank, 'class' => 'mt-0.5 flex']) ?>
            </div>

            <div class="shrink-0 text-right">
                <span class="block font-serif text-base font-bold leading-none text-white"><?= e(number_format((float) ($rank['score'] ?? 0), 0, ',', '.')) ?></span>
                <span class="text-[10px] font-semibold uppercase tracking-wider text-bronze-300"><?= e($tag) ?></span>
            </div>
        </li>
    <?php endforeach; ?>
</ol>
