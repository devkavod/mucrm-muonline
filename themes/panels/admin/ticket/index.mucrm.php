<?= view('panels.admin.components.title', ['title' => 'Suporte']) ?>

<div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 pt-4">
    <form action="<?= e(to('admin.tickets.index')) ?>" method="GET" class="m-0 flex items-center gap-2">
        <input name="search" type="text" value="<?= e(request('search')) ?>" placeholder="Buscar Ticket, Conta..." class="px-3 py-2 bg-white border border-zinc-200 rounded-xl text-sm font-medium text-zinc-700 focus:outline-none focus:border-zinc-400 shadow-sm">
        <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-zinc-200 rounded-xl text-sm font-medium text-zinc-700 focus:outline-none focus:border-zinc-400 shadow-sm">
            <option value="">Todos</option>
            <?php foreach ([
                'open'     => 'Aberto',
                'answered' => 'Respondido',
                'closed'   => 'Fechado',
            ] as $key => $value): ?>
                <option value="<?= e($key) ?>" <?= e($statusFilter === $key ? 'selected' : '') ?>><?= e($value) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="px-4 py-3 bg-white border border-zinc-200 rounded-xl text-sm font-medium text-zinc-700 focus:outline-none focus:border-zinc-400 shadow-sm"><i data-lucide="search" class="size-3"></i></button>
    </form>
</div>

<?= view('panels.admin.components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php $_i = $tickets;

if (count($_i ?? []) > 0): foreach ($tickets as $ticket): ?>
        <div class="group relative border-zinc-200 bg-white hover:border-zinc-400 hover:shadow-xl hover:shadow-zinc-200/50 duration-300 border rounded-2xl p-5 flex flex-col justify-between">
            
            <div class="mb-4">
                <div class="flex justify-between items-start">
                    <div class="min-w-0 pr-2">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-zinc-400 block mb-1">
                            Departamento: <?= e((['financial' => 'Financeiro & Compras', 'technical' => 'Problemas Técnicos & Erros', 'bugs' => 'Reportar Bugs', 'complaints' => 'Denúncias & Revisão de Ban'][$ticket->department] ?? $ticket->department)) ?>
                        </span>
                        <h3 class="text-zinc-900 font-bold text-base leading-tight mb-2 truncate" title="<?= e($ticket->subject) ?>">
                            <?= e($ticket->subject) ?>
                        </h3>

                        <?php if ($ticket->status === 'open'): ?>
                        <span class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                            <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse mr-1.5"></span> Aberto
                        </span>
                        <?php elseif ($ticket->status === 'answered'): ?>
                        <span class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-amber-500">
                            <span class="size-1.5 rounded-full bg-amber-500 mr-1.5"></span> Respondido
                        </span>
                        <?php else: ?>
                        <span class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-zinc-400">
                            <span class="size-1.5 rounded-full bg-zinc-300 mr-1.5"></span> Fechado
                        </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <a href="<?= e(to('admin.tickets.show', ['ticket' => $ticket->id])) ?>"
                           class="p-2 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded-lg transition-all border border-zinc-200">
                            <i data-lucide="eye" class="size-3.5"></i>
                            <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">
                                Responder
                            </span>
                        </a>

                        <form action="<?= e(to('admin.tickets.delete', ['ticket' => $ticket->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button type="submit" @click="confirm($event)"
                                    class="p-2 group/btn relative bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-all border border-red-100">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">
                                    Deletar
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="space-y-3 pt-4 border-t border-zinc-100">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-zinc-700 bg-zinc-100 px-2 py-1 rounded-md">
                        <i data-lucide="user" class="size-3 text-zinc-400"></i>
                        <span class="text-[10px] font-bold"><?= e($ticket->memb___id) ?></span>
                    </div>
                    <div class="flex items-center gap-1.5 text-zinc-700 bg-zinc-100 px-2 py-1 rounded-md">
                        <i data-lucide="message-square" class="size-3 text-zinc-400"></i>
                        <span class="text-[10px] font-bold"><?= e($ticket->messages_count) ?> posts</span>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-zinc-400 overflow-hidden">
                    <i data-lucide="calendar" class="size-3 flex-shrink-0"></i>
                    <span class="text-[9px] truncate text-zinc-500">
                        Criado em: <?= e($ticket->created_at->format('d/m/Y H:i')) ?>
                    </span>
                </div>
            </div>
        </div>
        <?php endforeach;
else: ?>
        <div class="col-span-full text-center py-20 border-2 border-dashed border-zinc-200 rounded-3xl bg-zinc-50/50">
            <i data-lucide="headset" class="size-10 text-zinc-300 mx-auto mb-4"></i>
            <p class="text-zinc-400 font-medium"> Nenhum chamado de suporte encontrado para o filtro selecionado.</p>
        </div>
        <?php endif; ?>
    </div>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="open" x-transition.scale @click.away="open = false"
                class="bg-white border border-zinc-200 w-full max-w-sm rounded-3xl p-8 shadow-2xl relative">
                <div class="flex flex-col items-center text-center">
                    <div class="size-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-5 shadow-sm border border-red-100">
                        <i data-lucide="trash-2" class="size-7"></i>
                    </div>

                    <h3 class="text-zinc-900 text-xl font-bold uppercase tracking-tight">Deseja remover este ticket?</h3>
                    <p class="text-zinc-500 text-sm mt-2">
                        Este ticket e todo o histórico foram excluídos permanentemente. Não é possível recuperar.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-8">
                    <button @click="open = false" class="px-4 py-3 rounded-2xl bg-zinc-100 text-zinc-600 text-sm font-bold hover:bg-zinc-200 transition-all">
                        Cancelar
                    </button>
                    <button @click="formToSubmit.submit()" class="px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8"><?= $tickets->links() ?></div>
</div>