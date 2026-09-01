<div x-data="{ activeRanking: 0 }">
    <div class="flex flex-wrap gap-2 mb-6 border-b border-zinc-800 pb-4">
        <?php $_i = $rankings;

        if (count($_i ?? []) > 0): foreach ($rankings as $key => $ranking): ?>
        <button
            type="button"
            @click="activeRanking = <?= e($key) ?>"
            :class="activeRanking === <?= e($key) ?> ? 'text-zinc-100 border-zinc-500 bg-zinc-900' : 'text-zinc-500 border-transparent hover:text-zinc-300'"
            class="text-xs font-bold px-4 py-2 border transition-all duration-300 rounded-sm uppercase tracking-wider"
            view="<?= e($key) ?>">
            <?= e($ranking['title']) ?>
        </button>
        <?php endforeach;
        else: ?> <?php endif; ?>
    </div>

    <div class="relative">
        <?php $_i = $rankings;

        if (count($_i ?? []) > 0): foreach ($rankings as $key => $group): ?>
        <div
            x-show="activeRanking === <?= e($key) ?>"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-2">
            <?php $_i = $group['rankings'];

            if (count($_i ?? []) > 0): foreach ($group['rankings'] as $rank): ?>
            <div
                class="group relative bg-zinc-900 border border-zinc-800 p-5 flex flex-col items-center transition-all duration-300 hover:border-zinc-700 hover:bg-zinc-900/80">
                <div class="relative mb-6">
                    <div class="relative z-10 flex items-center justify-center">
                        <?php if ($rank['type'] == 'char'): ?>
                        <img src="<?= e($rank['avatar']) ?>" class="w-20 h-20 object-contain drop-shadow-2xl" />
                        <?php if (!is_null($rank['guild'])): ?>
                        <a
                            href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                            class="absolute max-fit left-1/2 -translate-x-1/2 flex items-center gap-2 px-1.5 text-xs py-1 bg-zinc-900 rounded -bottom-3">
                            <?= mark($rank['gmark'], 20) ?> <?= e($rank['guild']) ?>
                        </a>
                        <?php endif; ?> <?php else: ?>
                        <div class="w-24 h-24 flex items-center justify-center filter drop-shadow-lg">
                            <?= mark($rank['gmark'], 96) ?>
                        </div>
                        <a
                            href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>"
                            class="absolute size-max left-1/2 -translate-x-1/2 flex items-center gap-2 px-1.5 text-xs py-1 bg-zinc-900 rounded -bottom-3">
                            <img
                                src="<?= e($rank['avatar']) ?>"
                                alt="<?= e($rank['master']) ?>"
                                class="w-5 h-5 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)] transform group-hover:scale-110 transition-transform duration-500"
                            />
                            <?= e($rank['master']) ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <h3 class="text-zinc-100 font-semibold text-sm mb-2 truncate w-full text-center">
                    <?php if ($rank['type'] == 'char'): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>"><?= e($rank['name']) ?></a>
                    <?php else: ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"><?= e($rank['guild']) ?></a>
                    <?php endif; ?>
                </h3>

                <div class="flex items-center gap-2 px-3 py-1 bg-zinc-950 border border-zinc-800 rounded-sm">
                    <span class="text-xs font-bold text-zinc-100"><?= e($rank['score']) ?></span>
                    <span class="text-[9px] text-zinc-500 uppercase font-black"><?= e($rank['tag']) ?></span>
                </div>
            </div>
            <?php endforeach;
            else: ?>
            <div
                class="col-span-full py-10 text-center border border-dashed border-zinc-800 text-zinc-600 text-xs italic">
                Vazio.
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach;
        else: ?>
        <div class="py-16 text-center text-zinc-600 text-sm italic">Nenhum ranking foi encontrado no momento.</div>
        <?php endif; ?>
    </div>
</div>
