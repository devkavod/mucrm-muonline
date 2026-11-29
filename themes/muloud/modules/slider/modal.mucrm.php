
<?php if (($modals = plug('slider::slider@modals')) && $modals->is_not_empty()): ?>

    <div
        x-data="MUCRMModal(<?= e(count($modals)) ?>)"
        x-show="open"
        x-transition.opacity.duration.300ms
        x-cloak
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        class="fixed inset-0 z-[999] flex items-center justify-center bg-[var(--ml-bg)]/85 p-3 sm:p-5">

        <div
            role="dialog"
            aria-modal="true"
            aria-label="Anúncios do servidor"
            class="relative flex h-full w-full flex-col overflow-hidden border border-[var(--ml-line)] bg-[var(--ml-panel)] shadow-2xl"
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

                            <div class="absolute inset-x-0 bottom-0 border-t border-[var(--ml-line)] bg-[var(--ml-panel)]/95 px-4 py-3 sm:px-5 sm:py-4">

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                    <p class="min-w-0 flex-1 text-xs leading-5 text-[#d7d2c8] sm:text-sm sm:leading-6">
                                        <?= e($modal->description) ?>
                                    </p>

                                    <?php if ($modal->url): ?>

                                        <a
                                            href="<?= e($modal->url) ?>"
                                            class="inline-flex min-h-10 shrink-0 items-center justify-center self-start bg-[var(--ml-accent)] px-5 py-2.5 text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] sm:self-auto">

                                            Saiba mais

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php elseif ($modal->url): ?>

                            <div class="absolute bottom-4 right-4 sm:bottom-5 sm:right-5">

                                <a
                                    href="<?= e($modal->url) ?>"
                                    class="inline-flex min-h-10 items-center justify-center bg-[var(--ml-accent)] px-5 py-2.5 text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)]">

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
                class="absolute right-3 top-3 z-50 inline-flex min-h-10 cursor-pointer items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-panel-2)]/95 px-4 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-text)] sm:right-4 sm:top-4">

                Fechar

            </button>

            <?php if (count($modals) > 1): ?>

                <div class="absolute left-3 top-3 z-50 flex items-center gap-1.5 sm:left-4 sm:top-4">

                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Anúncio anterior"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-panel-2)]/95 px-3 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-gold)]">

                        Anterior

                    </button>

                    <button
                        type="button"
                        @click="next()"
                        aria-label="Próximo anúncio"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-panel-2)]/95 px-3 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-gold)]">

                        Próximo

                    </button>

                </div>

                <div class="absolute left-1/2 top-16 z-50 flex -translate-x-1/2 items-center gap-1.5 border border-[var(--ml-line)] bg-[var(--ml-panel-2)]/95 px-3 py-3 sm:top-4">

                    <?php foreach ($modals as $index => $modal): ?>

                        <button
                            type="button"
                            @click="jump(<?= e($index) ?>)"
                            aria-label="Ir para o anúncio <?= e($index + 1) ?>"
                            :aria-current="active === <?= e($index) ?> ? 'true' : 'false'"
                            :class="active === <?= e($index) ?>
                                ? 'w-6 bg-[var(--ml-gold)]'
                                : 'w-2 bg-[var(--ml-wood-edge)] hover:bg-[var(--ml-accent)]'"
                            class="h-1.5 cursor-pointer transition-all duration-300">
                        </button>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>
