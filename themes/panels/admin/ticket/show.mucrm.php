<div class="bg-white text-zinc-600 rounded-2xl border border-zinc-100 shadow-sm" x-data="{ showImage: false }">
    <?= view('__components.web.title', ['title' => $ticket->subject]) ?>

    <div class="px-4 py-6 space-y-6">
        <?= view('panels.admin.__components.alert-message') ?>

        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 bg-zinc-50 p-4 border border-zinc-200  rounded">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-zinc-200 bg-zinc-100 text-zinc-700">
                    <?= e((['financial' => 'Financeiro & Compras', 'technical' => 'Problemas Técnicos & Erros', 'bugs' => 'Reportar Bugs', 'complaints' => 'Denúncias & Revisão de Ban'][$ticket->department] ?? $ticket->department)) ?>
                </span>

                <?php if ($ticket->status === 'open'): ?>
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-emerald-200 bg-emerald-50 text-emerald-600">
                    Aberto
                </span>
                <?php elseif ($ticket->status === 'answered'): ?>
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-amber-200 bg-amber-50 text-amber-600">
                    Respondido
                </span>
                <?php else: ?>
                <span class="text-xs uppercase tracking-wider font-semibold px-2 py-0.5 rounded border border-zinc-200 bg-zinc-100 text-zinc-400">
                    Fechado
                </span>
                <?php endif; ?>
            </div>

            <?php if ($ticket->status !== 'closed'): ?>
            <form action="<?= e(to('admin.tickets.close', ['ticket' => $ticket->id])) ?>" method="POST" class="m-0 flex items-center gap-3 bg-white border border-zinc-200/60 px-3 py-1.5  rounded shadow-sm w-full lg:w-auto justify-between lg:justify-start">
                <?= csrf() ?>
                <?= method('PUT') ?>
                <span class="text-xs text-zinc-500 font-medium">
                    Deseja finalizar este ticket?
                </span>
                <button type="submit" class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors focus:outline-none bg-zinc-300">
                    <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform translate-x-1"></span>
                </button>
            </form>
            <?php else: ?>
            <div class="flex items-center gap-2 bg-zinc-100/80 border border-zinc-200/60 px-3 py-1.5  rounded shadow-sm w-full lg:w-auto">
                <i data-lucide="lock" class="w-3.5 h-3.5 text-zinc-400 shrink-0"></i>
                <span class="text-[11px] text-zinc-500 font-medium leading-tight">
                    Este ticket foi encerrado. O envio de uma nova resposta reabrirá o chamado automaticamente.
                </span>
            </div>
            <?php endif; ?>

            <a href="<?= e(to('admin.tickets.index')) ?>"
                class="w-full lg:w-auto px-4 py-2 flex items-center justify-center gap-2 rounded border border-zinc-200 bg-white hover:bg-zinc-50 text-sm font-medium text-zinc-700 shadow-sm transition-all duration-200">
                <i data-lucide="arrow-left" class="w-4 h-4 text-zinc-500"></i>
                Voltar
            </a>
        </div>

        <?php if ($ticket->image): ?>
        <button @click="showImage = !showImage" class="px-4 py-2 flex items-center justify-center gap-2 rounded border border-zinc-800 bg-zinc-900 hover:bg-zinc-800 text-sm font-medium text-zinc-300 transition-all duration-200">
            <i x-show="!showImage" data-lucide="eye" class="w-4 h-4"></i>
            <i x-show="showImage" data-lucide="x" class="w-4 h-4"></i>
            <span x-text="showImage ? 'Ocultar Anexo' : 'Visualizar Anexo'"></span>
        </button>
        <div x-show="showImage" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" 
            x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="flex justify-center items-center">
            <img x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" 
                x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-300" 
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" 
                src="<?= e(src('platform/tickets/' . $ticket->image)) ?>" alt="Anexo do Chamado" 
                class="w-full h-auto aspect-video max-w-5xl rounded-lg">
        </div>
        <?php endif; ?>

        <div x-data x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
            class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar scroll-smooth">
            <?php foreach ($messages as $msg): ?>
            <?php if ($msg->sender_type === 'player'): ?>
            <div class="flex flex-col items-start space-y-1 max-w-[85%] mr-auto">
                <div class="bg-zinc-100 border border-zinc-200 p-4 rounded-2xl rounded-tl-sm text-zinc-800 text-sm shadow-sm w-full">
                    <?= nl2br($msg->message) ?>
                </div>
                <span class="text-[10px] text-zinc-400 px-1">
                    Jogador (<?= e($msg->sender_id) ?>) • <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                </span>
            </div>
            <?php else: ?>
            <div class="flex flex-col items-end space-y-1 max-w-[85%] ml-auto">
                <div class="bg-zinc-800 border border-zinc-900 p-4 rounded-2xl rounded-tr-sm text-zinc-100 text-sm shadow-md w-full">
                    <?= nl2br($msg->message) ?>
                </div>
                <span class="text-[10px] text-amber-600 font-semibold px-1 flex items-center gap-1">
                    <i data-lucide="shield-check" class="size-3"></i>
                    Staff • <?= e($msg->created_at->format('d/m/Y H:i')) ?>
                </span>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="pt-4 border-t border-zinc-100">
            <form action="<?= e(to('admin.tickets.reply', ['ticket' => $ticket->id])) ?>" method="POST">
                <?= csrf() ?>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-zinc-700">
                        Sua Resposta
                    </label>
                    <textarea name="message" rows="4" required
                        placeholder="Digite sua resposta ou informações adicionais aqui..."
                        class="w-full px-4 py-3 bg-white border border-zinc-200  rounded text-zinc-800 placeholder-zinc-400 focus:outline-none focus:border-zinc-400 focus:ring-1 focus:ring-zinc-400 resize-none text-sm shadow-sm transition-all duration-200"></textarea>
                </div>

                <div class="flex justify-end pt-3">
                    <button type="submit"
                        class="px-5 py-2.5 flex items-center gap-2  rounded bg-zinc-900 border border-zinc-800 hover:bg-zinc-800 text-white text-sm font-medium shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                        <i data-lucide="send" class="w-4 h-4 text-emerald-400"></i>
                        Enviar Resposta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>