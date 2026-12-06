
<section
    x-data="{ showImage: false }"
    class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', [
                'title' => $ticket->subject
            ]) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Acompanhe as mensagens e o andamento do seu chamado.
            </p>

        </div>

        <a href="<?= e(to('user.tickets.index')) ?>" class="tc-back">&laquo; Voltar aos Chamados</a>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-wrap items-center justify-between gap-4 border border-[#1a1a1a] bg-[#0d0d0d] p-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#9A9A9A]">
                    Departamento responsável
                </p>

                <p class="break-words text-sm font-bold text-[#EFEFEF]">
                    <?= e(([
                        'financial' => 'Financeiro & Compras',
                        'technical' => 'Problemas Técnicos & Erros',
                        'bugs' => 'Reportar Bugs',
                        'complaints' => 'Denúncias & Revisão de Ban'
                    ][$ticket->department] ?? $ticket->department)) ?>
                </p>

            </div>

            <div class="flex flex-col items-start gap-2 sm:items-end">

                <span class="text-xs font-semibold text-[#9A9A9A]">
                    Status do chamado
                </span>

                <?php if ($ticket->status === 'open'): ?>

                    <span class="inline-flex border border-[#40B759]/30 bg-[#40B759]/10 px-3 py-1.5 text-xs font-bold text-[#4CD07A]">
                        Aberto
                    </span>

                <?php elseif ($ticket->status === 'answered'): ?>

                    <span class="inline-flex border border-amber-500/30 bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400">
                        Respondido
                    </span>

                <?php else: ?>

                    <span class="inline-flex border border-[#1a1a1a] bg-[#0d0d0d] px-3 py-1.5 text-xs font-bold text-[#9A9A9A]">
                        Fechado
                    </span>

                <?php endif; ?>

            </div>

        </div>

        <?php if ($ticket->image): ?>

            <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                    <div class="min-w-0">

                        <h3 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                            Anexo do Chamado
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-[#9A9A9A]">
                            Arquivo enviado junto à solicitação.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="showImage = !showImage"
                        :aria-expanded="showImage"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[#191919] bg-[#111111] px-4 py-2 text-xs font-bold text-[#4EA4A5] transition-colors hover:border-[#4EA4A5] hover:bg-[#4EA4A5] hover:text-[#0D0D0D]">

                        <span x-text="showImage ? 'Ocultar Anexo' : 'Visualizar Anexo'">
                            Visualizar Anexo
                        </span>

                    </button>

                </div>

                <div
                    x-show="showImage"
                    x-transition.opacity.duration.200ms
                    x-cloak
                    class="border-t border-[#1a1a1a] bg-[#101010] p-3 sm:p-4">

                    <div class="flex min-w-0 items-center justify-center">

                        <img
                            src="<?= e(src('platform/tickets/' . $ticket->image)) ?>"
                            alt="Anexo do chamado"
                            class="h-auto max-h-[500px] w-auto max-w-full object-contain" />

                    </div>

                </div>

            </div>

        <?php endif; ?>

        <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                <div class="min-w-0">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                        Histórico da Conversa
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-[#9A9A9A]">
                        Mensagens trocadas com nossa equipe.
                    </p>

                </div>

                <span class="shrink-0 text-xs font-bold text-[#4EA4A5]">
                    <?= e(count($messages)) ?> mensagens
                </span>

            </div>

            <div
                x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
                class="max-h-[500px] min-h-48 space-y-4 overflow-y-auto bg-[#101010] p-3 scroll-smooth sm:p-5">

                <?php foreach ($messages as $msg): ?>

                    <?php if ($msg->sender_type === 'player'): ?>

                        <div class="ml-auto flex w-full max-w-xl min-w-0 flex-col items-end gap-2">

                            <div class="max-w-[92%] min-w-0 border border-[#191919] bg-[#111111] px-3 py-3 sm:max-w-[85%] sm:px-4">

                                <p class="break-words text-sm leading-6 text-[#EBEBEB]">
                                    <?= nl2br(e($msg->message)) ?>
                                </p>

                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 px-1">

                                <span class="text-xs font-bold text-[#4EA4A5]">
                                    Você
                                </span>

                                <span class="text-xs tabular-nums text-[#8F8F8F]">
                                    <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                                </span>

                            </div>

                        </div>

                    <?php else: ?>

                        <div class="mr-auto flex w-full max-w-xl min-w-0 flex-col items-start gap-2">

                            <div class="max-w-[92%] min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] px-3 py-3 sm:max-w-[85%] sm:px-4">

                                <p class="break-words text-sm leading-6 text-[#EDEAE6]">
                                    <?= nl2br(e($msg->message)) ?>
                                </p>

                            </div>

                            <div class="flex flex-wrap items-center gap-2 px-1">

                                <span class="text-xs font-bold text-[#D4D4D4]">
                                    Equipe de Suporte
                                </span>

                                <span class="text-xs tabular-nums text-[#8F8F8F]">
                                    <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                                </span>

                            </div>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

        </div>

        <?php if ($ticket->status !== 'closed'): ?>

            <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

                <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                    <h3 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                        Enviar Resposta
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                        Envie uma mensagem ou forneça mais informações sobre sua solicitação.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.tickets.reply', [
                        'ticket' => $ticket->id
                    ])) ?>"
                    method="POST"
                    class="space-y-4 p-3 sm:p-4">

                    <?= csrf() ?>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="ticket-reply"
                            class="block text-xs font-semibold text-[#D4D4D4]">

                            Sua Resposta

                        </label>

                        <textarea
                            name="message"
                            id="ticket-reply"
                            rows="5"
                            required
                            placeholder="Digite sua resposta ou informações adicionais aqui..."
                            class="block w-full min-w-0 resize-y border border-[#202020] bg-[#0d0d0d] px-3 py-3 text-sm leading-6 text-[#EFEFEF] outline-none transition-colors placeholder:text-[#8c8c8c] hover:border-[#191919] focus:border-[#4EA4A5]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-[#FF6B6B]">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="flex flex-col gap-3 border-t border-[#1a1a1a] pt-4 sm:flex-row sm:items-center sm:justify-between">

                        <p class="text-xs leading-5 text-[#9A9A9A]">
                            Sua mensagem será enviada para a equipe de suporte.
                        </p>

                        <button
                            type="submit"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#4EA4A5] px-5 py-2.5 text-xs font-bold uppercase text-[#0D0D0D] transition-colors hover:bg-[#4EA4A5] sm:w-auto">

                            Enviar Resposta

                        </button>

                    </div>

                </form>

            </div>

        <?php else: ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d] px-4 py-6 text-center">

                <span class="inline-flex border border-[#1a1a1a] bg-[#0d0d0d] px-3 py-1.5 text-xs font-semibold text-[#9A9A9A]">
                    Chamado encerrado
                </span>

                <h3 class="mt-3 text-sm font-bold text-[#EFEFEF]">
                    Este atendimento foi finalizado
                </h3>

                <p class="mx-auto mt-2 max-w-lg text-xs leading-6 text-[#9A9A9A]">
                    Este ticket foi marcado como resolvido e encerrado. Não é possível enviar novas respostas.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
