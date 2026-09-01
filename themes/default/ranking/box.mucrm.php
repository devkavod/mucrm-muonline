<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => $ranking['title'] ?? '']) ?>
    <div class="p-4 space-y-8">
        <?= view('ranking.links') ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
            <?php $_i = $ranking['rankings'];

    if (count($_i ?? []) > 0): foreach ($ranking['rankings'] as $rank): ?>
            <div
                class="group relative bg-zinc-900 border border-zinc-800 p-5 flex flex-col items-center transition-all duration-300 hover:border-zinc-700 hover:bg-zinc-900/80">
                <span
                    class="absolute text-xs -top-3 px-2 py-0.5 rounded border border-zinc-700 bg-zinc-900 left-1/2 transform -translate-x-1/2 text-zinc-400"><?= e($rank['count']) ?></span>

                <div class="relative mb-6">
                    <div
                        class="absolute inset-0 bg-zinc-100/5 blur-3xl rounded-full scale-150 group-hover:bg-zinc-100/10 transition-colors">
                    </div>

                    <div class="relative z-10 flex items-center justify-center">
                        <?php if ($rank['type'] == 'char'): ?>
                        <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['name']) ?>"
                            class="w-24 h-24 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)] transform group-hover:scale-110 transition-transform duration-500" />
                        <?php if (!is_null($rank['guild'])): ?>
                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                            class="absolute max-fit left-1/2 -translate-x-1/2 flex items-center gap-2 px-1.5 text-xs py-1 bg-zinc-900 rounded -bottom-3">
                            <?= mark($rank['gmark'], 20) ?> <?= e($rank['guild']) ?>
                        </a>
                        <?php endif; ?>
                        <?php else: ?>
                        <div class="w-24 h-24 flex items-center justify-center filter drop-shadow-lg">
                            <?= mark($rank['gmark'], 96) ?>
                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>"
                                class="absolute size-max left-1/2 -translate-x-1/2 flex items-center gap-2 px-1.5 text-xs py-1 bg-zinc-900 rounded -bottom-3">
                                <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['master']) ?>"
                                    class="w-5 h-5 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)] transform group-hover:scale-110 transition-transform duration-500" />
                                <?= e($rank['master']) ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <h3 class="text-zinc-100 font-bold text-base mb-1 tracking-tight truncate w-full text-center">
                    <?php if ($rank['type'] == 'char'): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>"><?= e($rank['name']) ?></a>
                    <?php else: ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"><?= e($rank['guild']) ?></a>
                    <?php endif; ?>
                </h3>

                <div class="flex items-center gap-2 px-3 py-1 bg-zinc-950 border border-zinc-800 rounded-full">
                    <span class="text-xs font-bold text-zinc-100"><?= e($rank['score']) ?></span>
                    <span class="text-[9px] text-zinc-500 uppercase font-black tracking-tighter"><?= e($ranking['tag']) ?></span>
                </div>
            </div>
            <?php endforeach;
    else: ?>
            <div class="col-span-full py-16 text-center border border-dashed border-zinc-800 rounded-xl">
                <i data-lucide="trophy" class="w-8 h-8 mx-auto text-zinc-800 mb-4"></i>
                <p class="text-zinc-600 text-sm font-medium">Nenhum ranking foi encontrado no momento.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>