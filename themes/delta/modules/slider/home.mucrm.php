
<?php if (($sliders = plug('slider::slider@sliders')) && $sliders->is_not_empty()): ?>

    <div
        x-data="MUCRMSlider(<?= e(count($sliders)) ?>)"
        class="group relative h-64 w-full overflow-hidden rounded-lg border border-white/10 bg-[#151619] sm:h-72 lg:h-80">

        <?php foreach ($sliders as $index => $slider): ?>

            <?php
            $hasDescription = trim((string) ($slider->description ?? '')) !== '';
            ?>

            <div
                x-show="active === <?= e($index) ?>"
                x-transition.opacity.duration.500ms
                x-cloak
                class="absolute inset-0">

                <img
                    src="<?= e(src('platform/sliders/' . $slider->image)) ?>"
                    alt="<?= e($hasDescription ? $slider->description : 'Banner do servidor') ?>"
                    class="absolute inset-0 h-full w-full object-cover object-center" />

                <?php if ($hasDescription): ?>

                    <div class="absolute inset-x-0 bottom-0 border-t border-white/10 bg-[#151619]/95 px-4 py-4 sm:px-6 sm:py-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="line-clamp-3 min-w-0 max-w-2xl flex-1 text-sm font-medium leading-6 text-[#EDEAE6]">
                                <?= e($slider->description) ?>
                            </p>

                            <?php if ($slider->url): ?>

                                <a
                                    href="<?= e($slider->url) ?>"
                                    class="inline-flex min-h-10 shrink-0 items-center justify-center self-start rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D] sm:self-auto">
                                    Saiba mais
                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php elseif ($slider->url): ?>

                    <div class="absolute bottom-4 right-4 sm:bottom-5 sm:right-6">

                        <a
                            href="<?= e($slider->url) ?>"
                            class="inline-flex min-h-10 items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D]">
                            Saiba mais
                        </a>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

        <?php if (count($sliders) > 1): ?>

            <div class="absolute right-3 top-3 z-20 flex items-center gap-1.5 sm:right-4 sm:top-4">

                <button
                    type="button"
                    @click="prev()"
                    aria-label="Slide anterior"
                    class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-[#1C1D21]/95 px-3 text-xs font-semibold text-[#D6D0C9] transition-colors hover:border-[#C49B6B] hover:text-[#E8C294]">
                    Anterior
                </button>

                <button
                    type="button"
                    @click="next()"
                    aria-label="Próximo slide"
                    class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-[#1C1D21]/95 px-3 text-xs font-semibold text-[#D6D0C9] transition-colors hover:border-[#C49B6B] hover:text-[#E8C294]">
                    Próximo
                </button>

            </div>

            <div class="absolute left-3 top-3 z-20 flex items-center gap-1.5 rounded-md border border-white/10 bg-[#1C1D21]/95 p-2.5 sm:left-4 sm:top-4">

                <?php foreach ($sliders as $index => $slider): ?>

                    <button
                        type="button"
                        @click="jump(<?= e($index) ?>)"
                        aria-label="Ir para o slide <?= e($index + 1) ?>"
                        :aria-current="active === <?= e($index) ?> ? 'true' : 'false'"
                        :class="active === <?= e($index) ?> ? 'w-6 bg-[#C49B6B]' : 'w-2 bg-[#646166] hover:bg-[#A68B6A]'"
                        class="h-1.5 cursor-pointer rounded-full transition-all duration-300">
                    </button>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

<?php endif; ?>
