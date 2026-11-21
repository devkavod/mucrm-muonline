<?= view('panels.admin._components.title', ['title' => 'Relatórios financeiros']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$summary = $payload['summary'];
$from = $filters['from'];
$to = $filters['to'];
$chartJson = json_encode($chart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);
$qs = http_build_query(['period' => 'between', 'from' => $from, 'to' => $to]);
?>

<div class="space-y-6 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'reports']) ?>

    <?= view('finance.admin._partials.period-filter', ['action' => to('admin.finance.reports'), 'filters' => $filters]) ?>

    <div class="flex flex-wrap gap-2">
        <a href="<?= e(to('admin.finance.export.csv') . '?' . $qs) ?>"
            class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 text-sm font-medium rounded-xl px-4 py-2 border border-emerald-200 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition-colors">
            <i data-lucide="download" class="w-4 h-4"></i> Exportar CSV
        </a>
        <a href="<?= e(to('admin.finance.export.pdf') . '?' . $qs) ?>" target="_blank"
            class="inline-flex items-center gap-2 bg-zinc-900 text-white text-sm font-medium rounded-xl px-4 py-2 hover:bg-zinc-800 transition-colors">
            <i data-lucide="printer" class="w-4 h-4"></i> PDF / Imprimir
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-zinc-400 font-bold">Receitas</p>
            <p class="text-2xl font-semibold text-emerald-600 mt-1"><?= e($money($summary['revenue'])) ?></p>
        </div>
        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-zinc-400 font-bold">Despesas</p>
            <p class="text-2xl font-semibold text-rose-600 mt-1"><?= e($money($summary['expenses'])) ?></p>
        </div>
        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-zinc-400 font-bold">Lucro</p>
            <p class="text-2xl font-semibold mt-1 <?= $summary['profit'] >= 0 ? 'text-emerald-600' : 'text-rose-600' ?>"><?= e($money($summary['profit'])) ?></p>
        </div>
        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-zinc-400 font-bold">Vendas</p>
            <p class="text-2xl font-semibold text-zinc-900 mt-1"><?= e((int) $summary['sales_count']) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-zinc-900 mb-4">Evolução mensal / diária</h3>
            <div id="chart-report-flow" class="min-h-[300px]"></div>
        </div>
        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-zinc-900 mb-4">Receitas por origem</h3>
            <ul class="space-y-3">
                <?php foreach ($payload['by_origin'] as $row): ?>
                <li class="flex items-center justify-between text-sm">
                    <span class="text-zinc-600"><?= e($row['label']) ?></span>
                    <span class="font-semibold text-emerald-600"><?= e($money($row['total'])) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <h3 class="text-sm font-semibold text-zinc-900 mt-6 mb-4">Despesas por categoria</h3>
            <ul class="space-y-3">
                <?php if (!$payload['by_category']): ?>
                    <li class="text-xs text-zinc-400">Sem despesas pagas no período.</li>
                <?php else: foreach ($payload['by_category'] as $row): ?>
                <li class="flex items-center justify-between text-sm">
                    <span class="text-zinc-600"><?= e($row['label']) ?></span>
                    <span class="font-semibold text-rose-600"><?= e($money($row['total'])) ?></span>
                </li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>

    <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
        <h3 class="text-sm font-semibold text-zinc-900 mb-4">Demonstrativo do período</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                        <th class="pb-2 font-bold">Data</th>
                        <th class="pb-2 font-bold">Tipo</th>
                        <th class="pb-2 font-bold">Título</th>
                        <th class="pb-2 font-bold">Categoria</th>
                        <th class="pb-2 font-bold">Status</th>
                        <th class="pb-2 font-bold text-right">Valor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-50">
                    <?php foreach (array_slice($payload['rows'], 0, 100) as $row): ?>
                    <tr>
                        <td class="py-3 text-xs text-zinc-500"><?= e(!empty($row['occurred_at']) ? date('d/m/Y H:i', strtotime((string) $row['occurred_at'])) : '—') ?></td>
                        <td class="py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                                <?= ($row['direction'] ?? '') === 'income' ? 'Entrada' : 'Saída' ?>
                            </span>
                        </td>
                        <td class="py-3 font-medium text-zinc-900"><?= e($row['title'] ?? '') ?></td>
                        <td class="py-3 text-zinc-600"><?= e($row['category'] ?? '') ?></td>
                        <td class="py-3 text-zinc-500"><?= e($row['status'] ?? '') ?></td>
                        <td class="py-3 text-right font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'text-emerald-600' : 'text-rose-600' ?>">
                            <?= e($money($row['amount'] ?? 0)) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
push_script('<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1"></script>');
push_script(<<<JS
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') return;
    var data = {$chartJson};
    new ApexCharts(document.querySelector('#chart-report-flow'), {
        chart: { type: 'area', height: 300, toolbar: { show: false } },
        series: [
            { name: 'Receitas', data: data.income || [] },
            { name: 'Despesas', data: data.expenses || [] },
            { name: 'Lucro', data: data.profit || data.balance || [] }
        ],
        colors: ['#059669', '#e11d48', '#18181b'],
        stroke: { curve: 'smooth', width: 2 },
        dataLabels: { enabled: false },
        legend: { position: 'top', horizontalAlign: 'right' },
        xaxis: { categories: data.labels || [] },
        tooltip: { y: { formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR', { minimumFractionDigits: 2 }); } } }
    }).render();
});
</script>
JS); ?>
