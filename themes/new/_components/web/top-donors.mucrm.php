<?php
/* Top Doações do mês atual (doações aprovadas somadas por conta, maior primeiro). Não exibe valores. */
use MUCRM\http\web\handlers\home_handler;

$donors = home_handler::top_donors(5);
$months = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
$place  = ['text-amber-300', 'text-zinc-100', 'text-orange-300'];
?>
<div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Top Doações', 'deco' => 'heart-handshake']) ?>
    <div class="p-5">
        <span class="mb-2 block text-[11px] font-semibold uppercase tracking-wider text-bronze-300"><?= e($months[(int) date('n') - 1] . ' de ' . date('Y')) ?></span>

        <?php if ($donors): ?>
            <ol class="flex flex-col gap-0.5">
                <?php foreach ($donors as $index => $donor): ?>
                    <li class="flex items-center justify-between gap-3 bg-zinc-900 px-3 py-2 text-xs">
                        <span class="font-serif text-sm font-bold <?= e($place[$index] ?? 'text-brand-400') ?>"><?= $index + 1 ?>º</span>
                        <span class="min-w-0 truncate font-semibold text-white"><?= e($donor['name']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <p class="bg-zinc-900 px-3 py-3 text-center text-xs text-zinc-500">Nenhuma doação neste mês ainda.</p>
        <?php endif; ?>
    </div>
</div>
