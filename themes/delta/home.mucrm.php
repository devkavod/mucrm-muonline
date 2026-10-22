
<?= module('slider.modal') ?>

<?php $homeSlider = module('slider.home'); ?>

<div class="space-y-4 pb-14 text-[#C5C6BE]">

    <?php if (trim((string) $homeSlider) !== ''): ?>

        <section class="overflow-hidden border border-[#3C3C39] bg-[#171717]">
            <?= $homeSlider ?>
        </section>

    <?php else: ?>

        <section class="relative isolate flex h-40 items-center overflow-hidden border border-[#3C3C39] bg-[#171717]">

            <div class="absolute inset-0 bg-cover bg-center"
                style="background-image: url('<?= e(theme_src('images/banner.png')) ?>')">
            </div>

            <div class="absolute inset-y-0 right-0 w-2/3 bg-contain bg-right-bottom bg-no-repeat"
                style="background-image: url('<?= e(src('images/top_class/0.png')) ?>')">
            </div>

            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>

            <div class="relative z-10 min-w-0 px-5 sm:px-6">

                <h1 class="break-words text-3xl font-extrabold uppercase leading-none tracking-tight text-white sm:text-5xl">
                    <?= e(config('app.server.name')) ?>
                </h1>

                <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-[#D5D5D5]">
                    Mu Online
                </p>

            </div>

        </section>

    <?php endif; ?>

    <?php if (config('rankings.home_stats.enable')): ?>

        <section id="rankings" class="scroll-mt-24 border border-[#3C3C39] bg-[#252424] p-4">

            <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Os melhores do servidor
                </h2>

            </div>

            <div class="mt-4 min-w-0 overflow-x-auto border border-[#353535] bg-[#171717] p-3">

                <?= view('hall_fame.' . config('rankings.home_stats.style'), [
                    'rankings' => plug('hall_fame::home@rankings')
                ]) ?>

            </div>

        </section>

    <?php endif; ?>

    <section id="noticias" class="scroll-mt-24 border border-[#3C3C39] bg-[#252424] p-4">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

            <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                Notícias
            </h2>

            <a href="<?= e(to('posts.all')) ?>"
                class="bg-[#092F4A] px-3 py-1.5 text-xs font-semibold uppercase text-white transition-colors hover:bg-[#176BA7]">
                Ver todas
            </a>

        </div>

        <?php if (($posts = plug('post::web@index')) && $posts->is_not_empty()): ?>

            <div class="mt-4 space-y-2">

                <?php foreach ($posts as $post): ?>

                    <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                        class="group block min-w-0 border border-[#353535] bg-[#1A1919] p-3 transition-colors hover:border-[#0D74BC] hover:bg-[#201F1F]">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <div class="min-w-0 flex-1">

                                <div class="mb-2 flex flex-wrap items-center gap-2">

                                    <span class="border border-[#3C3C39] bg-[#292929] px-2 py-1 text-xs font-semibold uppercase"
                                        style="color: #<?= e($post->category->color_tag) ?>;">
                                        <?= e($post->category->name) ?>
                                    </span>

                                    <time class="text-xs text-[#898989]">
                                        <?= e($post->created_at->format('d/m/Y')) ?>
                                    </time>

                                </div>

                                <h3 class="text-sm font-semibold text-white transition-colors group-hover:text-[#BAD8ED]">
                                    <?= e($post->title) ?>
                                </h3>

                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-[#9D9D9D]">
                                    <?= e($post->description) ?>
                                </p>

                            </div>

                            <span class="shrink-0 text-xs font-semibold uppercase text-[#0D96F1]">
                                Ler mais
                            </span>

                        </div>

                    </a>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="mt-4 border border-[#353535] bg-[#171717] px-4 py-8 text-center">

                <p class="text-sm text-[#9D9D9D]">
                    Nenhuma notícia publicada até o momento.
                </p>

            </div>

        <?php endif; ?>

    </section>

    <?php if (config('rankings.home_stats_events.enable')): ?>

        <section class="border border-[#3C3C39] bg-[#252424] p-4">

            <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Rankings de eventos
                </h2>

            </div>

            <div class="mt-4 min-w-0 overflow-x-auto border border-[#353535] bg-[#171717] p-3">

                <?= view('hall_fame.' . config('rankings.home_stats_events.style'), [
                    'rankings' => plug('hall_fame::home@rankings_events')
                ]) ?>

            </div>

        </section>

    <?php endif; ?>

    <?= module('market.item.home') ?>

    <?php if (config('app.castle_siege.active')): ?>

        <section id="castle-siege" class="scroll-mt-24 border border-[#3C3C39] bg-[#252424] p-4">

            <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Castle Siege
                </h2>

            </div>

            <div class="relative isolate mt-4 overflow-hidden border border-[#353535] bg-[#171717]">

                <div class="absolute inset-0 bg-cover bg-center opacity-30"
                    style="background-image: url('<?= e(theme_src('images/castle-siege.jpg')) ?>')">
                </div>

                <div class="absolute inset-0 bg-gradient-to-r from-[#101010]/95 via-[#101010]/70 to-[#101010]/40"></div>

                <?php if ($castle = plug('castle_siege::home@index')): ?>

                    <div class="relative flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        <div class="flex min-w-0 items-center gap-4">

                            <div class="flex size-20 shrink-0 items-center justify-center border border-[#3C3C39] bg-[#101010]">

                                <?= mark($castle->G_Mark, 64) ?>

                            </div>

                            <div class="min-w-0">

                                <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                    Guild dominante
                                </p>

                                <div class="mt-3 flex min-w-0 items-center gap-3">

                                    <img src="<?= e(avatar($castle->Avatar)) ?>"
                                        alt="<?= e($castle->OWNER_GUILD) ?>"
                                        class="size-10 shrink-0 border border-[#3C3C39] bg-[#171717] object-cover" />

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'guild',
                                        'name' => $castle->OWNER_GUILD
                                    ])) ?>"
                                        class="min-w-0 break-words text-base font-bold text-[#BAD8ED] transition-colors hover:text-white">

                                        <?= e($castle->OWNER_GUILD) ?>

                                    </a>

                                </div>

                                <p class="mt-3 text-xs text-[#9D9D9D]">

                                    Guild Master:

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'char',
                                        'name' => $castle->G_Master
                                    ])) ?>"
                                        class="font-semibold text-white transition-colors hover:text-[#BAD8ED]">

                                        <?= e($castle->G_Master) ?>

                                    </a>

                                </p>

                            </div>

                        </div>

                        <div class="border-t border-[#3C3C39] pt-4 sm:border-l sm:border-t-0 sm:py-3 sm:pl-5">

                            <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                Próxima batalha
                            </p>

                            <p class="mt-2 text-sm font-bold text-[#FFD400]">
                                <?= e(config('app.castle_siege.next_battle')) ?>
                            </p>

                        </div>

                    </div>

                <?php else: ?>

                    <div class="relative flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        <div class="min-w-0">

                            <h3 class="text-sm font-semibold text-white">
                                O trono de Lorencia está vago
                            </h3>

                            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                                Nenhuma guild domina o castelo neste momento.
                            </p>

                        </div>

                        <div class="border-t border-[#3C3C39] pt-4 sm:border-l sm:border-t-0 sm:py-2 sm:pl-5">

                            <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                Próxima batalha
                            </p>

                            <p class="mt-2 text-sm font-bold text-[#FFD400]">
                                <?= e(config('app.castle_siege.next_battle')) ?>
                            </p>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if (config('app.top_class.active')): ?>

        <section x-data="{ selectClass: 0 }"
            class="border border-[#3C3C39] bg-[#252424] p-4">

            <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Top Class
                </h2>

            </div>

            <div class="relative isolate mt-4 min-h-80 overflow-hidden border border-[#353535] bg-[#101010]">

                <div class="absolute inset-0 bg-cover bg-center opacity-50"
                    style="background-image: url('<?= e(src('images/top_class/background.jpg')) ?>')">
                </div>

                <div class="pointer-events-none absolute inset-0 overflow-hidden">

                    <?php for ($i = 0; $i < 5; $i++): ?>

                        <img
                            src="<?= e(src('images/top_class/' . $i . '.png')) ?>"
                            alt=""
                            x-show="selectClass === <?= $i ?>"
                            x-transition.opacity.duration.200ms
                            x-cloak
                            class="absolute bottom-0 left-0 h-full w-auto max-w-none object-contain object-bottom" />

                    <?php endfor; ?>

                </div>

                <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-transparent via-[#101010]/60 to-[#101010]/95"></div>

                <div class="relative z-10 flex min-h-80 flex-col items-end justify-between gap-5 p-4 sm:p-5">

                    <div class="flex flex-wrap justify-end gap-1 sm:gap-2">

                        <?php for ($i = 0; $i < 5; $i++): ?>

                            <button
                                type="button"
                                @click="selectClass = <?= $i ?>"
                                :aria-pressed="selectClass === <?= $i ?>"
                                :class="selectClass === <?= $i ?>
                                    ? 'border-[#0D74BC] bg-[#092F4A]'
                                    : 'border-[#3C3C39] bg-[#171717] hover:border-[#0D74BC] hover:bg-[#252525]'"
                                class="group relative size-10 shrink-0 cursor-pointer overflow-hidden border transition-colors sm:size-12"
                                aria-label="Selecionar classe <?= $i + 1 ?>">

                                <img
                                    src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>"
                                    alt=""
                                    class="h-full w-full object-contain transition-transform duration-200 group-hover:scale-110" />

                                <span x-show="selectClass === <?= $i ?>"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-0.5 bg-[#0D74BC]">
                                </span>

                            </button>

                        <?php endfor; ?>

                    </div>

                    <div class="relative h-36 w-full sm:max-w-xs">

                        <?php foreach (($top_class ?? []) as $key => $class): ?>

                            <div x-show="selectClass === <?= (int) $key ?>"
                                x-cloak
                                class="absolute inset-0">

                                <?php if ($class): ?>

                                    <div class="flex h-full flex-col justify-center border border-[#3C3C39] bg-[#171717]/95 p-4">

                                        <div class="flex items-center justify-between gap-3">

                                            <span class="min-w-0 truncate text-xs font-bold uppercase text-[#BAD8ED]">

                                                <?= e(config('character.classes.' . $class->Class . '.name')) ?>

                                            </span>

                                            <span class="shrink-0 text-xs text-[#A3A3A3]">

                                                <?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?>
                                                resets

                                            </span>

                                        </div>

                                        <div class="mt-3 flex items-center gap-3 border-t border-[#3C3C39] pt-3">

                                            <img src="<?= e(avatar($class->Avatar)) ?>"
                                                alt="<?= e($class->Name) ?>"
                                                class="size-12 shrink-0 border border-[#3C3C39] bg-[#252525] object-cover" />

                                            <div class="min-w-0">

                                                <p class="text-xs text-[#9D9D9D]">
                                                    Líder da categoria
                                                </p>

                                                <a href="<?= e(to('profile.show', [
                                                    'type' => 'char',
                                                    'name' => $class->Name
                                                ])) ?>"
                                                    class="mt-1 block truncate text-sm font-bold text-white transition-colors hover:text-[#BAD8ED]">

                                                    <?= e($class->Name) ?>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                <?php else: ?>

                                    <div class="flex h-full items-center justify-center border border-[#3C3C39] bg-[#171717]/95 p-4 text-center">

                                        <p class="text-xs text-[#9D9D9D]">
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
