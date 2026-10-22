
<section
    x-data="{ showImage: false }"
    class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="min-w-0">

            <?= view('_components.web.title', [
                'title' => $ticket->subject
            ]) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Acompanhe as mensagens e o andamento do seu chamado.
            </p>

        </div>

        <a
            href="<?= e(to('user.tickets.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-[#E8C294]">

            Voltar aos Chamados

        </a>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#969398]">
                    Departamento responsável
                </p>

                <p class="text-sm font-bold text-[#F0ECE7]">
                    <?= e(([
                        'financial' => 'Financeiro & Compras',
                        'technical' => 'Problemas Técnicos & Erros',
                        'bugs' => 'Reportar Bugs',
                        'complaints' => 'Denúncias & Revisão de Ban'
                    ][$ticket->department] ?? $ticket->department)) ?>
                </p>

            </div>

            <div class="flex flex-col items-start gap-2 sm:items-end">

                <span class="text-xs font-semibold text-[#969398]">
                    Status do chamado
                </span>

                <?php if ($ticket->status === 'open'): ?>

                    <span class="inline-flex rounded-md border border-emerald-500/25 bg-emerald-500/10 px-3 py-1.5 text-xs font-bold text-emerald-400">
                        Aberto
                    </span>

                <?php elseif ($ticket->status === 'answered'): ?>

                    <span class="inline-flex rounded-md border border-amber-500/25 bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400">
                        Respondido
                    </span>

                <?php else: ?>

                    <span class="inline-flex rounded-md border border-white/10 bg-[#292A2F] px-3 py-1.5 text-xs font-bold text-[#969398]">
                        Fechado
                    </span>

                <?php endif; ?>

            </div>

        </div>

        <?php if ($ticket->image): ?>

            <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                    <div>

                        <h3 class="text-xs font-bold text-[#F0ECE7]">
                            Anexo do Chamado
                        </h3>

                        <p class="mt-1 text-xs text-[#969398]">
                            Arquivo enviado junto à solicitação.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="showImage = !showImage"
                        :aria-expanded="showImage"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md border border-[#71583C] bg-[#29241F] px-4 py-2 text-xs font-bold text-[#E8C294] transition-colors hover:border-[#C49B6B] hover:bg-[#3A2F23]">

                        <span x-text="showImage ? 'Ocultar Anexo' : 'Visualizar Anexo'">
                            Visualizar Anexo
                        </span>

                    </button>

                </div>

                <div
                    x-show="showImage"
                    x-transition.opacity.duration.200ms
                    x-cloak
                    class="border-t border-white/10 bg-[#101114] p-4">

                    <div class="flex items-center justify-center">

                        <img
                            src="<?= e(src('platform/tickets/' . $ticket->image)) ?>"
                            alt="Anexo do chamado"
                            class="max-h-[500px] h-auto w-auto max-w-full rounded-md object-contain" />

                    </div>

                </div>

            </div>

        <?php endif; ?>

        <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                <div>

                    <h2 class="text-sm font-bold text-[#F0ECE7]">
                        Histórico da Conversa
                    </h2>

                    <p class="mt-1 text-xs text-[#969398]">
                        Mensagens trocadas com nossa equipe.
                    </p>

                </div>

                <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#D6AF80]">
                    <?= e(count($messages)) ?> mensagens
                </span>

            </div>

            <div
                x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
                class="max-h-[500px] min-h-48 space-y-5 overflow-y-auto bg-[#17181B] p-4 scroll-smooth sm:p-5">

                <?php foreach ($messages as $msg): ?>

                    <?php if ($msg->sender_type === 'player'): ?>

                        <div class="ml-auto flex w-full max-w-xl flex-col items-end gap-2">

                            <div class="max-w-full rounded-lg rounded-tr-sm border border-[#71583C] bg-[#30281F] px-4 py-3">

                                <p class="break-words text-sm leading-6 text-[#EDE6DC]">
                                    <?= nl2br(e($msg->message)) ?>
                                </p>

                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 px-1">

                                <span class="text-xs font-bold text-[#D6AF80]">
                                    Você
                                </span>

                                <span class="text-xs text-[#888388]">
                                    <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                                </span>

                            </div>

                        </div>

                    <?php else: ?>

                        <div class="mr-auto flex w-full max-w-xl flex-col items-start gap-2">

                            <div class="max-w-full rounded-lg rounded-tl-sm border border-white/10 bg-[#28292E] px-4 py-3">

                                <p class="break-words text-sm leading-6 text-[#EDEAE6]">
                                    <?= nl2br(e($msg->message)) ?>
                                </p>

                            </div>

                            <div class="flex flex-wrap items-center gap-2 px-1">

                                <span class="text-xs font-bold text-[#C49B6B]">
                                    Equipe de Suporte
                                </span>

                                <span class="text-xs text-[#888388]">
                                    <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                                </span>

                            </div>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

        </div>

        <?php if ($ticket->status !== 'closed'): ?>

            <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                    <h3 class="text-sm font-bold text-[#F0ECE7]">
                        Enviar Resposta
                    </h3>

                    <p class="mt-1 text-xs leading-5 text-[#969398]">
                        Envie uma mensagem ou forneça mais informações sobre sua solicitação.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.tickets.reply', [
                        'ticket' => $ticket->id
                    ])) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5">

                    <?= csrf() ?>

                    <div class="space-y-2">

                        <label
                            for="ticket-reply"
                            class="block text-xs font-semibold text-[#C9C4BE]">

                            Sua Resposta

                        </label>

                        <textarea
                            name="message"
                            id="ticket-reply"
                            rows="5"
                            required
                            placeholder="Digite sua resposta ou informações adicionais aqui..."
                            class="block w-full resize-y rounded-md border border-white/10 bg-[#25262A] px-4 py-3 text-sm leading-6 text-[#DDD8D3] outline-none transition-colors placeholder:text-[#77767B] hover:border-[#806348] focus:border-[#C49B6B]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-red-400">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="flex flex-col gap-3 border-t border-white/10 pt-4 sm:flex-row sm:items-center sm:justify-between">

                        <p class="text-xs leading-5 text-[#969398]">
                            Sua mensagem será enviada para a equipe de suporte.
                        </p>

                        <button
                            type="submit"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] sm:w-auto">

                            Enviar Resposta

                        </button>

                    </div>

                </form>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-6 text-center">

                <span class="inline-flex rounded-md border border-white/10 bg-[#292A2F] px-3 py-1.5 text-xs font-semibold text-[#AAA4A0]">
                    Chamado encerrado
                </span>

                <h3 class="mt-3 text-sm font-bold text-[#F0ECE7]">
                    Este atendimento foi finalizado
                </h3>

                <p class="mx-auto mt-2 max-w-lg text-xs leading-6 text-[#969398]">
                    Este ticket foi marcado como resolvido e encerrado. Não é possível enviar novas respostas.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
