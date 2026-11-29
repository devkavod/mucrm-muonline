
<section
    x-data="{ tab: 'open' }"
    class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Suporte']) ?>

        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
            Acompanhe seus chamados e converse com nossa equipe de suporte.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-col gap-4 border border-[#E4DDD2] bg-[#FFFFFF] p-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#2A211B]">
                    Meus Chamados
                </h2>

                <p class="mt-2 max-w-lg text-xs leading-5 text-[#7C7268]">
                    Consulte seus atendimentos ou abra um novo chamado para solicitar ajuda.
                </p>

            </div>

            <a
                href="<?= e(to('user.tickets.create')) ?>"
                class="inline-flex min-h-11 shrink-0 items-center justify-center bg-[#B3832F] px-5 py-2.5 text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43]">

                Abrir Chamado

            </a>

        </div>

        <div class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF]">

            <div class="grid grid-cols-3 gap-1 border-b border-[#E4DDD2] bg-[#FAF7F2] p-2">

                <button
                    type="button"
                    @click="tab = 'open'"
                    :aria-selected="tab === 'open'"
                    :class="tab === 'open'
                        ? 'border-[#B3261E] bg-[#FBEFE9] text-[#B3261E]'
                        : 'border-[#EAE4DA] bg-[#F6F2EC] text-[#7C7268] hover:border-[#B3261E] hover:bg-[#FFFFFF] hover:text-[#2A211B]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-2 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span class="min-w-0 text-center">
                        Abertos
                    </span>

                    <span
                        :class="tab === 'open'
                            ? 'border-[#B3261E] bg-[#B3832F] text-[#2A1A08]'
                            : 'border-[#E4DDD2] bg-[#FAF7F2] text-[#7C7268]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_open)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'answered'"
                    :aria-selected="tab === 'answered'"
                    :class="tab === 'answered'
                        ? 'border-[#B3261E] bg-[#FBEFE9] text-[#B3261E]'
                        : 'border-[#EAE4DA] bg-[#F6F2EC] text-[#7C7268] hover:border-[#B3261E] hover:bg-[#FFFFFF] hover:text-[#2A211B]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-1 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3 sm:px-2">

                    <span class="min-w-0 text-center">
                        Respondidos
                    </span>

                    <span
                        :class="tab === 'answered'
                            ? 'border-[#B3261E] bg-[#B3832F] text-[#2A1A08]'
                            : 'border-[#E4DDD2] bg-[#FAF7F2] text-[#7C7268]'"
                        class="inline-flex min-w-7 shrink-0 items-center justify-center border px-2 py-1 text-xs font-bold tabular-nums">

                        <?= e(count($tickets_answered)) ?>

                    </span>

                </button>

                <button
                    type="button"
                    @click="tab = 'closed'"
                    :aria-selected="tab === 'closed'"
                    :class="tab === 'closed'
                        ? 'border-[#B3261E] bg-[#FBEFE9] text-[#B3261E]'
                        : 'border-[#EAE4DA] bg-[#F6F2EC] text-[#7C7268] hover:border-[#B3261E] hover:bg-[#FFFFFF] hover:text-[#2A211B]'"
                    class="flex min-h-11 min-w-0 cursor-pointer flex-col items-center justify-center gap-1.5 border px-2 py-2.5 text-xs font-semibold transition-colors sm:flex-row sm:gap-3">

                    <span class="min-w-0 text-center">
                        Fechados
                    </span>

                    <span
                        :class="tab === 'closed'
                            ? 'border-[#B3261E] bg-[#B3832F] text-[#2A1A08]'
                            : 'border-[#E4DDD2] bg-[#FAF7F2] text-[#7C7268]'"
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
                                'badge_color' => 'text-[#2E8B47] bg-[#40B759]/10 border-[#40B759]/30'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[#EAE4DA] bg-[#F6F2EC] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#2A211B]">
                                Nenhum chamado aberto
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#7C7268]">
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

                        <div class="border border-[#EAE4DA] bg-[#F6F2EC] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#2A211B]">
                                Nenhum chamado respondido
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#7C7268]">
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
                                'badge_color' => 'text-[#7C7268] bg-[#FFFFFF] border-[#E4DDD2]'
                            ]) ?>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="border border-[#EAE4DA] bg-[#F6F2EC] px-5 py-12 text-center">

                            <h3 class="text-sm font-bold text-[#2A211B]">
                                Nenhum chamado fechado
                            </h3>

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#7C7268]">
                                O histórico de chamados finalizados aparecerá aqui.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</section>
