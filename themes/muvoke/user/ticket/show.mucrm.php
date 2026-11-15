<?php
/* Account/TicketShow.vue — conversa de um chamado. Variáveis do handler: $ticket, $messages. */
require_once base_path('themes/muvoke/_helpers.php');

$labels = ['financial' => 'Financeiro & Compras', 'technical' => 'Problemas Técnicos & Erros', 'bugs' => 'Reportar Bugs', 'complaints' => 'Denúncias & Revisão de Ban'];
$status = ['open' => ['Aberto', 'chip-ok'], 'answered' => ['Respondido', 'chip-gold'], 'closed' => ['Fechado', 'chip']];
$badge  = $status[$ticket->status] ?? $status['closed'];
$list   = muvoke_rows($messages ?? []);

$actions = '<div class="flex flex-wrap gap-2"><span class="chip">' . e($labels[$ticket->department] ?? $ticket->department) . '</span>'
    . '<span class="' . $badge[1] . '">' . e($badge[0]) . '</span></div>';
?>
<?= view('_components.web.page-start', [
    'title'   => $ticket->subject ?: 'Chamado',
    'crumbs'  => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => 'Suporte', 'href' => (string) to('user.tickets.index')],
    ],
    'actions' => $actions,
]) ?>
    <?php if (!empty($ticket->image)): ?>
        <div x-data="{ image: false }">
            <button type="button" class="btn-soft btn-sm" @click="image = !image" x-text="image ? 'Ocultar anexo' : 'Ver anexo'">Ver anexo</button>
            <img x-show="image" x-cloak src="<?= e(src('platform/tickets/' . $ticket->image)) ?>" alt="Anexo do chamado" class="mt-3 max-h-[480px] rounded-2xl border border-zinc-800 object-contain" />
        </div>
    <?php endif; ?>

    <div class="max-h-[560px] space-y-4 overflow-y-auto rounded-2xl border border-zinc-800 bg-black/25 p-4 sm:p-5" x-data x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })">
        <?php foreach ($list as $message): ?>
            <?php
            $mine = $message->sender_type === 'player';
            $text = preg_replace('/<br\s*\/?>/i', "\n", (string) $message->message);
            ?>
            <article class="flex max-w-[85%] flex-col gap-1 <?= $mine ? 'ml-auto items-end' : 'mr-auto items-start' ?>">
                <p class="rounded-2xl px-4 py-3 text-sm leading-relaxed <?= $mine ? 'rounded-br-md bg-zinc-800 text-zinc-100' : 'rounded-bl-md border border-blue-500/30 bg-blue-950/60 text-zinc-100' ?>" style="white-space: pre-wrap"><?= e($text) ?></p>
                <p class="px-1 text-[11px] <?= $mine ? 'text-zinc-500' : 'font-semibold text-blue-400' ?>"><?= $mine ? 'Você' : 'Equipe' ?> · <?= e(muvoke_when($message->created_at)) ?></p>
            </article>
        <?php endforeach; ?>
        <?php if (!$list): ?>
            <p class="py-6 text-center text-sm text-zinc-500">Nenhuma mensagem ainda.</p>
        <?php endif; ?>
    </div>

    <?php if ($ticket->status !== 'closed'): ?>
        <form action="<?= e(to('user.tickets.reply', ['ticket' => $ticket->id])) ?>" method="POST" class="space-y-3">
            <?= csrf() ?>

            <?= view('_components.web.field-start', ['label' => 'Sua resposta', 'name' => 'message']) ?>
            <textarea name="message" rows="4" required placeholder="Escreva sua resposta..."></textarea>
            <?= view('_components.web.field-end', ['name' => 'message']) ?>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Enviar resposta</button>
            </div>
        </form>
    <?php else: ?>
        <p class="empty py-6">Este chamado foi encerrado. Para continuar, abra um novo chamado.</p>
    <?php endif; ?>
<?= view('_components.web.page-end') ?>
