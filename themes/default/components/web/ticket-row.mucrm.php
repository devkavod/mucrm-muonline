<div class="bg-zinc-900/50 border border-zinc-900 hover:border-zinc-800 p-4 rounded-xl flex items-center justify-between transition-all duration-300 group">
    <div class="flex items-center gap-4 min-w-0">
        <div class="p-2.5 rounded-lg bg-zinc-950 border border-zinc-800 text-zinc-500 group-hover:text-zinc-300 transition-all duration-300">
            <i data-lucide="help-circle" class="w-5 h-5"></i>
        </div>
        <div class="min-w-0">
            <span class="text-[10px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded border <?= e($badge_color) ?>">
                <?= e((['financial' => 'Financeiro & Compras', 'technical' => 'Problemas Técnicos & Erros', 'bugs' => 'Reportar Bugs', 'complaints' => 'Denúncias & Revisão de Ban'][$ticket->department] ?? $ticket->department)) ?>
            </span>
            <h4 class="text-zinc-200 font-semibold text-sm mt-1.5 truncate group-hover:text-zinc-100 transition-colors">
                <?= e($ticket->subject) ?>
            </h4>
            <div class="flex items-center gap-3 mt-1">
                <p class="text-[11px] text-zinc-400">
                    Atualizado em: <?= e($ticket->updated_at->format('d/m/Y H:i')) ?>
                </p>
                <span class="text-[10px] text-zinc-500">•</span>
                <span class="text-[11px] text-zinc-400">
                    <?= e($ticket->messages_count) ?> Mensagens
                </span>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <a href="<?= e(to('user.tickets.show', ['ticket' => $ticket->id])) ?>" 
           class="p-2 bg-zinc-950 border border-zinc-800 text-zinc-400 hover:text-zinc-100 rounded-lg transition-all duration-300 hover:bg-zinc-900 shadow-md">
            <i data-lucide="eye" class="w-4 h-4"></i>
        </a>
    </div>
</div>