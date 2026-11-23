<?php
$action = $action ?? to('admin.finance');
$period = $filters['period'] ?? 'last_30';
$from   = $filters['from'] ?? date('Y-m-d', strtotime('-29 days'));
$to     = $filters['to'] ?? date('Y-m-d');
$extra  = $extra ?? [];
$presets = [
    'today'      => 'Hoje',
    'last_7'     => '7 dias',
    'last_30'    => '30 dias',
    'this_month' => 'Este mês',
    'last_month' => 'Mês anterior',
];
?>
<form method="GET" action="<?= e($action) ?>" class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm space-y-3">
    <?php foreach ($extra as $name => $value): ?>
        <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>" />
    <?php endforeach; ?>

    <div class="flex flex-wrap gap-1.5">
        <?php foreach ($presets as $key => $label): ?>
            <a href="<?= e($action . '?period=' . urlencode($key)) ?>"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors
                <?= $period === $key ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-[#111111] text-[#A1A1A1] border-[#222222] hover:bg-[#171717]' ?>">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-end gap-3">
        <input type="hidden" name="period" value="between" />
        <div>
            <label class="block text-[10px] font-bold text-[#737373] uppercase tracking-widest mb-1.5">De</label>
            <input type="date" name="from" value="<?= e($from) ?>"
                class="bg-[#111111] border border-[#222222] text-[#FAFAFA] text-sm rounded-lg px-3 py-2 outline-none focus:border-zinc-900" />
        </div>
        <div>
            <label class="block text-[10px] font-bold text-[#737373] uppercase tracking-widest mb-1.5">Até</label>
            <input type="date" name="to" value="<?= e($to) ?>"
                class="bg-[#111111] border border-[#222222] text-[#FAFAFA] text-sm rounded-lg px-3 py-2 outline-none focus:border-zinc-900" />
        </div>
        <button type="submit" class="inline-flex items-center gap-2 bg-zinc-900 text-white text-sm font-semibold rounded-lg px-4 py-2 hover:bg-zinc-800">
            <i data-lucide="filter" class="w-4 h-4"></i> Filtrar
        </button>
    </div>
</form>
