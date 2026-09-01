<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php $_i = $rankings;

    if (count($_i ?? []) > 0): foreach ($rankings as $ranking): ?>
    <div class="space-y-2">
        <h1 class="text-xs text-zinc-500 font-bold group-hover:text-zinc-300 transition-colors">
            <?= e($ranking['title']) ?>
        </h1>
        <?php $_i = $ranking['rankings'];

        if (count($_i ?? []) > 0): foreach ($ranking['rankings'] as $ranking): ?>
        <div
            class="group flex items-center justify-between gap-4 relative bg-zinc-900 border border-zinc-800 p-3 transition-all duration-300 hover:border-zinc-700 hover:bg-zinc-900/80">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div
                        class="absolute inset-0 bg-zinc-100/5 blur-xl rounded-full scale-125 group-hover:bg-zinc-100/10 transition-colors"></div>

                    <div class="relative z-10 flex items-center justify-center">
                        <?php if ($ranking['type'] == 'char'): ?>
                        <img
                            src="<?= e($ranking['avatar']) ?>"
                            alt="<?= e($ranking['name']) ?>"
                            class="w-8 h-8 object-contain drop-shadow-[0_5px_10px_rgba(0,0,0,0.5)] transform group-hover:scale-110 transition-transform duration-500"
                        />
                        <?php else: ?>
                        <div class="w-8 h-8 flex items-center justify-center filter drop-shadow-lg">
                            <?= mark($ranking['gmark'], 24) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <h3 class="text-zinc-100 font-semibold text-sm tracking-tight truncate max-w-[120px]">
                    <?php if ($ranking['type'] == 'char'): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $ranking['name']])) ?>"><?= e($ranking['name']) ?></a>
                    <?php else: ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $ranking['guild']])) ?>"><?= e($ranking['guild']) ?></a>
                    <?php endif; ?>
                </h3>
            </div>

            <div class="flex items-center gap-2 px-3 py-1 bg-zinc-950 border border-zinc-800 rounded-sm">
                <span class="text-xs font-bold text-zinc-100"><?= e($ranking['score']) ?></span>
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
    <?php endforeach;
    else: ?>
    <div class="col-span-full py-16 text-center border border-dashed border-zinc-800 rounded-xl">
        <i data-lucide="trophy" class="w-8 h-8 mx-auto text-zinc-800 mb-4"></i>
        <p class="text-zinc-600 text-sm font-medium">Nenhum ranking foi encontrado no momento.</p>
    </div>
    <?php endif; ?>
</div>
