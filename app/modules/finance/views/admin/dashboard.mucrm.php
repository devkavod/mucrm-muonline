<?= view('panels.admin._components.title', ['title' => 'Painel Financeiro']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$delta = fn ($key) => $summary['compare'][$key] ?? ['percent' => 0, 'diff' => 0];
$chartJson = json_encode($chart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);
$cats = \MUCRM\modules\finance\support\finance_schema::income_categories()
    + \MUCRM\modules\finance\support\finance_schema::expense_categories();
?>

<div class="space-y-6 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'dashboard']) ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.finance.income.create', 'label' => 'Nova entrada', 'icon' => 'plus-circle']) ?>
        <?= view('panels.admin._components.button-action', ['route' => 'admin.finance.expense.create', 'label' => 'Nova despesa', 'icon' => 'minus-circle']) ?>
        <?= view('panels.admin._components.button-action', ['route' => 'admin.finance.reports', 'label' => 'Relatórios', 'icon' => 'file-bar-chart']) ?>
    </div>

    <?= view('finance.admin._partials.period-filter', ['action' => to('admin.finance'), 'filters' => $filters]) ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <?php
        $cards = [
            ['label' => 'Faturamento', 'value' => $summary['revenue'], 'hint' => 'Doações + manuais', 'icon' => 'trending-up', 'iconClass' => 'bg-emerald-50 text-emerald-600', 'cmp' => 'revenue'],
            ['label' => 'Despesas pagas', 'value' => $summary['expenses'], 'hint' => 'Somente efetivadas', 'icon' => 'trending-down', 'iconClass' => 'bg-rose-50 text-rose-600', 'cmp' => 'expenses'],
            ['label' => 'Lucro líquido', 'value' => $summary['profit'], 'hint' => 'Faturamento − despesas', 'icon' => 'wallet', 'iconClass' => 'bg-zinc-100 text-zinc-700', 'cmp' => 'profit'],
            ['label' => 'Ticket médio', 'value' => $summary['ticket_avg'], 'hint' => $summary['sales_count'] . ' vendas', 'icon' => 'hand-coins', 'iconClass' => 'bg-sky-50 text-sky-600', 'cmp' => null],
        ];
        foreach ($cards as $card):
            $cmp = $card['cmp'] ? $delta($card['cmp']) : null;
            $pct = $cmp['percent'] ?? 0;
        ?>
        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="size-10 flex items-center justify-center rounded-xl <?= e($card['iconClass']) ?>">
                    <i data-lucide="<?= e($card['icon']) ?>" class="size-5"></i>
                </div>
                <?php if ($cmp): ?>
                    <span class="text-[10px] font-semibold <?= $pct >= 0 ? 'text-emerald-600' : 'text-rose-600' ?>">
                        <?= e(($pct >= 0 ? '+' : '') . number_format($pct, 1, ',', '.') . '%') ?>
                    </span>
                <?php endif; ?>
            </div>
            <h3 class="text-zinc-500 text-sm"><?= e($card['label']) ?></h3>
            <p class="text-zinc-900 font-semibold text-2xl mt-1 <?= $card['cmp'] === 'profit' && $summary['profit'] < 0 ? 'text-rose-600' : '' ?>">
                <?= e($money($card['value'])) ?>
            </p>
            <p class="text-[11px] text-zinc-400 mt-1"><?= e($card['hint']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-5 bg-white rounded-2xl border border-amber-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-zinc-400 font-bold">Contas a pagar</p>
            <p class="text-2xl font-semibold text-zinc-900 mt-1"><?= e($money($summary['pending_payables'])) ?></p>
            <p class="text-xs text-zinc-500 mt-1"><?= e((int) $summary['pending_count']) ?> pendente(s) · não entram no lucro</p>
        </div>
        <div class="p-5 bg-white rounded-2xl border border-sky-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-zinc-400 font-bold">Doações pendentes</p>
            <p class="text-2xl font-semibold text-zinc-900 mt-1"><?= e((int) $summary['pending_donations']) ?></p>
            <p class="text-xs text-zinc-500 mt-1">No período · não contam como faturamento</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="xl:col-span-2 bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Entradas e saídas</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Evolução do fluxo no período</p>
            </div>
            <div id="chart-cashflow" class="min-h-[320px]"></div>
        </div>
        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Origem das receitas</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Doações vs manuais</p>
            </div>
            <div id="chart-origin" class="min-h-[320px]"></div>
        </div>
        <div class="xl:col-span-2 bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Resultado acumulado</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Lucro por intervalo</p>
            </div>
            <div id="chart-profit" class="min-h-[280px]"></div>
        </div>
        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Despesas por categoria</h3>
            </div>
            <div id="chart-categories" class="min-h-[280px]"></div>
        </div>
    </div>

    <?php if ($pendingEntries->is_not_empty()): ?>
    <div class="bg-white border border-amber-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 text-amber-600"></i>
                <h3 class="text-sm font-semibold text-zinc-900">Contas a pagar</h3>
            </div>
            <a href="<?= e(to('admin.finance.expenses') . '?tab=pending') ?>" class="text-xs font-semibold text-zinc-500 hover:text-zinc-900">Ver todas</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                        <th class="pb-2 font-bold">Título</th>
                        <th class="pb-2 font-bold">Vencimento</th>
                        <th class="pb-2 font-bold">Valor</th>
                        <th class="pb-2 font-bold text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-50">
                    <?php foreach ($pendingEntries as $item): ?>
                    <tr>
                        <td class="py-3">
                            <p class="font-medium text-zinc-900"><?= e($item->title) ?></p>
                            <p class="text-xs text-zinc-400"><?= e($cats[$item->category] ?? $item->category) ?></p>
                        </td>
                        <td class="py-3 text-zinc-600 <?= $item->is_overdue() ? 'text-rose-600 font-semibold' : '' ?>">
                            <?= e($item->due_date ? date('d/m/Y', strtotime((string) $item->due_date)) : '—') ?>
                        </td>
                        <td class="py-3 font-semibold text-rose-600"><?= e($money($item->amount)) ?></td>
                        <td class="py-3">
                            <div class="flex items-center justify-end gap-2">
                                <form action="<?= e(to('admin.finance.entries.paid', ['entry' => $item->id])) ?>" method="POST">
                                    <?= csrf() ?> <?= method('PUT') ?>
                                    <button type="submit" class="px-2.5 py-1.5 text-xs rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 hover:bg-emerald-600 hover:text-white">Pagar</button>
                                </form>
                                <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="px-2.5 py-1.5 text-xs rounded-lg bg-zinc-100 text-zinc-600 hover:bg-zinc-900 hover:text-white">Editar</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-zinc-900 mb-4">Doações recentes</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                            <th class="pb-2 font-bold">Conta</th>
                            <th class="pb-2 font-bold">Status</th>
                            <th class="pb-2 font-bold">Valor</th>
                            <th class="pb-2 font-bold">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-50">
                        <?php if ($recentDonations->is_empty()): ?>
                        <tr><td colspan="4" class="py-8 text-center text-zinc-400 text-xs">Nenhuma doação no período.</td></tr>
                        <?php else: foreach ($recentDonations as $donate): ?>
                        <tr>
                            <td class="py-3 font-medium text-zinc-800"><?= e($donate->account ?: '—') ?></td>
                            <td class="py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $donate->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                    <?= e($donate->status) ?>
                                </span>
                            </td>
                            <td class="py-3 font-semibold text-emerald-600"><?= e($money($donate->price)) ?></td>
                            <td class="py-3 text-zinc-500 text-xs"><?= e($donate->created_at ? date('d/m/Y H:i', strtotime((string) $donate->created_at)) : '—') ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-zinc-900 mb-4">Lançamentos manuais</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                            <th class="pb-2 font-bold">Lançamento</th>
                            <th class="pb-2 font-bold">Tipo</th>
                            <th class="pb-2 font-bold">Valor</th>
                            <th class="pb-2 font-bold text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-50">
                        <?php if ($recentEntries->is_empty()): ?>
                        <tr><td colspan="4" class="py-8 text-center text-zinc-400 text-xs">Nenhum lançamento no período.</td></tr>
                        <?php else: foreach ($recentEntries as $item): ?>
                        <tr>
                            <td class="py-3">
                                <p class="font-medium text-zinc-900"><?= e($item->title) ?></p>
                                <p class="text-xs text-zinc-400"><?= e($cats[$item->category] ?? $item->category) ?></p>
                            </td>
                            <td class="py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $item->is_income() ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                                    <?= $item->is_income() ? 'Entrada' : 'Saída' ?>
                                </span>
                            </td>
                            <td class="py-3 font-semibold <?= $item->is_income() ? 'text-emerald-600' : 'text-rose-600' ?>">
                                <?= e(($item->is_income() ? '+' : '-') . ' ' . $money($item->amount)) ?>
                            </td>
                            <td class="py-3 text-right">
                                <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="p-2 inline-flex rounded-lg bg-zinc-100 text-zinc-500 hover:bg-zinc-900 hover:text-white">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$catLabels = json_encode(array_column($byCategory, 'label'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);
$catTotals = json_encode(array_map('floatval', array_column($byCategory, 'total')), JSON_UNESCAPED_UNICODE);
push_script('<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1"></script>');
push_script(<<<JS
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') return;
    var data = {$chartJson};
    var labels = data.labels || [];
    var grid = { borderColor: '#f4f4f5', strokeDashArray: 4 };
    var axis = { labels: { style: { colors: '#71717a', fontSize: '11px' } } };
    var money = function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR', { minimumFractionDigits: 2 }); };

    new ApexCharts(document.querySelector('#chart-cashflow'), {
        chart: { type: 'area', height: 320, toolbar: { show: false }, animations: { speed: 650 } },
        series: [
            { name: 'Entradas', data: data.income || [] },
            { name: 'Saídas', data: data.expenses || [] }
        ],
        colors: ['#059669', '#e11d48'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.28, opacityTo: 0.02 } },
        stroke: { curve: 'smooth', width: 2.5 },
        dataLabels: { enabled: false },
        legend: { position: 'top', horizontalAlign: 'right', fontSize: '12px' },
        grid: grid,
        xaxis: Object.assign({ categories: labels, axisBorder: { show: false }, axisTicks: { show: false } }, axis),
        yaxis: { labels: { style: axis.labels.style, formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR'); } } },
        tooltip: { y: { formatter: money } }
    }).render();

    new ApexCharts(document.querySelector('#chart-origin'), {
        chart: { type: 'donut', height: 320 },
        series: [
            (data.donations || []).reduce(function (a, b) { return a + Number(b); }, 0),
            (data.manual_income || []).reduce(function (a, b) { return a + Number(b); }, 0)
        ],
        labels: ['Doações MP', 'Entradas manuais'],
        colors: ['#0ea5e9', '#059669'],
        legend: { position: 'bottom', fontSize: '12px' },
        plotOptions: { pie: { donut: { size: '68%', labels: { show: true, total: { show: true, label: 'Receitas', formatter: function (w) {
            return money(w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0));
        } } } } } },
        stroke: { width: 0 }
    }).render();

    new ApexCharts(document.querySelector('#chart-profit'), {
        chart: { type: 'bar', height: 280, toolbar: { show: false } },
        series: [{ name: 'Lucro', data: data.profit || data.balance || [] }],
        plotOptions: { bar: { borderRadius: 6, columnWidth: '55%', colors: { ranges: [
            { from: -999999999, to: -0.01, color: '#e11d48' },
            { from: 0, to: 999999999, color: '#059669' }
        ] } } },
        dataLabels: { enabled: false },
        grid: grid,
        xaxis: Object.assign({ categories: labels }, axis),
        yaxis: { labels: { style: axis.labels.style, formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR'); } } },
        tooltip: { y: { formatter: money } }
    }).render();

    var catLabels = {$catLabels};
    var catTotals = {$catTotals};
    if (catLabels.length) {
        new ApexCharts(document.querySelector('#chart-categories'), {
            chart: { type: 'donut', height: 280 },
            series: catTotals,
            labels: catLabels,
            legend: { position: 'bottom', fontSize: '11px' },
            stroke: { width: 0 },
            tooltip: { y: { formatter: money } }
        }).render();
    }
});
</script>
JS); ?>
