<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => $ranking['title'] ?? '']) ?>
    </div>
    <div class="p-4 space-y-8">
        <?= view('ranking.links') ?>

        <div class="space-y-2">
            <?php if (count($ranking['rankings'] ?? []) > 0): foreach ($ranking['rankings'] as $rank): ?>
                    <div
                        class="group flex items-center justify-between gap-4 relative bg-zinc-900 border border-zinc-800 p-3 transition-all duration-300 hover:border-zinc-700 hover:bg-zinc-900/80">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <div
                                    class="absolute inset-0 bg-zinc-100/5 blur-xl rounded-full scale-125 group-hover:bg-zinc-100/10 transition-colors">
                                </div>

                                <div class="relative z-10 flex items-center justify-center">
                                    <span class="text-xs font-semibold px-2 py-0.5 mr-2 rounded bg-zinc-900/90 border border-zinc-800 text-zinc-400">
                                        #<?= e($rank['count']) ?> <?=  $rank['strength'] ?>
                                    </span>
                                    <?php if ($rank['type'] == 'char'): ?>
                                        <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['name']) ?>"
                                            class="w-8 h-8 object-contain drop-shadow-[0_5px_10px_rgba(0,0,0,0.5)] transform group-hover:scale-110 transition-transform duration-500" />
                                    <?php else: ?>
                                        <div class="w-8 h-8 flex items-center justify-center filter drop-shadow-lg">
                                            <?= mark($rank['gmark'], 24) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <h3 class="text-zinc-100 font-semibold text-sm tracking-tight truncate max-w-[120px]">
                                <?php if ($rank['type'] == 'char'): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>"><?= e($rank['name']) ?></a>
                                <?php else: ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"><?= e($rank['guild']) ?></a>
                                <?php endif; ?>
                            </h3>
                            <?php if ($rank['type'] == 'char'): ?> <?php if (!is_null($rank['guild'])): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                                        class="pl-2 border-l border-zinc-700 flex items-center gap-1">
                                        <?= mark($rank['gmark'], 20) ?> <?= e($rank['guild']) ?>
                                    </a>
                                <?php endif; ?> <?php else: ?>
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>"
                                    class="pl-2 border-l border-zinc-700 flex items-center gap-1">
                                    <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['master']) ?>"
                                        class="w-5 h-5 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)] transform group-hover:scale-110 transition-transform duration-500" />
                                    <?= e($rank['master']) ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center gap-2 px-3 py-1 bg-zinc-950 border border-zinc-800 rounded-sm">
                            <span class="text-xs font-bold text-zinc-100"><?= e($rank['score']) ?></span>
                            <span class="text-[9px] text-zinc-500 uppercase font-black tracking-tighter"><?= e($ranking['tag']) ?></span>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <div class="col-span-full py-16 text-center border border-dashed border-zinc-800  rounded">
                    <i data-lucide="trophy" class="w-8 h-8 mx-auto text-zinc-800 mb-4"></i>
                    <p class="text-zinc-600 text-sm font-medium">Nenhum ranking foi encontrado no momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>