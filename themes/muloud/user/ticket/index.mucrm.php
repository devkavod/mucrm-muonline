
<section
    x-data="{ tab: 'open' }"
    class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Suporte']) ?>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Acompanhe seus chamados e converse com nossa equipe de suporte.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-col gap-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[var(--ml-text)]">
                    Meus Chamados
                </h2>

                <p class="mt-2 max-w-lg text-xs leading-5 text-[var(--ml-mute)]">
                    Consulte seus atendimentos ou abra um novo chamado para solicitar ajuda.
                </p>

            </div>

            <a
                href="<?= e(to('user.tickets.create')) ?>"
                class="inline-flex min-h-11 shrink-0 items-center justify-center bg-[var(--ml-accent)] px-5 py-2.5 text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)]">

                Abrir Chamado

            </a>

        </div>

        <div class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

            <div class="grid grid-cols-3 gap-1 border-b border-[var(--ml-line)] bg-[var(--ml-panel)] p-2">

                <button
                    type="button"
                    @click="tab = 'open'"
                    :aria-selected="tab === 'open'"
                    :class="tab === 'open'
                        ? 'border-[var(--ml-accent)] bg-[var(--ml-wood)] text-[var(--ml-gold)]'
                        : 'border-[var(--ml-line)] bg-[var(--ml-surface)] text-[var(--ml-mute)] hover:border-[var(--ml-accent)] hover:bg-[var(--ml-surface)] hover:text-[var(--ml-text)]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-2 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span class="min-w-0 text-center">
                        Abertos
                    </span>

                    <span
                        :class="tab === 'open'
                            ? 'border-[var(--ml-accent)] bg-[var(--ml-accent)] text-[var(--ml-on-accent)]'
                            : 'border-[var(--ml-line)] bg-[var(--ml-panel)] text-[var(--ml-mute)]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_open)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'answered'"
                    :aria-selected="tab === 'answered'"
                    :class="tab === 'answered'
                        ? 'border-[var(--ml-accent)] bg-[var(--ml-wood)] text-[var(--ml-gold)]'
                        : 'border-[var(--ml-line)] bg-[var(--ml-surface)] text-[var(--ml-mute)] hover:border-[var(--ml-accent)] hover:bg-[var(--ml-surface)] hover:text-[var(--ml-text)]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-1 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3 sm:px-2">

                    <span class="min-w-0 text-center">
                        Respondidos
                    </span>

                    <span
                        :class="tab === 'answered'
                            ? 'border-[var(--ml-accent)] bg-[var(--ml-accent)] text-[var(--ml-on-accent)]'
                            : 'border-[var(--ml-line)] bg-[var(--ml-panel)] text-[var(--ml-mute)]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_answered)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'closed'"
                    :aria-selected="tab === 'closed'"
                    :class="tab === 'closed'
                        ? 'border-[var(--ml-accent)] bg-[var(--ml-wood)] text-[var(--ml-gold)]'
                        : 'border-[var(--ml-line)] bg-[var(--ml-surface)] text-[var(--ml-mute)] hover:border-[var(--ml-accent)] hover:bg-[var(--ml-surface)] hover:text-[var(--ml-text)]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-2 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span class="min-w-0 text-center">
                        Fechados
                    </span>

                    <span
                        :class="tab === 'closed'
                            ? 'border-[var(--ml-accent)] bg-[var(--ml-accent)] text-[var(--ml-on-accent)]'
                            : 'border-[var(--ml-line)] bg-[var(--ml-panel)] text-[var(--ml-mute)]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_closed)) ?>

                    </span>

                </button>

            </div>

            <div class="min-w-0 p-3 sm:p-4">

                <div
                    x-show="tab === 'open'"
                    class="space-y-2">

                    <?php if (count($tickets_open ?? []) > 0): ?>

                        <?php foreach ($tickets_open as $ticket): ?>

                            <?= view('_components.web.ticket-row', [
                                'ticket' => $ticket,
                                'badge_color' => 'text-[#40B759] bg-[#40B759]/10 border-[#40B759]/30'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[var(--ml-line)] bg-[var(--ml-surface)] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[var(--ml-text)]">
                                Nenhum chamado aberto
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[var(--ml-mute)]">
                                Você não possui chamados aguardando atendimento no momento.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

                <div
                    x-show="tab === 'answered'"
                    x-cloak
                    class="space-y-2">

                    <?php if (count($tickets_answered ?? []) > 0): ?>

                        <?php foreach ($tickets_answered as $ticket): ?>

                            <?= view('_components.web.ticket-row', [
                                'ticket' => $ticket,
                                'badge_color' => 'text-amber-400 bg-amber-400/10 border-amber-400/30'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[var(--ml-line)] bg-[var(--ml-surface)] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[var(--ml-text)]">
                                Nenhum chamado respondido
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[var(--ml-mute)]">
                                Ainda não existem chamados com respostas da equipe de suporte.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

                <div
                    x-show="tab === 'closed'"
                    x-cloak
                    class="space-y-2">

                    <?php if (count($tickets_closed ?? []) > 0): ?>

                        <?php foreach ($tickets_closed as $ticket): ?>

                            <?= view('_components.web.ticket-row', [
                                'ticket' => $ticket,
                                'badge_color' => 'text-[var(--ml-mute)] bg-[var(--ml-surface)] border-[var(--ml-line)]'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[var(--ml-line)] bg-[var(--ml-surface)] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[var(--ml-text)]">
                                Nenhum chamado fechado
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[var(--ml-mute)]">
                                O histórico de chamados finalizados aparecerá aqui.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</section>
