
<a href="<?= e(to('user.tickets.show', ['ticket' => $ticket->id])) ?>"
    class="group flex min-w-0 flex-col gap-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-4 transition-colors duration-200 hover:border-[var(--ml-line-glow)] hover:bg-[var(--ml-surface)] sm:flex-row sm:items-center sm:justify-between">

    <div class="min-w-0 flex-1">

        <div class="mb-3 flex flex-wrap items-center gap-2">

            <span class="inline-flex max-w-full items-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-2.5 py-1 text-xs font-semibold text-[var(--ml-accent-bright)]">

                <?= e(([
                    'financial' => 'Financeiro & Compras',
                    'technical' => 'Problemas Técnicos & Erros',
                    'bugs' => 'Reportar Bugs',
                    'complaints' => 'Denúncias & Revisão de Ban'
                ][$ticket->department] ?? $ticket->department)) ?>

            </span>

        </div>

        <h4 class="truncate text-sm font-semibold text-[var(--ml-text)] transition-colors group-hover:text-[var(--ml-accent-bright)]"
            title="<?= e($ticket->subject) ?>">
            <?= e($ticket->subject) ?>
        </h4>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">

            <time datetime="<?= e($ticket->updated_at->format('c')) ?>"
                class="text-xs text-[var(--ml-mute)]">
                Atualizado em <?= e($ticket->updated_at->format('d/m/Y H:i')) ?>
            </time>

            <span class="text-xs font-medium text-[#d7d2c8]">
                <?= e($ticket->messages_count) ?>
                <?= (int) $ticket->messages_count === 1 ? 'mensagem' : 'mensagens' ?>
            </span>

        </div>

    </div>

    <span class="flex shrink-0 items-center border-t border-[var(--ml-line)] pt-3 text-xs font-bold uppercase text-[var(--ml-accent)] transition-colors group-hover:text-[var(--ml-accent-bright)] sm:border-l sm:border-t-0 sm:py-2 sm:pl-4">
        Ver chamado
    </span>

</a>
