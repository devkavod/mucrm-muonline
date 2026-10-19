<div class="bg-zinc-950 text-zinc-400" x-data="{ tab: 'open' }">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Suporte']) ?>
    </div>

    <div class="px-4 py-6 space-y-6">
        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-zinc-900/40 p-4 border border-zinc-900  rounded">
            <div>
                <h2 class="text-zinc-200 font-bold text-lg">Suporte</h2>
                <p class="text-xs text-zinc-500">Gerencie seus chamados abertos com a nossa equipe de administração.</p>
            </div>
            <a href="<?= e(to('user.tickets.create')) ?>"
                class="min-w-fit px-4 py-2.5 flex items-center justify-center gap-2 rounded border border-zinc-700 bg-zinc-800 hover:bg-zinc-700 text-sm font-medium text-zinc-100 shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-500"></i>
                Abrir Ticket
            </a>
        </div>

        <div class="flex items-center gap-2 border-b border-zinc-800 p-1">
            <button @click="tab = 'open'" :class="tab === 'open' ? 'border-zinc-500 text-zinc-100 bg-zinc-900/60' : 'border-transparent text-zinc-500 hover:text-zinc-300'"
                class="px-4 py-2.5 border-b-2 text-sm font-medium transition-all duration-200 flex items-center gap-2 rounded-t-lg">
                <i data-lucide="folder-open" class="w-4 h-4"></i>
                Aberto
                <span class="text-xs px-1.5 py-0.5 rounded bg-zinc-800 text-zinc-400 font-bold border border-zinc-700"><?= e(count($tickets_open)) ?></span>
            </button>

            <button @click="tab = 'answered'" :class="tab === 'answered' ? 'border-amber-500 text-zinc-100 bg-zinc-900/60' : 'border-transparent text-zinc-500 hover:text-zinc-300'"
                class="px-4 py-2.5 border-b-2 text-sm font-medium transition-all duration-200 flex items-center gap-2 rounded-t-lg">
                <i data-lucide="message-square" class="w-4 h-4"></i>
                Respondido
                <span class="text-xs px-1.5 py-0.5 rounded bg-zinc-800 text-zinc-400 font-bold border border-zinc-700"><?= e(count($tickets_answered)) ?></span>
            </button>

            <button @click="tab = 'closed'" :class="tab === 'closed' ? 'border-zinc-700 text-zinc-100 bg-zinc-900/60' : 'border-transparent text-zinc-500 hover:text-zinc-300'"
                class="px-4 py-2.5 border-b-2 text-sm font-medium transition-all duration-200 flex items-center gap-2 rounded-t-lg">
                <i data-lucide="folder-lock" class="w-4 h-4"></i>
                Fechado
                <span class="text-xs px-1.5 py-0.5 rounded bg-zinc-800 text-zinc-400 font-bold border border-zinc-700"><?= e(count($tickets_closed)) ?></span>
            </button>
        </div>

        <div class="mt-4">

            <div x-show="tab === 'open'" class="space-y-3">
                <?php $_i = $tickets_open;

    if (count($_i ?? []) > 0): foreach ($tickets_open as $ticket): ?>
                <?= view('_components.web.ticket-row', ['ticket' => $ticket, 'badge_color' => 'text-emerald-500 bg-emerald-500/10 border-emerald-500/20']) ?>
                <?php endforeach;
    else: ?>
                <div class="py-12 text-center border-2 border-dashed border-zinc-900  rounded">
                    <i data-lucide="inbox" class="w-8 h-8 text-zinc-700 mx-auto mb-2"></i>
                    <p class="text-sm text-zinc-600">Nenhum chamado aberto encontrado.</p>
                </div>
                <?php endif; ?>
            </div>

            <div x-show="tab === 'answered'" class="space-y-3" x-cloak>
                <?php $_i = $tickets_answered;

    if (count($_i ?? []) > 0): foreach ($tickets_answered as $ticket): ?>
                <?= view('_components.web.ticket-row', ['ticket' => $ticket, 'badge_color' => 'text-amber-500 bg-amber-500/10 border-amber-500/20']) ?>
                <?php endforeach;
    else: ?>
                <div class="py-12 text-center border-2 border-dashed border-zinc-900  rounded">
                    <i data-lucide="inbox" class="w-8 h-8 text-zinc-700 mx-auto mb-2"></i>
                    <p class="text-sm text-zinc-600">Nenhum chamado respondido encontrado.</p>
                </div>
                <?php endif; ?>
            </div>

            <div x-show="tab === 'closed'" class="space-y-3" x-cloak>
                <?php $_i = $tickets_closed;

    if (count($_i ?? []) > 0): foreach ($tickets_closed as $ticket): ?>
                <?= view('_components.web.ticket-row', ['ticket' => $ticket, 'badge_color' => 'text-zinc-500 bg-zinc-800/50 border-zinc-700/50']) ?>
                <?php endforeach;
    else: ?>
                <div class="py-12 text-center border-2 border-dashed border-zinc-900  rounded">
                    <i data-lucide="inbox" class="w-8 h-8 text-zinc-700 mx-auto mb-2"></i>
                    <p class="text-sm text-zinc-600">Nenhum chamado fechado histórico.</p>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>