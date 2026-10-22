
<a href="<?= e(to('user.tickets.show', ['ticket' => $ticket->id])) ?>"
    class="group flex min-w-0 flex-col gap-4 rounded-lg border border-white/10 bg-[#1A1B1F] p-4 transition-colors duration-200 hover:border-[#A68055] hover:bg-[#202125] sm:flex-row sm:items-center sm:justify-between">

    <div class="min-w-0 flex-1">

        <div class="mb-2.5 flex flex-wrap items-center gap-2">

            <span class="inline-flex max-w-full items-center rounded border border-[#6C5439] bg-[#2B241D] px-2.5 py-1 text-xs font-semibold text-[#D7AF7F]">

                <?= e(([
                    'financial' => 'Financeiro & Compras',
                    'technical' => 'Problemas Técnicos & Erros',
                    'bugs' => 'Reportar Bugs',
                    'complaints' => 'Denúncias & Revisão de Ban'
                ][$ticket->department] ?? $ticket->department)) ?>

            </span>

        </div>

        <h4 class="truncate text-sm font-semibold text-[#F0ECE7] transition-colors group-hover:text-[#E8C294]"
            title="<?= e($ticket->subject) ?>">
            <?= e($ticket->subject) ?>
        </h4>

        <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1">

            <time datetime="<?= e($ticket->updated_at->format('c')) ?>"
                class="text-xs text-[#979398]">
                Atualizado em <?= e($ticket->updated_at->format('d/m/Y H:i')) ?>
            </time>

            <span class="text-xs font-medium text-[#B9A48A]">
                <?= e($ticket->messages_count) ?>
                <?= (int) $ticket->messages_count === 1 ? 'mensagem' : 'mensagens' ?>
            </span>

        </div>

    </div>

    <span class="flex shrink-0 items-center justify-between gap-3 border-t border-white/10 pt-3 text-xs font-semibold text-[#C9A77D] transition-colors group-hover:text-[#EAC598] sm:border-l sm:border-t-0 sm:py-2 sm:pl-4">

        Ver chamado

        <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-1">
            →
        </span>

    </span>

</a>
