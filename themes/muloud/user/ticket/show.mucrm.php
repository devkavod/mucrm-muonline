
<section
    x-data="{ showImage: false }"
    class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', [
                'title' => $ticket->subject
            ]) ?>

            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                Acompanhe as mensagens e o andamento do seu chamado.
            </p>

        </div>

        <a
            href="<?= e(to('user.tickets.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-4 py-2 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-text)]">

            Voltar aos Chamados

        </a>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-wrap items-center justify-between gap-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                    Departamento responsável
                </p>

                <p class="break-words text-sm font-bold text-[var(--ml-text)]">
                    <?= e(([
                        'financial' => 'Financeiro & Compras',
                        'technical' => 'Problemas Técnicos & Erros',
                        'bugs' => 'Reportar Bugs',
                        'complaints' => 'Denúncias & Revisão de Ban'
                    ][$ticket->department] ?? $ticket->department)) ?>
                </p>

            </div>

            <div class="flex flex-col items-start gap-2 sm:items-end">

                <span class="text-xs font-semibold text-[var(--ml-mute)]">
                    Status do chamado
                </span>

                <?php if ($ticket->status === 'open'): ?>

                    <span class="inline-flex border border-[#40B759]/30 bg-[#40B759]/10 px-3 py-1.5 text-xs font-bold text-[#40B759]">
                        Aberto
                    </span>

                <?php elseif ($ticket->status === 'answered'): ?>

                    <span class="inline-flex border border-amber-500/30 bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400">
                        Respondido
                    </span>

                <?php else: ?>

                    <span class="inline-flex border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-1.5 text-xs font-bold text-[var(--ml-mute)]">
                        Fechado
                    </span>

                <?php endif; ?>

            </div>

        </div>

        <?php if ($ticket->image): ?>

            <div class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                    <div class="min-w-0">

                        <h3 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
                            Anexo do Chamado
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-[var(--ml-mute)]">
                            Arquivo enviado junto à solicitação.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="showImage = !showImage"
                        :aria-expanded="showImage"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-4 py-2 text-xs font-bold text-[var(--ml-gold)] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-accent)] hover:text-[var(--ml-on-accent)]">

                        <span x-text="showImage ? 'Ocultar Anexo' : 'Visualizar Anexo'">
                            Visualizar Anexo
                        </span>

                    </button>

                </div>

                <div
                    x-show="showImage"
                    x-transition.opacity.duration.200ms
                    x-cloak
                    class="border-t border-[var(--ml-line)] bg-[var(--ml-panel)] p-3 sm:p-4">

                    <div class="flex min-w-0 items-center justify-center">

                        <img
                            src="<?= e(src('platform/tickets/' . $ticket->image)) ?>"
                            alt="Anexo do chamado"
                            class="h-auto max-h-[500px] w-auto max-w-full object-contain" />

                    </div>

                </div>

            </div>

        <?php endif; ?>

        <div class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                <div class="min-w-0">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
                        Histórico da Conversa
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-[var(--ml-mute)]">
                        Mensagens trocadas com nossa equipe.
                    </p>

                </div>

                <span class="shrink-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-1.5 text-xs font-semibold text-[var(--ml-gold)]">
                    <?= e(count($messages)) ?> mensagens
                </span>

            </div>

            <div
                x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
                class="max-h-[500px] min-h-48 space-y-4 overflow-y-auto bg-[var(--ml-panel)] p-3 scroll-smooth sm:p-5">

                <?php foreach ($messages as $msg): ?>

                    <?php if ($msg->sender_type === 'player'): ?>

                        <div class="ml-auto flex w-full max-w-xl min-w-0 flex-col items-end gap-2">

                            <div class="max-w-[92%] min-w-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-3 sm:max-w-[85%] sm:px-4">

                                <p class="break-words text-sm leading-6 text-[var(--ml-text)]">
                                    <?= nl2br(e($msg->message)) ?>
                                </p>

                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 px-1">

                                <span class="text-xs font-bold text-[var(--ml-gold)]">
                                    Você
                                </span>

                                <span class="text-xs tabular-nums text-[var(--ml-mute)]">
                                    <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                                </span>

                            </div>

                        </div>

                    <?php else: ?>

                        <div class="mr-auto flex w-full max-w-xl min-w-0 flex-col items-start gap-2">

                            <div class="max-w-[92%] min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-3 sm:max-w-[85%] sm:px-4">

                                <p class="break-words text-sm leading-6 text-[var(--ml-text)]">
                                    <?= nl2br(e($msg->message)) ?>
                                </p>

                            </div>

                            <div class="flex flex-wrap items-center gap-2 px-1">

                                <span class="text-xs font-bold text-[#d7d2c8]">
                                    Equipe de Suporte
                                </span>

                                <span class="text-xs tabular-nums text-[var(--ml-mute)]">
                                    <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                                </span>

                            </div>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

        </div>

        <?php if ($ticket->status !== 'closed'): ?>

            <div class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                <div class="border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                    <h3 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
                        Enviar Resposta
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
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
                            class="block text-xs font-semibold text-[#d7d2c8]">

                            Sua Resposta

                        </label>

                        <textarea
                            name="message"
                            id="ticket-reply"
                            rows="5"
                            required
                            placeholder="Digite sua resposta ou informações adicionais aqui..."
                            class="block w-full min-w-0 resize-y border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-3 text-sm leading-6 text-[var(--ml-text)] outline-none transition-colors placeholder:text-[#7a756c] hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-[#F65151]">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="flex flex-col gap-3 border-t border-[var(--ml-line)] pt-4 sm:flex-row sm:items-center sm:justify-between">

                        <p class="text-xs leading-5 text-[var(--ml-mute)]">
                            Sua mensagem será enviada para a equipe de suporte.
                        </p>

                        <button
                            type="submit"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[var(--ml-accent)] px-5 py-2.5 text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] sm:w-auto">

                            Enviar Resposta

                        </button>

                    </div>

                </form>

            </div>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-4 py-6 text-center">

                <span class="inline-flex border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-1.5 text-xs font-semibold text-[var(--ml-mute)]">
                    Chamado encerrado
                </span>

                <h3 class="mt-3 text-sm font-bold text-[var(--ml-text)]">
                    Este atendimento foi finalizado
                </h3>

                <p class="mx-auto mt-2 max-w-lg text-xs leading-6 text-[var(--ml-mute)]">
                    Este ticket foi marcado como resolvido e encerrado. Não é possível enviar novas respostas.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
