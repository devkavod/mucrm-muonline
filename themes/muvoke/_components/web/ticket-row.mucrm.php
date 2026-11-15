<?php
/* Linha de chamado (Tickets.vue). Params: ticket, status ('open' | 'answered' | 'closed'). */
require_once base_path('themes/muvoke/_helpers.php');

$status = $status ?? $ticket->status ?? 'open';
$chip   = ['open' => ['chip-ok', 'Aberto'], 'answered' => ['chip-gold', 'Respondido']][$status] ?? ['chip', 'Fechado'];
$labels = ['financial' => 'Financeiro & Compras', 'technical' => 'Problemas Técnicos & Erros', 'bugs' => 'Reportar Bugs', 'complaints' => 'Denúncias & Revisão de Ban'];
?>
<li>
    <a href="<?= e(to('user.tickets.show', ['ticket' => $ticket->id])) ?>"
        class="group flex items-center justify-between gap-4 rounded-2xl border border-zinc-800 bg-black/25 p-4 transition-colors hover:border-blue-500/50">
        <span class="min-w-0">
            <span class="flex flex-wrap items-center gap-2">
                <span class="<?= $chip[0] ?>"><?= $chip[1] ?></span>
                <span class="chip"><?= e($labels[$ticket->department] ?? $ticket->department) ?></span>
            </span>
            <span class="mt-2 block truncate font-semibold text-zinc-100 group-hover:text-blue-300"><?= e($ticket->subject) ?></span>
            <span class="mt-0.5 block text-xs text-zinc-500">Atualizado em <?= e(muvoke_when($ticket->updated_at)) ?> · <?= e($ticket->messages_count) ?> mensagens</span>
        </span>
        <span class="shrink-0 font-display text-[11px] font-bold uppercase text-blue-400">Abrir ›</span>
    </a>
</li>
