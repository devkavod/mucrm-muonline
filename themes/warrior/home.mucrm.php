<?php
    $king_mu = \DB::table('Character')->select('Name, Avatar')->desc('ResetCount')->first();

    $posts = plug('post::web@index');
    $hasPosts = $posts && $posts->is_not_empty();
    $months = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];
?>
<?= module('slider.modal') ?>
<?= module('slider.home'); ?>

<div class="space-y-6 pb-6 text-[#3B332C]">

    <!-- Últimas notícias -->
    <section id="noticias" class="wr-news scroll-mt-24">

        <div class="wr-news__head">
            <div class="wr-title wr-title--bare">
                <span class="wr-title__mark" aria-hidden="true"></span>
                <h2 class="wr-title__text">Últimas notícias</h2>
            </div>
        </div>

        <?php if ($hasPosts): ?>

            <ul class="wr-news__list">

                <?php foreach ($posts as $post): ?>

                    <li>
                        <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="wr-news__item group">

                            <time class="wr-news__date" datetime="<?= e($post->created_at->format('Y-m-d')) ?>">
                                <span class="wr-news__day"><?= e($post->created_at->format('d')) ?></span>
                                <span class="wr-news__month"><?= e($months[(int) $post->created_at->format('n') - 1]) ?></span>
                            </time>

                            <span class="wr-news__body">
                                <span class="wr-news__meta">
                                    <span class="wr-chip" style="--chip: #<?= e($post->category->color_tag) ?>;"><?= e($post->category->name) ?></span>
                                </span>
                                <span class="wr-news__title"><?= e($post->title) ?></span>
                                <?php if ($post->description): ?>
                                    <span class="wr-news__text"><?= e($post->description) ?></span>
                                <?php endif; ?>
                            </span>

                            <span class="wr-news__arrow" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6" /></svg>
                            </span>

                        </a>
                    </li>

                <?php endforeach; ?>

            </ul>

        <?php else: ?>

            <p class="wr-empty">Nenhuma notícia publicada até o momento.</p>

        <?php endif; ?>

        <div class="wr-news__foot">
            <a href="<?= e(to('posts.all')) ?>" class="wr-btn wr-btn--gold wr-btn--sm">Ver todas as notícias</a>
        </div>

    </section>

    <?php if (config('rankings.home_stats.enable') || config('rankings.home_stats_events.enable')): ?>

        <div class="wr-divider"><span>Top dos Rankings</span></div>

    <?php endif; ?>

    <?php if (config('rankings.home_stats.enable')): ?>

        <section id="rankings" class="scroll-mt-24 border border-[#E4DDD2] bg-[#FFFFFF] p-4">

            <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
                    Os melhores do servidor
                </h2>

            </div>

            <div class="mt-4 min-w-0 overflow-x-auto border border-[#EAE4DA] bg-[#FFFFFF] p-3">

                <?= view('hall_fame.' . config('rankings.home_stats.style'), [
                    'rankings' => plug('hall_fame::home@rankings')
                ]) ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if (config('rankings.home_stats_events.enable')): ?>

        <section class="border border-[#E4DDD2] bg-[#FFFFFF] p-4">

            <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
                    Rankings de eventos
                </h2>

            </div>

            <div class="mt-4 min-w-0 overflow-x-auto border border-[#EAE4DA] bg-[#FFFFFF] p-3">

                <?= view('hall_fame.' . config('rankings.home_stats_events.style'), [
                    'rankings' => plug('hall_fame::home@rankings_events')
                ]) ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if ($king_mu): ?>

        <!-- Rei do servidor -->
        <section class="wr-feature" style="--wr-feature: url('<?= e(theme_src('images/bg-king.jpg')) ?>');">

            <div class="wr-feature__emblem">
                <img src="<?= e(avatar($king_mu->Avatar)) ?>" alt="<?= e($king_mu->Name) ?>" />
            </div>

            <div class="wr-feature__body">
                <p class="wr-feature__kicker">Rei do <?= e(config('app.server.name')) ?></p>
                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $king_mu->Name])) ?>" class="wr-feature__title"><?= e($king_mu->Name) ?></a>
                <p class="wr-feature__text">Domingo às 20:30</p>
            </div>

        </section>

    <?php endif; ?>

    <?= module('market.item.home') ?>

    <?php if (config('app.castle_siege.active')): ?>

        <section id="castle-siege" class="scroll-mt-24 border border-[#E4DDD2] bg-[#FFFFFF] p-4">

            <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
                    Castle Siege
                </h2>

            </div>

            <div class="relative isolate mt-4 overflow-hidden border border-[#EAE4DA] bg-[#FFFFFF]">

                <div class="absolute inset-0 bg-cover bg-center opacity-30"
                    style="background-image: url('<?= e(theme_src('images/castle-siege.jpg')) ?>')">
                </div>

                <div class="absolute inset-0 bg-gradient-to-r from-[#FFFFFF]/95 via-[#FFFFFF]/80 to-[#FFFFFF]/50"></div>

                <?php if ($castle = plug('castle_siege::home@index')): ?>

                    <div class="relative flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        <div class="flex min-w-0 items-center gap-4">

                            <div class="flex size-20 shrink-0 items-center justify-center border border-[#E4DDD2] bg-[#FAF7F2]">

                                <?= mark($castle->G_Mark, 64) ?>

                            </div>

                            <div class="min-w-0">

                                <p class="text-xs font-semibold uppercase text-[#7C7268]">
                                    Guild dominante
                                </p>

                                <div class="mt-3 flex min-w-0 items-center gap-3">

                                    <img src="<?= e(avatar($castle->Avatar)) ?>" alt="<?= e($castle->OWNER_GUILD) ?>"
                                        class="size-10 shrink-0 border border-[#E4DDD2] bg-[#FFFFFF] object-cover" />

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'guild',
                                        'name' => $castle->OWNER_GUILD
                                    ])) ?>"
                                        class="min-w-0 break-words text-base font-bold text-[#B3261E] transition-colors hover:text-[#2A211B]">

                                        <?= e($castle->OWNER_GUILD) ?>

                                    </a>

                                </div>

                                <p class="mt-3 text-xs text-[#7C7268]">

                                    Guild Master:

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'char',
                                        'name' => $castle->G_Master
                                    ])) ?>" class="font-semibold text-[#2A211B] transition-colors hover:text-[#B3261E]">

                                        <?= e($castle->G_Master) ?>

                                    </a>

                                </p>

                            </div>

                        </div>

                        <div class="border-t border-[#E4DDD2] pt-4 sm:border-l sm:border-t-0 sm:py-3 sm:pl-5">

                            <p class="text-xs font-semibold uppercase text-[#7C7268]">
                                Próxima batalha
                            </p>

                            <p class="mt-2 text-sm font-bold text-[#A8741A]">
                                <?= e(config('app.castle_siege.next_battle')) ?>
                            </p>

                        </div>

                    </div>

                <?php else: ?>

                    <div class="relative flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        <div class="min-w-0">

                            <h3 class="text-sm font-semibold text-[#2A211B]">
                                O trono de Lorencia está vago
                            </h3>

                            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                                Nenhuma guild domina o castelo neste momento.
                            </p>

                        </div>

                        <div class="border-t border-[#E4DDD2] pt-4 sm:border-l sm:border-t-0 sm:py-2 sm:pl-5">

                            <p class="text-xs font-semibold uppercase text-[#7C7268]">
                                Próxima batalha
                            </p>

                            <p class="mt-2 text-sm font-bold text-[#A8741A]">
                                <?= e(config('app.castle_siege.next_battle')) ?>
                            </p>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if (config('app.top_class.active')): ?>

        <section x-data="{ selectClass: 0 }" class="border border-[#E4DDD2] bg-[#FFFFFF] p-4">

            <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
                    Top Class
                </h2>

            </div>

            <div class="relative isolate mt-4 min-h-80 overflow-hidden border border-[#EAE4DA] bg-[#FAF7F2]">

                <div class="absolute inset-0 bg-cover bg-center opacity-50"
                    style="background-image: url('<?= e(src('images/top_class/background.jpg')) ?>')">
                </div>

                <div class="pointer-events-none absolute inset-0 overflow-hidden">

                    <?php for ($i = 0; $i < 5; $i++): ?>

                        <img src="<?= e(src('images/top_class/' . $i . '.png')) ?>" alt="" x-show="selectClass === <?= $i ?>"
                            x-transition.opacity.duration.200ms x-cloak
                            class="absolute bottom-0 left-0 h-full w-auto max-w-none object-contain object-bottom" />

                    <?php endfor; ?>

                </div>

                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-r from-transparent via-[#140906]/45 to-[#140906]/90">
                </div>

                <div class="relative z-10 flex min-h-80 flex-col items-end justify-between gap-5 p-4 sm:p-5">

                    <div class="flex flex-wrap justify-end gap-1 sm:gap-2">

                        <?php for ($i = 0; $i < 5; $i++): ?>

                            <button type="button" @click="selectClass = <?= $i ?>" :aria-pressed="selectClass === <?= $i ?>"
                                :class="selectClass === <?= $i ?>
                                    ? 'border-[#B3261E] bg-[#9B2A1F]'
                                    : 'border-[#E4DDD2] bg-[#FFFFFF] hover:border-[#B3261E] hover:bg-[#F1EBE2]'"
                                class="group relative size-10 shrink-0 cursor-pointer overflow-hidden border transition-colors sm:size-12"
                                aria-label="Selecionar classe <?= $i + 1 ?>">

                                <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" alt=""
                                    class="h-full w-full object-contain transition-transform duration-200 group-hover:scale-110" />

                                <span x-show="selectClass === <?= $i ?>"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-0.5 bg-[#B3261E]">
                                </span>

                            </button>

                        <?php endfor; ?>

                    </div>

                    <div class="relative h-36 w-full sm:max-w-xs">

                        <?php foreach (($top_class ?? []) as $key => $class): ?>

                            <div x-show="selectClass === <?= (int) $key ?>" x-cloak class="absolute inset-0">

                                <?php if ($class): ?>

                                    <div class="flex h-full flex-col justify-center border border-[#E4DDD2] bg-[#FFFFFF]/95 p-4">

                                        <div class="flex items-center justify-between gap-3">

                                            <span class="min-w-0 truncate text-xs font-bold uppercase text-[#B3261E]">

                                                <?= e(config('character.classes.' . $class->Class . '.name')) ?>

                                            </span>

                                            <span class="shrink-0 text-xs text-[#7C7268]">

                                                <?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?>
                                                resets

                                            </span>

                                        </div>

                                        <div class="mt-3 flex items-center gap-3 border-t border-[#E4DDD2] pt-3">

                                            <img src="<?= e(avatar($class->Avatar)) ?>" alt="<?= e($class->Name) ?>"
                                                class="size-12 shrink-0 border border-[#E4DDD2] bg-[#F1EBE2] object-cover" />

                                            <div class="min-w-0">

                                                <p class="text-xs text-[#7C7268]">
                                                    Líder da categoria
                                                </p>

                                                <a href="<?= e(to('profile.show', [
                                                    'type' => 'char',
                                                    'name' => $class->Name
                                                ])) ?>"
                                                    class="mt-1 block truncate text-sm font-bold text-[#2A211B] transition-colors hover:text-[#B3261E]">

                                                    <?= e($class->Name) ?>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                <?php else: ?>

                                    <div
                                        class="flex h-full items-center justify-center border border-[#E4DDD2] bg-[#FFFFFF]/95 p-4 text-center">

                                        <p class="text-xs text-[#7C7268]">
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
