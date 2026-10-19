<div class="bg-zinc-950 text-zinc-400" x-data="{ showImage: false }">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => $ticket->subject]) ?>
    </div>

    <div class="px-4 py-6 space-y-6">
        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-zinc-900/40 p-4 border border-zinc-900  rounded">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-zinc-700 bg-zinc-800 text-zinc-300">
                    <?= e((['financial' => 'Financeiro & Compras', 'technical' => 'Problemas Técnicos & Erros', 'bugs' => 'Reportar Bugs', 'complaints' => 'Denúncias & Revisão de Ban'][$ticket->department] ?? $ticket->department)) ?>
                </span>

                <?php if ($ticket->status === 'open'): ?>
                    <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-emerald-500/20 bg-emerald-500/10 text-emerald-500">
                        Aberto
                    </span>
                <?php elseif ($ticket->status === 'answered'): ?>
                    <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-amber-500/20 bg-amber-500/10 text-amber-500">
                        Respondido
                    </span>
                <?php else: ?>
                    <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-zinc-700 bg-zinc-800 text-zinc-500">
                        Fechado
                    </span>
                <?php endif; ?>
            </div>

            <a href="<?= e(to('user.tickets.index')) ?>"
                class="w-full sm:w-auto px-4 py-2 flex items-center justify-center gap-2 rounded border border-zinc-800 bg-zinc-900 hover:bg-zinc-800 text-sm font-medium text-zinc-300 transition-all duration-200">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Voltar
            </a>
        </div>

        <?php if ($ticket->image): ?>
            <button @click="showImage = !showImage" class="px-4 py-2 flex items-center justify-center gap-2 rounded border border-zinc-800 bg-zinc-900 hover:bg-zinc-800 text-sm font-medium text-zinc-300 transition-all duration-200">
                <i x-show="!showImage" data-lucide="eye" class="w-4 h-4"></i>
                <i x-show="showImage" data-lucide="x" class="w-4 h-4"></i>
                <span x-text="showImage ? 'Ocultar Anexo' : 'Visualizar Anexo'"></span>
            </button>
            <div x-show="showImage" class="flex justify-center items-center">
                <img x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95" src="<?= e(src('platform/tickets/' . $ticket->image)) ?>"
                    alt="Anexo do Chamado" class="w-full h-auto aspect-video rounded-lg">
            </div>
        <?php endif; ?>

        <div x-data x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
            class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar scroll-smooth">
            <?php foreach ($messages as $msg): ?>
                <?php if ($msg->sender_type === 'player'): ?>
                    <div class="flex flex-col items-end space-y-1 max-w-[85%] ml-auto">
                        <div class="bg-zinc-900 border border-zinc-800 p-4 rounded-2xl rounded-tr-sm text-zinc-200 text-sm shadow-md w-full">
                            <?= nl2br($msg->message) ?>
                        </div>
                        <span class="text-[10px] text-zinc-600 px-1">
                            Você • <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                        </span>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-start space-y-1 max-w-[85%] mr-auto">
                        <div class="bg-zinc-800/80 border border-zinc-700 p-4 rounded-2xl rounded-tl-sm text-zinc-100 text-sm shadow-md w-full">
                            <?= nl2br($msg->message) ?>
                        </div>
                        <span class="text-[10px] text-amber-500 font-semibold px-1 flex items-center gap-1">
                            <i data-lucide="shield-check" class="w-3 h-3"></i>
                            Staff • <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                        </span>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($ticket->status !== 'closed'): ?>
            <div class="pt-4 border-t border-zinc-900">
                <form action="<?= e(to('user.tickets.reply', ['ticket' => $ticket->id])) ?>" method="POST">
                    <?= csrf() ?>
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-zinc-300">
                            Sua Resposta
                        </label>
                        <textarea name="message" rows="4" required
                            placeholder="Digite sua resposta ou informações adicionais aqui..."
                            class="w-full px-4 py-3 bg-zinc-900 border border-zinc-800  rounded text-zinc-200 placeholder-zinc-600 focus:outline-none focus:border-zinc-700 resize-none text-sm transition-all duration-200"></textarea>
                    </div>

                    <div class="flex justify-end pt-3">
                        <button type="submit"
                            class="px-5 py-2.5 flex items-center gap-2  rounded bg-zinc-800 border border-zinc-700 hover:bg-zinc-700 text-zinc-100 text-sm font-medium shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                            <i data-lucide="send" class="w-4 h-4 text-emerald-500"></i>
                            Enviar Resposta
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="p-4 bg-zinc-900/20 border border-dashed border-zinc-800  rounded text-center">
                <p class="text-sm text-zinc-600 flex items-center justify-center gap-2">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    Este ticket foi marcado como resolvido e encerrado. Não é possível enviar novas respostas.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>