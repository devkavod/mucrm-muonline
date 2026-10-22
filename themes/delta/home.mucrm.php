<?= module('slider.modal') ?>

<?php $homeSlider = module('slider.home'); ?>

<div class="space-y-4 pb-14 font-sans text-[#EAE9E5]">

    <?php if (trim((string) $homeSlider) !== ''): ?>

        <section class="overflow-hidden rounded-xl border border-white/10 bg-[#111215]">
            <?= $homeSlider ?>
        </section>

    <?php else: ?>

        <section
            class="relative isolate flex min-h-80 items-end overflow-hidden rounded-xl border border-white/10 bg-[#111215] sm:min-h-96">

            <div class="absolute inset-0 bg-cover bg-center"
                style="background-image: url('<?= e(theme_src('images/banner.png')) ?>')"></div>

            <div class="absolute inset-y-0 right-0 hidden w-2/3 bg-contain bg-right-bottom bg-no-repeat opacity-75 sm:block"
                style="background-image: url('<?= e(src('images/top_class/0.png')) ?>')"></div>

            <div class="absolute inset-0 bg-gradient-to-r from-[#08090B]/95 via-[#08090B]/65 to-[#08090B]/10"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#08090B]/70 via-transparent to-transparent"></div>

            <div class="relative z-10 max-w-lg p-6 sm:p-9">
                <p class="mb-4 text-xs font-bold uppercase tracking-widest text-[#DBB17A]">
                    <?= config('app.server.name') ?> Mu Online
                </p>

                <h1 class="text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl">
                    Sua próxima batalha começa aqui.
                </h1>

                <p class="mt-4 max-w-sm text-sm leading-6 text-[#DDD4CB]">
                    Prepare seu personagem, reúna sua guild e conquiste seu espaço em <?= config('app.server.name') ?>.
                </p>

                <p
                    class="mt-6 inline-flex border border-[#C39A68]/60 bg-black/40 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#EAC698]">
                    Disponível para Windows
                </p>
            </div>
        </section>

    <?php endif; ?>

    <section id="noticias" class="scroll-mt-24 overflow-hidden rounded-xl border border-white/10 bg-[#111215]">

        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#191A1E] px-5 py-4">
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">
                    Notícias
                </h2>
                <p class="mt-1 text-xs text-[#8B8A8D]">Atualizações e novidades do servidor</p>
            </div>

            <a href="<?= e(to('posts.all')) ?>"
                class="rounded-md border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#D7D2CD] transition-colors hover:border-[#BE9664] hover:text-white">
                Ver todas
            </a>
        </div>

        <?php if (($posts = plug('post::web@index')) && $posts->is_not_empty()): ?>

            <div class="divide-y divide-white/10">
                <?php foreach ($posts as $post): ?>
                    <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                        class="group flex flex-col gap-3 px-5 py-4 transition-colors hover:bg-white/[0.04] sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex min-w-0 flex-wrap items-center gap-x-4 gap-y-2">
                            <span
                                class="shrink-0 rounded border border-white/10 bg-white/[0.05] px-3 py-1 text-xs font-bold uppercase tracking-wide"
                                style="color: #<?= e($post->category->color_tag) ?>;">
                                <?= e($post->category->name) ?>
                            </span>

                            <div class="min-w-0">
                                <h3
                                    class="text-sm font-semibold leading-6 text-[#EBE8E4] transition-colors group-hover:text-[#E5BE8F]">
                                    <?= e($post->title) ?>
                                </h3>
                                <p class="line-clamp-1 text-xs leading-5 text-[#88878B]">
                                    <?= e($post->description) ?>
                                </p>
                            </div>
                        </div>

                        <time class="shrink-0 text-xs text-[#858388]">
                            <?= e($post->created_at->format('d/m/Y')) ?>
                        </time>
                    </a>
                <?php endforeach; ?>
            </div>

        <?php else: ?>

            <div class="px-5 py-10 text-center">
                <p class="text-sm text-[#99969A]">Nenhuma notícia publicada até o momento.</p>
            </div>

        <?php endif; ?>

    </section>

    <?php if (config('rankings.home_stats.enable')): ?>
        <section id="rankings" class="scroll-mt-24 overflow-hidden rounded-xl border border-white/10 bg-[#111215]">
            <div class="border-b border-white/10 bg-[#191A1E] px-5 py-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Rankings</h2>
                <p class="mt-1 text-xs text-[#8B8A8D]">Os maiores guerreiros</p>
            </div>

            <div class="overflow-x-auto p-3 sm:p-5">
                <?= view('hall_fame.' . config('rankings.home_stats.style'), [
                    'rankings' => plug('hall_fame::home@rankings')
                ]) ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (config('rankings.home_stats_events.enable')): ?>
        <section class="overflow-hidden rounded-xl border border-white/10 bg-[#111215]">
            <div class="border-b border-white/10 bg-[#191A1E] px-5 py-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Rankings de eventos</h2>
                <p class="mt-1 text-xs text-[#8B8A8D]">Os destaques das competições</p>
            </div>

            <div class="overflow-x-auto p-3 sm:p-5">
                <?= view('hall_fame.' . config('rankings.home_stats_events.style'), [
                    'rankings' => plug('hall_fame::home@rankings_events')
                ]) ?>
            </div>
        </section>
    <?php endif; ?>

    <?= module('market.item.home') ?>

    <?php if (config('app.castle_siege.active')): ?>
        <section id="castle-siege" class="scroll-mt-24 overflow-hidden rounded-xl border border-white/10 bg-[#111215]">
            <div class="border-b border-white/10 bg-[#191A1E] px-5 py-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Castle Siege</h2>
                <p class="mt-1 text-xs text-[#8B8A8D]">A batalha pelo domínio do castelo</p>
            </div>

            <?php if ($castle = plug('castle_siege::home@index')): ?>
                <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div class="flex min-w-0 items-center gap-4">
                        <div
                            class="flex size-20 shrink-0 items-center justify-center rounded-lg border border-[#6B5237] bg-[#1C1A19]">
                            <?= mark($castle->G_Mark, 64) ?>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#BF9D76]">Guild dominante</p>

                            <div class="mt-2 flex min-w-0 items-center gap-2">
                                <img src="<?= e(avatar($castle->Avatar)) ?>" alt="<?= e($castle->OWNER_GUILD) ?>"
                                    class="size-9 shrink-0 rounded border border-white/10 object-cover">

                                <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>"
                                    class="break-words text-lg font-bold text-white transition-colors hover:text-[#E5BF8D]">
                                    <?= e($castle->OWNER_GUILD) ?>
                                </a>
                            </div>

                            <p class="mt-2 text-xs text-[#99959A]">
                                Guild Master:
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"
                                    class="font-semibold text-[#DDC5A8] hover:text-white">
                                    <?= e($castle->G_Master) ?>
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-white/10 pt-4 sm:border-l sm:border-t-0 sm:py-2 sm:pl-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#969197]">Próxima batalha</p>
                        <p class="mt-2 text-sm font-semibold text-[#E7C59F]">
                            <?= e(config('app.castle_siege.next_battle')) ?>
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-white">O trono de Lorencia está vago</p>
                        <p class="mt-2 text-xs text-[#969197]">Nenhuma guild domina o castelo neste momento.</p>
                    </div>

                    <div class="border-t border-white/10 pt-4 sm:border-l sm:border-t-0 sm:py-1 sm:pl-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#969197]">Próxima batalha</p>
                        <p class="mt-2 text-sm font-semibold text-[#E7C59F]">
                            <?= e(config('app.castle_siege.next_battle')) ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>




    <?php if (config('app.top_class.active')): ?>

        <section x-cloak x-data="{ selectClass: 0 }" class="overflow-hidden rounded-xl border border-white/10 bg-[#111215]">

            <div class="border-b border-white/10 bg-[#191A1E] px-5 py-4">

                <h2 class="text-sm font-bold uppercase tracking-wider text-white">
                    Top Class
                </h2>

                <p class="mt-1 text-xs text-[#8B8A8D]">
                    Os melhores jogadores de cada classe
                </p>

            </div>

            <div class="relative isolate h-80 overflow-hidden bg-[#0E0F11]">

                <div class="absolute inset-0 bg-cover bg-center opacity-60"
                    style="background-image: url('<?= e(src('images/top_class/background.jpg')) ?>')">
                </div>

                <div class="pointer-events-none absolute inset-0 overflow-hidden">

                    <?php for ($i = 0; $i < 5; $i++): ?>

                        <img src="<?= e(src('images/top_class/' . $i . '.png')) ?>" alt="" x-show="selectClass === <?= $i ?>"
                            x-transition.opacity.duration.200ms x-cloak
                            class="absolute left-0 top-0 h-full w-auto max-w-none object-contain object-top" />

                    <?php endfor; ?>

                </div>

                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-r from-transparent via-[#0E0F11]/65 to-[#0E0F11]/95">
                </div>

                <div class="relative z-10 flex h-full flex-col items-end justify-between gap-4 p-4 sm:p-6">

                    <div class="flex flex-wrap justify-end gap-1.5 sm:gap-2">

                        <?php for ($i = 0; $i < 5; $i++): ?>

                            <button type="button" @click="selectClass = <?= $i ?>" :aria-pressed="selectClass === <?= $i ?>"
                                :class="selectClass === <?= $i ?>
                                ? 'border-[#CFA471] bg-[#33291F]'
                                : 'border-white/15 bg-[#17181B]/90 hover:border-[#CFA471] hover:bg-[#252321]'"
                                class="group relative size-10 shrink-0 cursor-pointer overflow-hidden rounded-md border transition-colors sm:size-12"
                                aria-label="Selecionar classe <?= $i + 1 ?>">

                                <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" alt=""
                                    class="h-full w-full object-top transition-transform duration-200 group-hover:scale-110" />

                                <span x-show="selectClass === <?= $i ?>"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-0.5 bg-[#CFA471]">
                                </span>

                            </button>

                        <?php endfor; ?>

                    </div>

                    <div class="relative h-32 w-full sm:max-w-xs">

                        <?php foreach ($top_class as $key => $class): ?>

                            <div x-show="selectClass === <?= (int) $key ?>" x-cloak class="absolute inset-0">

                                <?php if ($class): ?>

                                    <div
                                        class="flex h-full flex-col justify-center rounded-lg border border-white/15 bg-[#151619]/95 p-4">

                                        <div class="flex items-center justify-between gap-3">

                                            <span
                                                class="min-w-0 truncate text-xs font-bold uppercase tracking-wider text-[#D4AD7D]">
                                                <?= e(config('character.classes.' . $class->Class . '.name')) ?>
                                            </span>

                                            <span class="shrink-0 text-xs text-[#A19CA1]">
                                                <?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?> resets
                                            </span>

                                        </div>

                                        <div class="mt-4 flex items-center gap-3 border-t border-white/10 pt-4">

                                            <img src="<?= e(avatar($class->Avatar)) ?>" alt="<?= e($class->Name) ?>"
                                                class="size-12 shrink-0 rounded border border-white/15 object-cover" />

                                            <div class="min-w-0">

                                                <p class="text-xs text-[#989399]">
                                                    Líder da categoria
                                                </p>

                                                <a href="<?= e(to('profile.show', [
                                                    'type' => 'char',
                                                    'name' => $class->Name
                                                ])) ?>"
                                                    class="block truncate text-base font-bold text-white transition-colors hover:text-[#E5BF8D]">

                                                    <?= e($class->Name) ?>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                <?php else: ?>

                                    <div
                                        class="flex h-full items-center justify-center rounded-lg border border-white/15 bg-[#151619]/95 p-5 text-center">

                                        <p class="text-sm text-[#A6A2A6]">
                                            Sem registros para esta classe.
                                        </p>

                                    </div>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </section>

    <?php endif; ?>



</div>