
<?php if (($sliders = plug('slider::slider@sliders')) && $sliders->is_not_empty()): ?>

    <div
        x-data="MUCRMSlider(<?= e(count($sliders)) ?>)"
        class="group relative h-64 w-full overflow-hidden border border-[#3C3C39] bg-[#101010] sm:h-72 lg:h-80">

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

                    <div class="absolute inset-x-0 bottom-0 border-t border-[#3C3C39] bg-[#101010]/95 px-4 py-3 sm:px-5 sm:py-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="line-clamp-3 min-w-0 max-w-2xl flex-1 text-xs font-medium leading-5 text-[#C5C6BE] sm:text-sm sm:leading-6">
                                <?= e($slider->description) ?>
                            </p>

                            <?php if ($slider->url): ?>

                                <a
                                    href="<?= e($slider->url) ?>"
                                    class="inline-flex min-h-10 shrink-0 items-center justify-center self-start bg-[#044573] px-5 py-2.5 text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4] sm:self-auto">

                                    Saiba mais

                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php elseif ($slider->url): ?>

                    <div class="absolute bottom-4 right-4 sm:bottom-5 sm:right-5">

                        <a
                            href="<?= e($slider->url) ?>"
                            class="inline-flex min-h-10 items-center justify-center bg-[#044573] px-5 py-2.5 text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4]">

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
                    class="inline-flex min-h-9 cursor-pointer items-center justify-center border border-[#3C3C39] bg-[#171717]/95 px-3 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-[#BAD8ED]">

                    Anterior

                </button>

                <button
                    type="button"
                    @click="next()"
                    aria-label="Próximo slide"
                    class="inline-flex min-h-9 cursor-pointer items-center justify-center border border-[#3C3C39] bg-[#171717]/95 px-3 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-[#BAD8ED]">

                    Próximo

                </button>

            </div>

            <div class="absolute left-3 top-3 z-20 flex items-center gap-1.5 border border-[#3C3C39] bg-[#171717]/95 px-3 py-3 sm:left-4 sm:top-4">

                <?php foreach ($sliders as $index => $slider): ?>

                    <button
                        type="button"
                        @click="jump(<?= e($index) ?>)"
                        aria-label="Ir para o slide <?= e($index + 1) ?>"
                        :aria-current="active === <?= e($index) ?> ? 'true' : 'false'"
                        :class="active === <?= e($index) ?> ? 'w-6 bg-[#0D96F1]' : 'w-2 bg-[#555555] hover:bg-[#0D74BC]'"
                        class="h-1.5 cursor-pointer transition-all duration-300">
                    </button>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

<?php endif; ?>
