<?= module('slider.home') ?>
<?= module('slider.modal') ?>

<div class="bg-zinc-950 text-zinc-400">
    <div class="relative">
        <?= view('components.web.title', ['title' => 'Últimas Notícias']) ?>
        <a href="<?= e(to('posts.all')) ?>"
            class="absolute top-1/2 -translate-y-1/2 right-4 text-zinc-400 hover:text-zinc-300 text-sm font-medium">
            <i data-lucide="plus-circle"></i>
        </a>
    </div>
    <div class="p-4 space-y-2">
        <?php if (($posts = plug('post::web@index')) && $posts->is_not_empty()): ?>
            <?php foreach ($posts as $post): ?>
                <div class="flex items-center">
                    <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                        class="group flex-1 flex-col gap-2 p-4 bg-zinc-900/30 rounded-lg border border-zinc-800 hover:border-zinc-700 hover:bg-zinc-800/40 transition-all duration-300">
                        <div class="flex justify-between items-start gap-4">
                            <p class="text-sm text-zinc-100 font-semibold leading-tight">
                                <span style="color: #<?= e($post->category->color_tag) ?>;" class="mr-1.5 opacity-90">
                                    [<?= e($post->category->name) ?>]
                                </span>
                                <?= e($post->title) ?>
                            </p>

                            <span class="text-[10px] text-zinc-500 font-medium whitespace-nowrap pt-0.5">
                                <?= e($post->created_at->format('d/m/Y H:i')) ?>
                            </span>
                        </div>

                        <p
                            class="text-xs text-zinc-400 line-clamp-2 leading-relaxed opacity-80 group-hover:opacity-100 transition-opacity">
                            <?= e($post->description) ?>
                        </p>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="bg-yellow-500/10 border border-yellow-800 rounded-xl p-2">
                <p class="text-center text-yellow-100 text-sm font-semibold flex items-center justify-center gap-2">
                    Nenhuma notícia publicada ainda
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (config('rankings.home_stats.enable')): ?>
    <div class="bg-zinc-950 text-zinc-400">
        <?= view('components.web.title', ['title' => 'Rankings']) ?>
        <div class="p-4">
            <?= view('hall_fame.' . config('rankings.home_stats.style'), ['rankings' => plug('hall_fame::home@rankings')]) ?>
        </div>
    </div>
<?php endif; ?>

<?php if (config('rankings.home_stats_events.enable')): ?>
    <div class="bg-zinc-950 text-zinc-400">
        <?= view('components.web.title', ['title' => 'Rankings de eventos']) ?>
        <div class="p-4">
            <?= view('hall_fame.' . config('rankings.home_stats_events.style'), ['rankings' => plug('hall_fame::home@rankings_events')]) ?>
        </div>
    </div>
<?php endif; ?>

<?= module('market.item.home') ?>

<?php if (config('app.castle_siege.active')): ?>
    <div class="bg-zinc-950 text-zinc-400 border border-zinc-900/50">
        <?= view('components.web.title', ['title' => 'Castle Siege']) ?>

        <div class="p-4">
            <?php if ($castle = plug('castle_siege::home@index')): ?>
                <div class="flex items-center gap-4 bg-zinc-900/30 p-4 rounded-sm border border-zinc-900">
                    <div class="flex-shrink-0 bg-zinc-950 p-2 border border-zinc-800 shadow-inner">
                        <?= mark($castle->G_Mark, 96) ?>
                    </div>

                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <span class="text-xs uppercase tracking-wider text-zinc-500 font-medium">Atual Dono</span>
                            <span class="h-[1px] flex-1 bg-zinc-800"></span>
                        </div>

                        <div class="text-xl flex items-center gap-1 font-semibold text-zinc-200 truncate leading-tight mt-2">
                            <img src="<?= e(avatar($castle->Avatar)) ?>" alt="<?= e($castle->OWNER_GUILD) ?>" class="w-5 h-5 rounded" />
                            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>">
                                <?= e($castle->OWNER_GUILD) ?>
                            </a>
                        </div>

                        <div class="flex gap-4 mt-2 text-sm">
                            <div class="flex items-center gap-1">
                                <span class="text-zinc-500">Lord:</span>
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"
                                    class="text-zinc-300"><?= e($castle->G_Master) ?></a>
                            </div>
                        </div>
                    </div>

                    <div class="hidden md:block">
                        <div
                            class="px-3 py-1 border border-amber-900/30 bg-amber-950/10 text-amber-600 text-[10px] uppercase font-bold tracking-widest rounded-full">
                            <?= e(config('app.castle_siege.next_battle')) ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-6 border border-dashed border-zinc-900">
                    <p class="text-zinc-600 text-sm">O trono do castelo está vazio...</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (config('app.top_class.active')): ?>
    <div x-cloak class="bg-zinc-950 text-zinc-400" x-data="{ selectClass: 0, imageSelect: '0' }">
        <?= view('components.web.title', ['title' => 'Top Class']) ?>

        <div class="bg-[url('<?= e(src('images/top_class/background.jpg')) ?>')] bg-cover bg-center bg-no-repeat">
            <div class="p-4 bg-cover bg-center bg-no-repeat"
                :style="`background-image: url('<?= e(src('images/top_class')) ?>/${imageSelect}.png');`">

                <div class="flex justify-end items-center gap-2 mb-4">
                    <button @click="selectClass = 0; imageSelect = '0'"
                        :class="selectClass == 0 ? 'grayscale-0' : 'grayscale'" class="group hover:cursor-pointer relative">
                        <img src="<?= e(src('images/top_class/0-icon.png')) ?>" class="w-[50px] h-[50px] object-cover" />
                        <span
                            class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-zinc-950 text-[10px] text-zinc-400 font-bold px-2 py-1 rounded border border-zinc-800 tracking-wider whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 z-10">
                            Dark Wizard/Soul Master
                        </span>
                    </button>

                    <button @click="selectClass = 1; imageSelect = '1'"
                        :class="selectClass == 1 ? 'grayscale-0' : 'grayscale'" class="group hover:cursor-pointer relative">
                        <img src="<?= e(src('images/top_class/1-icon.png')) ?>" class="w-[50px] h-[50px] object-cover" />
                        <span
                            class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-zinc-950 text-[10px] text-zinc-400 font-bold px-2 py-1 rounded border border-zinc-800 tracking-wider whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 z-10">
                            Dark Knight/Blade Knight
                        </span>
                    </button>

                    <button @click="selectClass = 2; imageSelect = '2'"
                        :class="selectClass == 2 ? 'grayscale-0' : 'grayscale'" class="group hover:cursor-pointer relative">
                        <img src="<?= e(src('images/top_class/2-icon.png')) ?>" class="w-[50px] h-[50px] object-cover" />
                        <span
                            class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-zinc-950 text-[10px] text-zinc-400 font-bold px-2 py-1 rounded border border-zinc-800 tracking-wider whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 z-10">
                            Fairy Elf/Muse Elf
                        </span>
                    </button>

                    <button @click="selectClass = 3; imageSelect = '3'"
                        :class="selectClass == 3 ? 'grayscale-0' : 'grayscale'" class="group hover:cursor-pointer relative">
                        <img src="<?= e(src('images/top_class/3-icon.png')) ?>" class="w-[50px] h-[50px] object-cover" />
                        <span
                            class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-zinc-950 text-[10px] text-zinc-400 font-bold px-2 py-1 rounded border border-zinc-800 tracking-wider whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 z-10">
                            Magic Gladiator
                        </span>
                    </button>

                    <button @click="selectClass = 4; imageSelect = '4'"
                        :class="selectClass == 4 ? 'grayscale-0' : 'grayscale'" class="group hover:cursor-pointer relative">
                        <img src="<?= e(src('images/top_class/4-icon.png')) ?>" class="w-[50px] h-[50px] object-cover" />
                        <span
                            class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-zinc-950 text-[10px] text-zinc-400 font-bold px-2 py-1 rounded border border-zinc-800 tracking-wider whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 z-10">
                            Dark Lord
                        </span>
                    </button>
                </div>

                <div class="h-52">
                    <?php foreach ($top_class as $key => $class): ?>
                        <div x-show="selectClass == <?= e($key) ?>">
                            <?php if ($class): ?>
                                <div class="flex justify-end p-4">
                                    <div
                                        class="bg-zinc-950/80 p-4 rounded border border-zinc-800/50 backdrop-blur-sm min-w-[280px]">

                                        <div class="flex items-center gap-2 mb-3">
                                            <span class="text-xs uppercase tracking-wider text-amber-500 font-bold"><?= e(config('character.classes.' . $class->Class . '.name')) ?></span>
                                            <span class="h-[1px] flex-1 bg-zinc-800"></span>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <img src="<?= e(avatar($class->Avatar)) ?>" alt="<?= e($class->Name) ?>"
                                                class="w-20 h-20 rounded border-2 border-zinc-700 object-cover" />

                                            <div class="flex flex-col gap-1">
                                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $class->Name])) ?>"
                                                    class="text-xl font-semibold text-zinc-200 hover:underline transition-colors duration-200 cursor-pointer truncate max-w-[150px]">
                                                    <?= e($class->Name) ?>
                                                </a>
                                                <div>
                                                    <span
                                                        class="px-2 py-0.5 border border-amber-900/30 bg-amber-950/30 text-amber-500 text-[11px] uppercase font-bold tracking-widest rounded">
                                                        <?= e($class->resets ?? 0) ?> <small
                                                            class="text-zinc-300 capitalize font-normal">Resets</small>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            <?php else: ?>
                                <div
                                    class="text-center w-64 mt-6 float-right py-6 bg-zinc-950/60 backdrop-blur-sm border border-dashed border-zinc-800 rounded">
                                    <p class="text-zinc-500 text-sm">Esta classe não possui jogador.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>