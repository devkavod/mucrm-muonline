<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => $ranking['title'] ?? '']) ?>
    </div>
    <div class="p-4 space-y-8">
        <?= view('ranking.links') ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 font-sans select-none">
            <?php if (count($ranking['rankings'] ?? []) > 0): foreach ($ranking['rankings'] as $index => $rank): ?>
                    <div class="group relative rounded-md border border-zinc-900 bg-zinc-950 p-3 flex flex-col items-center justify-between hover:border-zinc-800 transition-colors">

                        <div class="w-full flex items-center justify-center mb-3 px-0.5">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-zinc-900/90 border border-zinc-800 text-zinc-400">
                                #<?= e($rank['count'] ?? ($index + 1)) ?>
                            </span>
                        </div>

                        <div class="relative mb-4 w-full flex justify-center">
                            <div class="relative flex items-center justify-center">
                                <?php if ($rank['type'] == 'char'): ?>
                                    <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['name']) ?>"
                                        class="w-16 h-16 object-contain" />

                                    <?php if (!is_null($rank['guild'])): ?>
                                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                                            class="absolute left-1/2 -translate-x-1/2 -bottom-2.5 flex items-center gap-1.5 px-2 py-0.5 bg-zinc-900 border border-zinc-800 rounded text-xs text-zinc-300 hover:text-white transition-colors whitespace-nowrap">
                                            <?= mark($rank['gmark'], 14) ?>
                                            <span class="font-medium"><?= e($rank['guild']) ?></span>
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="flex flex-col items-center gap-1.5">
                                    <div class="w-16 h-16 flex items-center justify-center">
                                        <?= mark($rank['gmark'], 64) ?>
                                    </div>
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>"
                                        class="flex items-center gap-1.5 px-2 py-0.5 bg-zinc-900 border border-zinc-800 rounded text-xs text-zinc-300 hover:text-white transition-colors whitespace-nowrap">
                                        <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['master']) ?>" class="w-3.5 h-3.5 object-contain" />
                                        <span class="font-medium"><?= e($rank['master']) ?></span>
                                    </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="w-full text-center space-y-2 mt-1">
                            <h3 class="text-white font-semibold text-xs truncate w-full">
                                <?php if ($rank['type'] == 'char'): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>" class="hover:text-blue-400 transition-colors">
                                        <?= e($rank['name']) ?>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>" class="hover:text-blue-400 transition-colors">
                                        <?= e($rank['guild']) ?>
                                    </a>
                                <?php endif; ?>
                            </h3>

                            <div class="flex items-center justify-center gap-1.5 px-2.5 py-1 bg-zinc-900/90 border border-zinc-800 rounded">
                                <span class="text-xs font-semibold text-white"><?= e($rank['score']) ?></span>
                                <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider"><?= e($ranking['tag']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <div class="col-span-full py-8 text-center rounded-md border border-dashed border-zinc-900">
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Nenhum ranking foi encontrado no momento</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>