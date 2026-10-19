<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => $profile->G_Name]) ?>
    </div>
    
    <div class="bg-zinc-900/50 p-6 border-b border-zinc-900">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="relative group">
                <div
                    class="absolute -inset-4 bg-zinc-400 rounded-full opacity-5 blur-2xl group-hover:opacity-10 transition-opacity"
                ></div>
                <?= mark($profile->G_Mark, 128) ?>
            </div>

            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                <div class="bg-zinc-900/30 p-3 rounded border border-zinc-800/50">
                    <span class="block text-[10px] text-zinc-500 font-semibold uppercase tracking-wider"
                        >Guild Master</span
                    >
                    <a
                        href="<?= e(to('profile.show', ['type' => 'char', 'name' => $profile->G_Master])) ?>"
                        class="text-zinc-200 font-semibold hover:text-white transition-colors"
                    >
                        <?= e($profile->G_Master) ?>
                    </a>
                </div>
                <div class="bg-zinc-900/30 p-3 rounded border border-zinc-800/50">
                    <span class="block text-[10px] text-zinc-500 font-semibold uppercase tracking-wider"
                        >Score da Guild</span
                    >
                    <span class="text-zinc-200 font-semibold"><?= e($profile->G_Score) ?></span>
                </div>
                <div class="bg-zinc-900/30 p-3 rounded border border-zinc-800/50">
                    <span class="block text-[10px] text-zinc-500 font-semibold uppercase tracking-wider">Membros</span>
                    <span class="text-zinc-200 font-semibold"><?= e($profile->TotalMembers) ?></span>
                </div>
                <div class="bg-zinc-900/30 p-3 rounded border border-zinc-800/50">
                    <span class="block text-[10px] text-zinc-500 font-semibold uppercase tracking-wider"
                        >Total de Resets</span
                    >
                    <span class="text-zinc-200 font-semibold"><?= e($profile->TotalResets) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-zinc-500 text-[11px] font-semibold uppercase tracking-widest flex items-center gap-2">
                <span class="w-8 h-[1px] bg-zinc-800"></span>
                Membros da Aliança
            </h3>
            <span class="text-[10px] text-zinc-600 font-semibold uppercase tracking-tighter"
                >Total Resets: <?= e($profile->TotalResets) ?></span
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] uppercase font-semibold text-zinc-500 border-b border-zinc-900">
                        <th class="px-4 py-3">Personagem</th>
                        <th class="px-4 py-3 text-center">Cargo</th>
                        <th class="px-4 py-3 text-center">Level</th>
                        <th class="px-4 py-3 text-right">Resets</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-900/50">
                    <?php foreach ($profile->members as $member): ?>
                    <tr class="group hover:bg-zinc-900/20 transition-colors">
                        <td class="px-4 py-3">
                            <a
                                href="<?= e(to('profile.show', ['type' => 'char', 'name' => $member->Name])) ?>"
                                class="text-zinc-300 font-semibold group-hover:text-white transition-colors"
                            >
                                <?= e($member->Name) ?>
                            </a>
                            <span class="block text-[9px] text-zinc-600 leading-none"
                                ><?= e(config('character.classes')[$member->Class]['short_name']) ?></span
                            >
                        </td>
                        <td class="px-4 py-3 text-center">
                            <?php if ($member->G_Status >= 128): ?>
                            <span
                                class="inline-block px-2 py-0.5 rounded-full bg-red-950/30 text-red-500 border border-red-900/30 text-[9px] font-semibold uppercase"
                                >Guild Master</span
                            >
                            <?php else: ?> <?php if ($member->G_Status >= 64): ?>
                            <span
                                class="inline-block px-2 py-0.5 rounded-full bg-zinc-800 text-zinc-400 border border-zinc-700 text-[9px] font-semibold uppercase"
                                >Assistente</span
                            >
                            <?php else: ?>
                            <span class="text-[9px] text-zinc-600 font-semibold uppercase">Membro</span>
                            <?php endif; ?> <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center text-zinc-400 text-sm font-semibold"><?= e($member->cLevel) ?></td>
                        <td class="px-4 py-3 text-right text-zinc-100 font-semibold">
                            <?= e(number_format($member->Resets, 0, ',', '.')) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
