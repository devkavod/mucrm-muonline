<?= view('panels.admin._components.title', ['title' => 'Relatórios financeiros']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$summary = $payload['summary'];
$from = $filters['from'];
$to = $filters['to'];
$chartJson = json_encode($chart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);
$qs = http_build_query(['period' => 'between', 'from' => $from, 'to' => $to]);
?>

<div class="space-y-4 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'reports']) ?>

    <?= view('finance.admin._partials.period-filter', ['action' => to('admin.finance.reports'), 'filters' => $filters]) ?>

    <div class="flex flex-wrap gap-2">
        <a href="<?= e(to('admin.finance.export.csv') . '?' . $qs) ?>"
            class="inline-flex items-center gap-2 bg-emerald-950/30 text-emerald-300 text-sm font-medium rounded-lg px-4 py-2 border border-emerald-900/50 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition-colors">
            <i data-lucide="download" class="w-4 h-4"></i> Exportar CSV
        </a>
        <a href="<?= e(to('admin.finance.export.pdf') . '?' . $qs) ?>" target="_blank"
            class="inline-flex items-center gap-2 bg-zinc-900 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-zinc-800 transition-colors">
            <i data-lucide="printer" class="w-4 h-4"></i> PDF / Imprimir
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-[#222222] shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-[#737373] font-bold">Receitas</p>
            <p class="text-2xl font-semibold text-emerald-400 mt-1"><?= e($money($summary['revenue'])) ?></p>
        </div>
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-[#222222] shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-[#737373] font-bold">Despesas</p>
            <p class="text-2xl font-semibold text-rose-600 mt-1"><?= e($money($summary['expenses'])) ?></p>
        </div>
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-[#222222] shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-[#737373] font-bold">Lucro</p>
            <p class="text-2xl font-semibold mt-1 <?= $summary['profit'] >= 0 ? 'text-emerald-400' : 'text-rose-600' ?>"><?= e($money($summary['profit'])) ?></p>
        </div>
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-[#222222] shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-[#737373] font-bold">Vendas</p>
            <p class="text-2xl font-semibold text-[#FAFAFA] mt-1"><?= e((int) $summary['sales_count']) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <h3 class="text-sm font-semibold text-[#FAFAFA] mb-4">Evolução mensal / diária</h3>
            <div id="chart-report-flow" class="min-h-[300px]"></div>
        </div>
        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <h3 class="text-sm font-semibold text-[#FAFAFA] mb-4">Receitas por origem</h3>
            <ul class="space-y-3">
                <?php foreach ($payload['by_origin'] as $row): ?>
                <li class="flex items-center justify-between text-sm">
                    <span class="text-[#A1A1A1]"><?= e($row['label']) ?></span>
                    <span class="font-semibold text-emerald-400"><?= e($money($row['total'])) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <h3 class="text-sm font-semibold text-[#FAFAFA] mt-6 mb-4">Despesas por categoria</h3>
            <ul class="space-y-3">
                <?php if (!$payload['by_category']): ?>
                    <li class="text-xs text-[#737373]">Sem despesas pagas no período.</li>
                <?php else: foreach ($payload['by_category'] as $row): ?>
                <li class="flex items-center justify-between text-sm">
                    <span class="text-[#A1A1A1]"><?= e($row['label']) ?></span>
                    <span class="font-semibold text-rose-600"><?= e($money($row['total'])) ?></span>
                </li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>

    <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-[#FAFAFA] mb-4">Demonstrativo do período</h3>
        <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
            <?php
            $reportRows = array_slice($payload['rows'], 0, 100);
            if (!$reportRows):
            ?>
                <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhuma movimentação no período.</p>
            <?php else: ?>
                <div class="admin-list-head hidden grid-cols-[0.9fr_0.7fr_1.4fr_1fr_0.8fr_0.9fr] gap-3 px-3 py-2 lg:grid">
                    <div>Data</div>
                    <div>Tipo</div>
                    <div>Título</div>
                    <div>Categoria</div>
                    <div>Status</div>
                    <div class="text-right">Valor</div>
                </div>
                <?php foreach ($reportRows as $row): ?>
                    <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[0.9fr_0.7fr_1.4fr_1fr_0.8fr_0.9fr] lg:items-center">
                        <div>
                            <span class="admin-list-label">Data</span>
                            <p class="text-xs text-[#A1A1A1]"><?= e(!empty($row['occurred_at']) ? date('d/m/Y H:i', strtotime((string) $row['occurred_at'])) : '—') ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Tipo</span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'bg-emerald-950/30 text-emerald-300' : 'bg-rose-950/40 text-rose-300' ?>">
                                <?= ($row['direction'] ?? '') === 'income' ? 'Entrada' : 'Saída' ?>
                            </span>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Título</span>
                            <p class="truncate font-medium text-[#FAFAFA]"><?= e($row['title'] ?? '') ?></p>
                        </div>
                        <div class="min-w-0">
                            <span class="admin-list-label">Categoria</span>
                            <p class="truncate text-[#A1A1A1]"><?= e($row['category'] ?? '') ?></p>
                        </div>
                        <div>
                            <span class="admin-list-label">Status</span>
                            <p class="text-[#A1A1A1]"><?= e($row['status'] ?? '') ?></p>
                        </div>
                        <div class="lg:text-right">
                            <span class="admin-list-label">Valor</span>
                            <p class="font-semibold <?= ($row['direction'] ?? '') === 'income' ? 'text-emerald-400' : 'text-rose-600' ?>">
                                <?= e($money($row['amount'] ?? 0)) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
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
        chart: { type: 'area', height: 300, background: 'transparent', toolbar: { show: false } },
        series: [
            { name: 'Receitas', data: data.income || [] },
            { name: 'Despesas', data: data.expenses || [] },
            { name: 'Lucro', data: data.profit || data.balance || [] }
        ],
        colors: ['#059669', '#e11d48', '#60a5fa'],
        stroke: { curve: 'smooth', width: 2 },
        dataLabels: { enabled: false },
        legend: { position: 'top', horizontalAlign: 'right', labels: { colors: '#A1A1A1' } },
        grid: { borderColor: '#222222', strokeDashArray: 4 },
        xaxis: { categories: data.labels || [], labels: { style: { colors: '#A1A1A1', fontSize: '11px' } } },
        yaxis: { labels: { style: { colors: '#A1A1A1', fontSize: '11px' } } },
        tooltip: {
            theme: 'dark',
            style: { fontSize: '12px' },
            y: { formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR', { minimumFractionDigits: 2 }); } }
        }
    }).render();
});
</script>
JS); ?>
