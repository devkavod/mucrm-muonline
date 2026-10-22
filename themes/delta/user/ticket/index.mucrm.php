
<section
    x-data="{ tab: 'open' }"
    class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Suporte']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Acompanhe seus chamados e converse com nossa equipe de suporte.
        </p>

    </div>

    <div class="space-y-5 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-col gap-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#F0ECE7]">
                    Meus Chamados
                </h2>

                <p class="mt-1.5 max-w-lg text-xs leading-5 text-[#969398]">
                    Consulte seus atendimentos ou abra um novo chamado para solicitar ajuda.
                </p>

            </div>

            <a
                href="<?= e(to('user.tickets.create')) ?>"
                class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D]">

                Abrir Chamado

            </a>

        </div>

        <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

            <div class="grid grid-cols-3 gap-1 border-b border-white/10 bg-[#222327] p-2">

                <button
                    type="button"
                    @click="tab = 'open'"
                    :aria-selected="tab === 'open'"
                    :class="tab === 'open'
                        ? 'border-[#806348] bg-[#33291F] text-[#E8C294]'
                        : 'border-transparent text-[#969398] hover:bg-[#2B2C30] hover:text-[#EDEAE6]'"
                    class="flex min-w-0 cursor-pointer flex-col items-center justify-center gap-2 rounded-md border px-2 py-3 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span>
                        Abertos
                    </span>

                    <span
                        :class="tab === 'open'
                            ? 'border-[#806348] bg-[#29241F] text-[#E8C294]'
                            : 'border-white/10 bg-[#151619] text-[#AAA4A0]'"
                        class="inline-flex min-w-7 items-center justify-center rounded-md border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_open)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'answered'"
                    :aria-selected="tab === 'answered'"
                    :class="tab === 'answered'
                        ? 'border-[#806348] bg-[#33291F] text-[#E8C294]'
                        : 'border-transparent text-[#969398] hover:bg-[#2B2C30] hover:text-[#EDEAE6]'"
                    class="flex min-w-0 cursor-pointer flex-col items-center justify-center gap-2 rounded-md border px-2 py-3 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span>
                        Respondidos
                    </span>

                    <span
                        :class="tab === 'answered'
                            ? 'border-[#806348] bg-[#29241F] text-[#E8C294]'
                            : 'border-white/10 bg-[#151619] text-[#AAA4A0]'"
                        class="inline-flex min-w-7 items-center justify-center rounded-md border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_answered)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'closed'"
                    :aria-selected="tab === 'closed'"
                    :class="tab === 'closed'
                        ? 'border-[#806348] bg-[#33291F] text-[#E8C294]'
                        : 'border-transparent text-[#969398] hover:bg-[#2B2C30] hover:text-[#EDEAE6]'"
                    class="flex min-w-0 cursor-pointer flex-col items-center justify-center gap-2 rounded-md border px-2 py-3 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span>
                        Fechados
                    </span>

                    <span
                        :class="tab === 'closed'
                            ? 'border-[#806348] bg-[#29241F] text-[#E8C294]'
                            : 'border-white/10 bg-[#151619] text-[#AAA4A0]'"
                        class="inline-flex min-w-7 items-center justify-center rounded-md border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_closed)) ?>

                    </span>

                </button>

            </div>

            <div class="p-3 sm:p-4">

                <div
                    x-show="tab === 'open'"
                    class="space-y-2">

                    <?php if (count($tickets_open ?? []) > 0): ?>

                        <?php foreach ($tickets_open as $ticket): ?>

                            <?= view('_components.web.ticket-row', [
                                'ticket' => $ticket,
                                'badge_color' => 'text-emerald-500 bg-emerald-500/10 border-emerald-500/20'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="rounded-lg border border-white/10 bg-[#202125] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#F0ECE7]">
                                Nenhum chamado aberto
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#969398]">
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
                                'badge_color' => 'text-amber-500 bg-amber-500/10 border-amber-500/20'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="rounded-lg border border-white/10 bg-[#202125] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#F0ECE7]">
                                Nenhum chamado respondido
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#969398]">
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
                                'badge_color' => 'text-zinc-500 bg-zinc-800/50 border-zinc-700/50'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="rounded-lg border border-white/10 bg-[#202125] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#F0ECE7]">
                                Nenhum chamado fechado
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#969398]">
                                O histórico de chamados finalizados aparecerá aqui.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</section>
