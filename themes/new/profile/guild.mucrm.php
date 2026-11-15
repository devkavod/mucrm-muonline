<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
    <div class="relative h-44 overflow-hidden bg-zinc-950 sm:h-60">
        <div class="absolute inset-0 bg-hero bg-cover bg-center opacity-30"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent"></div>
    </div>

    <div class="relative -mt-14 flex flex-col items-center gap-4 px-6 text-center sm:flex-row sm:items-end sm:text-left">
        <span class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-sm bg-zinc-900 ring-2 ring-bronze-500/50"><?= mark($profile->G_Mark, 112) ?></span>
        <div class="min-w-0 flex-1 pb-1">
            <h1 class="truncate font-serif text-3xl font-bold text-white"><?= e($profile->G_Name) ?></h1>
            <p class="mt-1 text-xs text-zinc-400">Guild Master: <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $profile->G_Master])) ?>" class="font-medium text-zinc-200 transition-colors hover:text-brand-400"><?= e($profile->G_Master) ?></a></p>
        </div>
    </div>

    <div class="space-y-6 p-6">
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
            <?php foreach (['Score da Guild' => $profile->G_Score, 'Membros' => $profile->TotalMembers, 'Total de Resets' => $profile->TotalResets] as $label => $value): ?>
                <div class="rounded-sm border border-zinc-800/60 bg-card p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500"><?= e($label) ?></p>
                    <p class="mt-1 font-serif text-xl font-bold text-white"><?= e(number_format((float) $value, 0, ',', '.')) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <section>
            <h2 class="mb-3 font-serif text-sm font-bold uppercase tracking-wide text-bronze-100">Membros da Guild</h2>
            <ol class="divide-y divide-zinc-800/60 rounded-sm border border-zinc-800/60">
                <?php foreach ($profile->members as $member): ?>
                    <li class="flex items-center gap-4 px-4 py-3 transition-colors hover:bg-zinc-900">
                        <div class="min-w-0 flex-1">
                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $member->Name])) ?>" class="block truncate text-sm font-semibold text-zinc-100 transition-colors hover:text-brand-400"><?= e($member->Name) ?></a>
                            <span class="text-xs text-zinc-500"><?= e(config('character.classes')[$member->Class]['short_name']) ?> · Lv. <?= e($member->cLevel) ?></span>
                        </div>
                        <?php if ($member->G_Status >= 128): ?>
                            <span class="shrink-0 rounded-sm border border-amber-400/30 bg-amber-400/10 px-2 py-0.5 text-[10px] font-semibold uppercase text-amber-400">Guild Master</span>
                        <?php elseif ($member->G_Status >= 64): ?>
                            <span class="shrink-0 rounded-sm border border-zinc-700 bg-zinc-800 px-2 py-0.5 text-[10px] font-semibold uppercase text-zinc-300">Assistente</span>
                        <?php endif; ?>
                        <div class="w-16 shrink-0 text-right">
                            <span class="block font-serif text-base font-bold leading-none text-white"><?= e(number_format((float) $member->Resets, 0, ',', '.')) ?></span>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-bronze-300">Resets</span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </div>
</div>
