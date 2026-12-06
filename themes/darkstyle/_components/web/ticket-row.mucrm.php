
<a href="<?= e(to('user.tickets.show', ['ticket' => $ticket->id])) ?>"
    class="group flex min-w-0 flex-col gap-4 border border-[#1a1a1a] bg-[#0E0E0E] p-4 transition-colors duration-200 hover:border-[#444444] hover:bg-[#202020] sm:flex-row sm:items-center sm:justify-between">

    <div class="min-w-0 flex-1">

        <div class="mb-3 flex flex-wrap items-center gap-2">

            <span class="inline-flex max-w-full items-center border border-[#1a1a1a] bg-[#0d0d0d] px-2.5 py-1 text-xs font-semibold text-[#FFFFFF]">

                <?= e(([
                    'financial' => 'Financeiro & Compras',
                    'technical' => 'Problemas Técnicos & Erros',
                    'bugs' => 'Reportar Bugs',
                    'complaints' => 'Denúncias & Revisão de Ban'
                ][$ticket->department] ?? $ticket->department)) ?>

            </span>

        </div>

        <h4 class="truncate text-sm font-semibold text-[#EFEFEF] transition-colors group-hover:text-[#FFFFFF]"
            title="<?= e($ticket->subject) ?>">
            <?= e($ticket->subject) ?>
        </h4>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">

            <time datetime="<?= e($ticket->updated_at->format('c')) ?>"
                class="text-xs text-[#9A9A9A]">
                Atualizado em <?= e($ticket->updated_at->format('d/m/Y H:i')) ?>
            </time>

            <span class="text-xs font-medium text-[#D4D4D4]">
                <?= e($ticket->messages_count) ?>
                <?= (int) $ticket->messages_count === 1 ? 'mensagem' : 'mensagens' ?>
            </span>

        </div>

    </div>

    <span class="flex shrink-0 items-center justify-between gap-3 border-t border-[#1a1a1a] pt-3 text-xs font-bold uppercase text-[#FFFFFF] transition-colors group-hover:text-[#FFFFFF] sm:border-l sm:border-t-0 sm:py-2 sm:pl-4">

        Ver chamado

        <span aria-hidden="true" class="transition-transform duration-200 group-hover:translate-x-1">
            →
        </span>

    </span>

</a>
