<?= module('slider.home') ?>
<?= module('slider.modal') ?>

<div class="space-y-5 font-sans text-[#E5D5B9] select-none">

    <section class="overflow-hidden border border-[#493428] bg-[#15100D]/95">

        <div class="flex flex-col gap-3 border-b border-[#493428] bg-gradient-to-r from-[#2A1B12] via-[#1B1511] to-[#15100D] px-4 py-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-center gap-3">
                <span class="h-5 w-1 bg-[#B67A3C]"></span>

                <div>
                    <h2 class="font-serif text-lg font-bold uppercase tracking-wide text-[#EAD5B5]">
                        Últimas Notícias
                    </h2>
                    <p class="text-xs text-[#9A8570]">
                        Novidades e atualizações do servidor
                    </p>
                </div>
            </div>

            <a href="<?= e(to('posts.all')) ?>"
                class="w-fit border border-[#62442C] px-3 py-2 text-xs font-semibold uppercase tracking-wider text-[#C69A64] transition-colors hover:border-[#B67A3C] hover:bg-[#302116] hover:text-[#F4DEBF]">
                Ver todas
            </a>
        </div>

        <div class="p-3 sm:p-4">

            <?php if (($posts = plug('post::web@index')) && $posts->is_not_empty()): ?>

                <div class="divide-y divide-[#39291E] border border-[#39291E]">

                    <?php foreach ($posts as $post): ?>

                        <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"
                            class="group block bg-[#1B1511]/60 px-4 py-4 transition-colors duration-200 hover:bg-[#2A1D14]">

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">

                                <div class="min-w-0 flex-1 space-y-2">

                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">

                                        <span class="text-xs font-bold uppercase tracking-wide"
                                            style="color: #<?= e($post->category->color_tag) ?>;">
                                            <?= e($post->category->name) ?>
                                        </span>

                                        <h3 class="text-sm font-semibold leading-relaxed text-[#EADCC8] transition-colors group-hover:text-[#E9B779]">
                                            <?= e($post->title) ?>
                                        </h3>

                                    </div>

                                    <p class="line-clamp-2 text-sm leading-relaxed text-[#9F8E7D]">
                                        <?= e($post->description) ?>
                                    </p>

                                </div>

                                <span class="shrink-0 text-xs font-medium text-[#8F7964] sm:pt-1">
                                    <?= e($post->created_at->format('d/m/Y H:i')) ?>
                                </span>

                            </div>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="border border-[#39291E] bg-[#1B1511]/60 px-4 py-10 text-center">
                    <p class="text-sm font-medium text-[#9F8E7D]">
                        Nenhuma notícia publicada até o momento.
                    </p>
                </div>

            <?php endif; ?>

        </div>

    </section>

    <?php if (config('rankings.home_stats.enable')): ?>

        <section class="overflow-hidden border border-[#493428] bg-[#15100D]/95">

            <div class="border-b border-[#493428] bg-gradient-to-r from-[#2A1B12] via-[#1B1511] to-[#15100D] px-4 py-4">

                <div class="flex items-center gap-3">
                    <span class="h-5 w-1 bg-[#B67A3C]"></span>

                    <div>
                        <h2 class="font-serif text-lg font-bold uppercase tracking-wide text-[#EAD5B5]">
                            Rankings
                        </h2>

                        <p class="text-xs text-[#9A8570]">
                            Os maiores guerreiros de Valhalla
                        </p>
                    </div>
                </div>

            </div>

            <div class="overflow-x-auto p-3 sm:p-5">
                <?= view('hall_fame.' . config('rankings.home_stats.style'), [
                    'rankings' => plug('hall_fame::home@rankings')
                ]) ?>
            </div>

        </section>

    <?php endif; ?>

    <?php if (config('rankings.home_stats_events.enable')): ?>

        <section class="overflow-hidden border border-[#493428] bg-[#15100D]/95">

            <div class="border-b border-[#493428] bg-gradient-to-r from-[#2A1B12] via-[#1B1511] to-[#15100D] px-4 py-4">

                <div class="flex items-center gap-3">
                    <span class="h-5 w-1 bg-[#B67A3C]"></span>

                    <div>
                        <h2 class="font-serif text-lg font-bold uppercase tracking-wide text-[#EAD5B5]">
                            Rankings de Eventos
                        </h2>

                        <p class="text-xs text-[#9A8570]">
                            Os destaques das batalhas e competições
                        </p>
                    </div>
                </div>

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

        <section class="overflow-hidden border border-[#493428] bg-[#15100D]/95">

            <div class="border-b border-[#493428] bg-gradient-to-r from-[#2A1B12] via-[#1B1511] to-[#15100D] px-4 py-4">

                <div class="flex items-center gap-3">
                    <span class="h-5 w-1 bg-[#B67A3C]"></span>

                    <div>
                        <h2 class="font-serif text-lg font-bold uppercase tracking-wide text-[#EAD5B5]">
                            Castle Siege
                        </h2>

                        <p class="text-xs text-[#9A8570]">
                            A batalha pelo domínio do castelo
                        </p>
                    </div>
                </div>

            </div>

            <div class="p-3 sm:p-5">

                <?php if ($castle = plug('castle_siege::home@index')): ?>

                    <div class="border border-[#493428] bg-[#1B1511]">

                        <div class="flex flex-col gap-5 p-4 sm:p-5 lg:flex-row lg:items-center lg:justify-between">

                            <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-center">

                                <div class="flex shrink-0 items-center justify-center self-start border border-[#785430] bg-[#100D0B] p-3">
                                    <?= mark($castle->G_Mark, 64) ?>
                                </div>

                                <div class="min-w-0 space-y-3">

                                    <div class="space-y-1">

                                        <span class="text-xs font-bold uppercase tracking-wider text-[#B67A3C]">
                                            Guild dominante
                                        </span>

                                        <div class="flex min-w-0 items-center gap-2">

                                            <img src="<?= e(avatar($castle->Avatar)) ?>"
                                                alt="<?= e($castle->OWNER_GUILD) ?>"
                                                class="size-8 shrink-0 border border-[#62442C] object-cover">

                                            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>"
                                                class="min-w-0 break-words font-serif text-xl font-bold text-[#EAD5B5] transition-colors hover:text-[#D9A568]">
                                                <?= e($castle->OWNER_GUILD) ?>
                                            </a>

                                        </div>

                                    </div>

                                    <div class="flex flex-wrap items-center gap-2 text-sm">

                                        <span class="text-[#9F8E7D]">
                                            Guild Master:
                                        </span>

                                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"
                                            class="font-semibold text-[#DCC5A7] transition-colors hover:text-[#E9B779]">
                                            <?= e($castle->G_Master) ?>
                                        </a>

                                    </div>

                                </div>

                            </div>

                            <div class="border-t border-[#493428] pt-4 lg:border-l lg:border-t-0 lg:py-2 lg:pl-6">

                                <div class="space-y-2 lg:text-right">

                                    <span class="block text-xs font-bold uppercase tracking-wider text-[#9F8E7D]">
                                        Próxima Batalha
                                    </span>

                                    <span class="block text-sm font-semibold text-[#E9B779]">
                                        <?= e(config('app.castle_siege.next_battle')) ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                        <div class="border-t border-[#493428] bg-[#241910] px-4 py-3 sm:px-5">
                            <p class="text-xs leading-relaxed text-[#A9947E]">
                                O domínio do castelo pertence aos guerreiros que conquistaram seu lugar na batalha.
                            </p>
                        </div>

                    </div>

                <?php else: ?>

                    <div class="border border-[#493428] bg-[#1B1511] px-5 py-10 text-center">

                        <h3 class="font-serif text-lg font-semibold text-[#DCC5A7]">
                            O trono de Lorencia está vago
                        </h3>

                        <p class="mt-2 text-sm text-[#9F8E7D]">
                            Nenhuma guild domina o castelo neste momento.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if (config('app.top_class.active')): ?>

        <section x-cloak
            x-data="{ selectClass: 0 }"
            class="overflow-hidden border border-[#493428] bg-[#15100D]/95">

            <div class="border-b border-[#493428] bg-gradient-to-r from-[#2A1B12] via-[#1B1511] to-[#15100D] px-4 py-4">

                <div class="flex items-center gap-3">
                    <span class="h-5 w-1 bg-[#B67A3C]"></span>

                    <div>
                        <h2 class="font-serif text-lg font-bold uppercase tracking-wide text-[#EAD5B5]">
                            Top Class
                        </h2>

                        <p class="text-xs text-[#9A8570]">
                            Os melhores jogadores de cada classe
                        </p>
                    </div>
                </div>

            </div>

            <div class="relative min-h-80 overflow-hidden bg-[#100D0B] bg-cover bg-center"
                style="background-image: url('<?= e(src('images/top_class/background.jpg')) ?>')">

                <div class="absolute inset-0 bg-no-repeat"
                    :style="`background-image: url('<?= e(src('images/top_class')) ?>/${selectClass}.png'); background-position: left bottom;`">
                </div>

                <div class="absolute inset-0 bg-gradient-to-r from-[#100D0B]/30 via-[#100D0B]/75 to-[#100D0B]/95"></div>

                <div class="relative z-10 flex min-h-80 flex-col justify-between gap-10 p-4 sm:p-6">

                    <div class="flex flex-wrap justify-end gap-2">

                        <?php for ($i = 0; $i < 5; $i++): ?>

                            <button type="button"
                                @click="selectClass = <?= $i ?>"
                                :aria-pressed="selectClass === <?= $i ?>"
                                :class="selectClass === <?= $i ?>
                                    ? 'border-[#C28A4A] bg-[#A56C32] text-[#FFF4E5]'
                                    : 'border-[#62442C] bg-[#17110E]/90 text-[#A9947E] hover:border-[#B67A3C] hover:text-[#EAD5B5]'"
                                class="flex size-11 items-center justify-center border text-xs font-bold transition-colors duration-200"
                                aria-label="Selecionar classe <?= $i + 1 ?>">

                                <?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?>

                            </button>

                        <?php endfor; ?>

                    </div>

                    <div class="flex justify-end">

                        <?php foreach ($top_class as $key => $class): ?>

                            <div x-show="selectClass === <?= (int) $key ?>"
                                class="w-full sm:max-w-sm">

                                <?php if ($class): ?>

                                    <div class="border border-[#785430] bg-[#15100D]/95">

                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#493428] bg-[#241910] px-4 py-3">

                                            <span class="text-xs font-bold uppercase tracking-wide text-[#D4A167]">
                                                <?= e(config('character.classes.' . $class->Class . '.name')) ?>
                                            </span>

                                            <div class="flex items-center gap-2">

                                                <span class="text-sm font-bold text-[#F0D5B0]">
                                                    <?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?>
                                                </span>

                                                <span class="text-xs font-semibold uppercase text-[#9F8E7D]">
                                                    RR
                                                </span>

                                            </div>

                                        </div>

                                        <div class="flex items-center gap-3 p-4">

                                            <img src="<?= e(avatar($class->Avatar)) ?>"
                                                alt="<?= e($class->Name) ?>"
                                                class="size-14 shrink-0 border border-[#785430] bg-[#100D0B] object-cover">

                                            <div class="min-w-0 flex-1 space-y-1">

                                                <span class="block text-xs font-semibold uppercase tracking-wide text-[#A9947E]">
                                                    Líder da Categoria
                                                </span>

                                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $class->Name])) ?>"
                                                    class="block break-words font-serif text-lg font-bold text-[#EAD5B5] transition-colors hover:text-[#E9B779]">

                                                    <?= e($class->Name) ?>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                <?php else: ?>

                                    <div class="border border-[#493428] bg-[#15100D]/95 p-5 text-center">

                                        <p class="text-sm font-medium text-[#A9947E]">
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