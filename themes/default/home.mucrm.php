<?= module('slider.home') ?>
<?= module('slider.modal') ?>

<div class="space-y-2 font-sans select-none">
    <div class="border border-zinc-900 rounded overflow-hidden bg-zinc-950">
        <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
            <?= view('_components.web.title', ['title' => 'Últimas Notícias']) ?>
            <a href="<?= e(to('posts.all')) ?>"
                class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wider text-zinc-500 transition-colors hover:text-blue-400">
                <span>Ver todas</span>
            </a>
        </div>

        <div class="p-2">
            <div class="space-y-1.5">
                <?php if (($posts = plug('post::web@index')) && $posts->is_not_empty()): ?>
                    <?php foreach ($posts as $post): ?>
                        <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                            class="group relative block bg-zinc-950 py-1 px-2 transition-all hover:bg-blue-900/10">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex-1 space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span style="color: #<?= e($post->category->color_tag) ?>;"
                                            class="text-xs font-medium uppercase">
                                            [<?= e($post->category->name) ?>]
                                        </span>
                                        <h4 class="text-xs font-medium text-white transition-colors group-hover:text-blue-200">
                                            <?= e($post->title) ?>
                                        </h4>
                                    </div>
                                    <p class="line-clamp-2 text-xs leading-relaxed text-zinc-400">
                                        <?= e($post->description) ?>
                                    </p>
                                </div>

                                <div class="flex shrink-0 items-center gap-3 pt-0.5">
                                    <span class=" text-xs font-semibold text-zinc-600 group-hover:text-zinc-400 transition-colors">
                                        <?= e($post->created_at->format('d/m/Y H:i')) ?>
                                    </span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="bg-zinc-900/30 p-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Nenhuma notícia publicada ainda</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (config('rankings.home_stats.enable')): ?>
        <div class="border border-zinc-900 rounded overflow-hidden bg-zinc-950">
            <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
                <?= view('_components.web.title', ['title' => 'Rankings']) ?>
            </div>
            <div class="p-4">
                <?= view('hall_fame.' . config('rankings.home_stats.style'), ['rankings' => plug('hall_fame::home@rankings')]) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (config('rankings.home_stats_events.enable')): ?>
        <div class="border border-zinc-900 rounded overflow-hidden bg-zinc-950">
            <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
                <?= view('_components.web.title', ['title' => 'Rankings de Eventos']) ?>
            </div>
            <div class="p-4">
                <?= view('hall_fame.' . config('rankings.home_stats_events.style'), ['rankings' => plug('hall_fame::home@rankings_events')]) ?>
            </div>
        </div>
    <?php endif; ?>

    <?= module('market.item.home') ?>

    <?php if (config('app.castle_siege.active')): ?>
        <div class="border border-zinc-900 bg-zinc-950">
            <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
                <?= view('_components.web.title', ['title' => 'Castle Siege']) ?>
            </div>

            <div class="p-4">
                <?php if ($castle = plug('castle_siege::home@index')): ?>
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border border-zinc-900 bg-zinc-900/30 p-4">
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <div class="shrink-0 border border-zinc-800 bg-zinc-950 p-2 shadow-inner">
                                <?= mark($castle->G_Mark, 64) ?>
                            </div>

                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Dono do Castelo</span>
                                    <span class="h-[1px] w-8 bg-zinc-800"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <img src="<?= e(avatar($castle->Avatar)) ?>" alt="<?= e($castle->OWNER_GUILD) ?>" class="h-5 w-5 rounded-none border border-zinc-800 object-cover" />
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>"
                                        class="text-base font-bold text-white transition-colors hover:text-blue-300">
                                        <?= e($castle->OWNER_GUILD) ?>
                                    </a>
                                </div>
                                <div class="text-xs">
                                    <span class="text-zinc-500">Guild Master:</span>
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"
                                        class="font-semibold text-zinc-300 hover:text-white transition-colors">
                                        <?= e($castle->G_Master) ?>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="w-full sm:w-auto border-t sm:border-t-0 sm:border-l border-zinc-900 pt-3 sm:pt-0 sm:pl-4 text-left sm:text-right">
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-zinc-500">Próxima Batalha</span>
                            <span class="text-xs  font-bold text-white"><?= e(config('app.castle_siege.next_battle')) ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="border border-zinc-900 bg-zinc-900/30 p-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">O trono de Lorencia está vago</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (config('app.top_class.active')): ?>
        <div x-cloak class="border border-zinc-900 bg-zinc-950" x-data="{ selectClass: 0, imageSelect: '0' }">
            <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
                <?= view('_components.web.title', ['title' => 'Top Class']) ?>
            </div>

            <div class="relative overflow-hidden bg-cover bg-center"
                style="background-image: url('<?= e(src('images/top_class/background.jpg')) ?>')">
                <div class="min-h-[260px] bg-gradient-to-t from-zinc-950 via-zinc-950/60 to-transparent p-4 flex flex-col justify-between"
                    :style="`background-image: url('<?= e(src('images/top_class')) ?>/${imageSelect}.png'); background-position: left bottom; background-repeat: no-repeat;`">

                    <div class="flex justify-end items-center gap-1.5 z-10">
                        <button @click="selectClass = 0; imageSelect = '0'"
                            :class="selectClass == 0 ? 'border-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)] opacity-100' : 'border-zinc-800 opacity-60 hover:opacity-100'"
                            class="group relative h-11 w-11 border bg-zinc-950 p-0.5 transition-all">
                            <img src="<?= e(src('images/top_class/0-icon.png')) ?>" class="h-full w-full object-cover" />
                        </button>

                        <button @click="selectClass = 1; imageSelect = '1'"
                            :class="selectClass == 1 ? 'border-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)] opacity-100' : 'border-zinc-800 opacity-60 hover:opacity-100'"
                            class="group relative h-11 w-11 border bg-zinc-950 p-0.5 transition-all">
                            <img src="<?= e(src('images/top_class/1-icon.png')) ?>" class="h-full w-full object-cover" />
                        </button>

                        <button @click="selectClass = 2; imageSelect = '2'"
                            :class="selectClass == 2 ? 'border-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)] opacity-100' : 'border-zinc-800 opacity-60 hover:opacity-100'"
                            class="group relative h-11 w-11 border bg-zinc-950 p-0.5 transition-all">
                            <img src="<?= e(src('images/top_class/2-icon.png')) ?>" class="h-full w-full object-cover" />
                        </button>

                        <button @click="selectClass = 3; imageSelect = '3'"
                            :class="selectClass == 3 ? 'border-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)] opacity-100' : 'border-zinc-800 opacity-60 hover:opacity-100'"
                            class="group relative h-11 w-11 border bg-zinc-950 p-0.5 transition-all">
                            <img src="<?= e(src('images/top_class/3-icon.png')) ?>" class="h-full w-full object-cover" />
                        </button>

                        <button @click="selectClass = 4; imageSelect = '4'"
                            :class="selectClass == 4 ? 'border-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)] opacity-100' : 'border-zinc-800 opacity-60 hover:opacity-100'"
                            class="group relative h-11 w-11 border bg-zinc-950 p-0.5 transition-all">
                            <img src="<?= e(src('images/top_class/4-icon.png')) ?>" class="h-full w-full object-cover" />
                        </button>
                    </div>

                    <div class="flex justify-end z-10 mt-6">
                        <?php foreach ($top_class as $key => $class): ?>
                            <div x-show="selectClass == <?= e($key) ?>" class="w-full max-w-xs">
                                <?php if ($class): ?>
                                    <div class="border border-zinc-800 bg-zinc-950/90 p-3 shadow-2xl backdrop-blur-sm">
                                        <div class="flex items-center justify-between border-b border-zinc-900 pb-2 mb-2.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-400">
                                                <?= e(config('character.classes.' . $class->Class . '.name')) ?>
                                            </span>
                                            <span class=" text-xs font-bold text-white">
                                                <?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?> <span class="text-[10px] text-zinc-500 uppercase font-sans font-medium">RR</span>
                                            </span>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            <img src="<?= e(avatar($class->Avatar)) ?>" alt="<?= e($class->Name) ?>"
                                                class="h-12 w-12 border border-zinc-800 object-cover" />
                                            <div class="min-w-0 flex-1">
                                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $class->Name])) ?>"
                                                    class="block truncate text-sm font-bold text-white transition-colors hover:text-blue-300">
                                                    <?= e($class->Name) ?>
                                                </a>
                                                <span class="text-[10px] font-medium text-zinc-500 uppercase tracking-wider block">Líder da Categoria</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="border border-zinc-900 bg-zinc-950/90 p-4 text-center">
                                        <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Sem registros para esta classe</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>