
<?php if (($modals = plug('slider::slider@modals')) && $modals->is_not_empty()): ?>

    <div
        x-data="MUCRMModal(<?= e(count($modals)) ?>)"
        x-show="open"
        x-transition.opacity.duration.300ms
        x-cloak
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        class="fixed inset-0 z-[999] flex items-center justify-center bg-black/85 p-3 sm:p-5">

        <div
            role="dialog"
            aria-modal="true"
            aria-label="Anúncios do servidor"
            class="relative flex h-full w-full flex-col overflow-hidden rounded-lg border border-[#806348] bg-[#151619] shadow-2xl"
            style="max-width: <?= e((int) config('system.images.modal.width', 800)) ?>px; max-height: min(calc(100dvh - 1.5rem), <?= e((int) config('system.images.modal.height', 800)) ?>px);">

            <div class="relative h-full w-full min-h-0">

                <?php foreach ($modals as $index => $modal): ?>

                    <?php
                    $hasDescription = trim((string) ($modal->description ?? '')) !== '';
                    ?>

                    <div
                        x-show="active === <?= e($index) ?>"
                        x-transition.opacity.duration.500ms
                        x-cloak
                        class="absolute inset-0">

                        <img
                            src="<?= e(src('platform/sliders/' . $modal->image)) ?>"
                            alt="<?= e($hasDescription ? $modal->description : 'Anúncio do servidor') ?>"
                            class="h-full w-full object-contain object-center" />

                        <?php if ($hasDescription): ?>

                            <div class="absolute inset-x-0 bottom-0 border-t border-white/10 bg-[#151619]/95 px-4 py-4 sm:px-6 sm:py-5">

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                    <p class="min-w-0 flex-1 text-sm leading-6 text-[#EDEAE6]">
                                        <?= e($modal->description) ?>
                                    </p>

                                    <?php if ($modal->url): ?>

                                        <a
                                            href="<?= e($modal->url) ?>"
                                            class="inline-flex min-h-10 shrink-0 items-center justify-center self-start rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D] sm:self-auto">

                                            Saiba mais

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php elseif ($modal->url): ?>

                            <div class="absolute bottom-4 right-4 sm:bottom-5 sm:right-6">

                                <a
                                    href="<?= e($modal->url) ?>"
                                    class="inline-flex min-h-10 items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D]">

                                    Saiba mais

                                </a>

                            </div>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

            <button
                type="button"
                @click="closeModal()"
                aria-label="Fechar anúncio"
                class="absolute right-3 top-3 z-50 inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-[#1C1D21]/95 px-4 text-xs font-semibold text-[#EDEAE6] transition-colors hover:border-[#C49B6B] hover:text-[#E8C294] sm:right-4 sm:top-4">

                Fechar

            </button>

            <?php if (count($modals) > 1): ?>

                <div class="absolute left-3 top-3 z-50 flex items-center gap-1.5 sm:left-4 sm:top-4">

                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Anúncio anterior"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-[#1C1D21]/95 px-3 text-xs font-semibold text-[#D6D0C9] transition-colors hover:border-[#C49B6B] hover:text-[#E8C294]">

                        Anterior

                    </button>

                    <button
                        type="button"
                        @click="next()"
                        aria-label="Próximo anúncio"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-[#1C1D21]/95 px-3 text-xs font-semibold text-[#D6D0C9] transition-colors hover:border-[#C49B6B] hover:text-[#E8C294]">

                        Próximo

                    </button>

                </div>

                <div class="absolute left-1/2 top-16 z-50 flex -translate-x-1/2 items-center gap-1.5 rounded-md border border-white/10 bg-[#1C1D21]/95 p-2.5 sm:top-4">

                    <?php foreach ($modals as $index => $modal): ?>

                        <button
                            type="button"
                            @click="jump(<?= e($index) ?>)"
                            aria-label="Ir para o anúncio <?= e($index + 1) ?>"
                            :aria-current="active === <?= e($index) ?> ? 'true' : 'false'"
                            :class="active === <?= e($index) ?>
                                ? 'w-6 bg-[#C49B6B]'
                                : 'w-2 bg-[#646166] hover:bg-[#A68B6A]'"
                            class="h-1.5 cursor-pointer rounded-full transition-all duration-300">
                        </button>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>
