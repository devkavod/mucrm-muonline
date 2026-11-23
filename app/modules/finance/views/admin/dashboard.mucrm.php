<?= view('panels.admin._components.title', ['title' => 'Painel Financeiro']) ?>

<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$delta = fn ($key) => $summary['compare'][$key] ?? ['percent' => 0, 'diff' => 0];
$chartJson = json_encode($chart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);
$cats = \MUCRM\modules\finance\support\finance_schema::income_categories()
    + \MUCRM\modules\finance\support\finance_schema::expense_categories();
?>

<div class="space-y-4 mt-4">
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
            ['label' => 'Faturamento', 'value' => $summary['revenue'], 'hint' => 'Doações + manuais', 'icon' => 'trending-up', 'iconClass' => 'bg-emerald-950/30 text-emerald-400', 'cmp' => 'revenue'],
            ['label' => 'Despesas pagas', 'value' => $summary['expenses'], 'hint' => 'Somente efetivadas', 'icon' => 'trending-down', 'iconClass' => 'bg-rose-950/40 text-rose-600', 'cmp' => 'expenses'],
            ['label' => 'Lucro líquido', 'value' => $summary['profit'], 'hint' => 'Faturamento − despesas', 'icon' => 'wallet', 'iconClass' => 'bg-[#111111] text-[#A1A1A1]', 'cmp' => 'profit'],
            ['label' => 'Ticket médio', 'value' => $summary['ticket_avg'], 'hint' => $summary['sales_count'] . ' vendas', 'icon' => 'hand-coins', 'iconClass' => 'bg-sky-50 text-sky-600', 'cmp' => null],
        ];
        foreach ($cards as $card):
            $cmp = $card['cmp'] ? $delta($card['cmp']) : null;
            $pct = $cmp['percent'] ?? 0;
        ?>
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-[#222222] shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="size-10 flex items-center justify-center rounded-lg <?= e($card['iconClass']) ?>">
                    <i data-lucide="<?= e($card['icon']) ?>" class="size-5"></i>
                </div>
                <?php if ($cmp): ?>
                    <span class="text-[10px] font-semibold <?= $pct >= 0 ? 'text-emerald-400' : 'text-rose-600' ?>">
                        <?= e(($pct >= 0 ? '+' : '') . number_format($pct, 1, ',', '.') . '%') ?>
                    </span>
                <?php endif; ?>
            </div>
            <h3 class="text-[#A1A1A1] text-sm"><?= e($card['label']) ?></h3>
            <p class="text-[#FAFAFA] font-semibold text-2xl mt-1 <?= $card['cmp'] === 'profit' && $summary['profit'] < 0 ? 'text-rose-600' : '' ?>">
                <?= e($money($card['value'])) ?>
            </p>
            <p class="text-[11px] text-[#737373] mt-1"><?= e($card['hint']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-amber-900/40 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-[#737373] font-bold">Contas a pagar</p>
            <p class="text-2xl font-semibold text-[#FAFAFA] mt-1"><?= e($money($summary['pending_payables'])) ?></p>
            <p class="text-xs text-[#A1A1A1] mt-1"><?= e((int) $summary['pending_count']) ?> pendente(s) · não entram no lucro</p>
        </div>
        <div class="p-4 bg-[#0A0A0A] rounded-lg border border-sky-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-[#737373] font-bold">Doações pendentes</p>
            <p class="text-2xl font-semibold text-[#FAFAFA] mt-1"><?= e((int) $summary['pending_donations']) ?></p>
            <p class="text-xs text-[#A1A1A1] mt-1">No período · não contam como faturamento</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="xl:col-span-2 bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-[#FAFAFA]">Entradas e saídas</h3>
                <p class="text-xs text-[#A1A1A1] mt-0.5">Evolução do fluxo no período</p>
            </div>
            <div id="chart-cashflow" class="min-h-[320px]"></div>
        </div>
        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-[#FAFAFA]">Origem das receitas</h3>
                <p class="text-xs text-[#A1A1A1] mt-0.5">Doações vs manuais</p>
            </div>
            <div id="chart-origin" class="min-h-[320px]"></div>
        </div>
        <div class="xl:col-span-2 bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-[#FAFAFA]">Resultado acumulado</h3>
                <p class="text-xs text-[#A1A1A1] mt-0.5">Lucro por intervalo</p>
            </div>
            <div id="chart-profit" class="min-h-[280px]"></div>
        </div>
        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-[#FAFAFA]">Despesas por categoria</h3>
            </div>
            <div id="chart-categories" class="min-h-[280px]"></div>
        </div>
    </div>

    <?php if ($pendingEntries->is_not_empty()): ?>
    <div class="bg-[#0A0A0A] border border-amber-900/50 rounded-lg p-4 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 text-amber-400"></i>
                <h3 class="text-sm font-semibold text-[#FAFAFA]">Contas a pagar</h3>
            </div>
            <a href="<?= e(to('admin.finance.expenses') . '?tab=pending') ?>" class="text-xs font-semibold text-[#A1A1A1] hover:text-[#FAFAFA]">Ver todas</a>
        </div>
        <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
            <div class="admin-list-head hidden grid-cols-[1.5fr_0.9fr_0.8fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Título</div>
                <div>Vencimento</div>
                <div>Valor</div>
                <div class="text-right">Ações</div>
            </div>
            <?php foreach ($pendingEntries as $item): ?>
                <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.5fr_0.9fr_0.8fr_auto] lg:items-center">
                    <div class="min-w-0">
                        <span class="admin-list-label">Título</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($item->title) ?></p>
                        <p class="text-xs text-[#737373]"><?= e($cats[$item->category] ?? $item->category) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Vencimento</span>
                        <p class="text-[#A1A1A1] <?= $item->is_overdue() ? 'text-rose-600 font-semibold' : '' ?>">
                            <?= e($item->due_date ? date('d/m/Y', strtotime((string) $item->due_date)) : '—') ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Valor</span>
                        <p class="font-semibold text-rose-600"><?= e($money($item->amount)) ?></p>
                    </div>
                    <div class="flex items-center gap-2 lg:justify-end">
                        <form action="<?= e(to('admin.finance.entries.paid', ['entry' => $item->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('PUT') ?>
                            <button type="submit" class="px-2.5 py-1.5 text-xs rounded-lg bg-emerald-950/30 text-emerald-300 border border-emerald-900/40 hover:bg-emerald-600 hover:text-white">Pagar</button>
                        </form>
                        <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="px-2.5 py-1.5 text-xs rounded-lg bg-[#111111] text-[#A1A1A1] hover:bg-[#FAFAFA] hover:text-[#000000]">Editar</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <h3 class="text-sm font-semibold text-[#FAFAFA] mb-4">Doações recentes</h3>
            <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
                <?php if ($recentDonations->is_empty()): ?>
                    <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhuma doação no período.</p>
                <?php else: ?>
                    <div class="admin-list-head hidden grid-cols-[1.2fr_0.8fr_0.8fr_0.9fr] gap-3 px-3 py-2 lg:grid">
                        <div>Conta</div>
                        <div>Status</div>
                        <div>Valor</div>
                        <div>Data</div>
                    </div>
                    <?php foreach ($recentDonations as $donate): ?>
                        <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.2fr_0.8fr_0.8fr_0.9fr] lg:items-center">
                            <div class="min-w-0">
                                <span class="admin-list-label">Conta</span>
                                <p class="truncate font-medium text-[#FAFAFA]"><?= e($donate->account ?: '—') ?></p>
                            </div>
                            <div>
                                <span class="admin-list-label">Status</span>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $donate->status === 'approved' ? 'bg-emerald-950/30 text-emerald-300' : 'bg-amber-950/30 text-amber-300' ?>">
                                    <?= e($donate->status) ?>
                                </span>
                            </div>
                            <div>
                                <span class="admin-list-label">Valor</span>
                                <p class="font-semibold text-emerald-400"><?= e($money($donate->price)) ?></p>
                            </div>
                            <div>
                                <span class="admin-list-label">Data</span>
                                <p class="text-xs text-[#A1A1A1]"><?= e($donate->created_at ? date('d/m/Y H:i', strtotime((string) $donate->created_at)) : '—') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>

        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm">
            <h3 class="text-sm font-semibold text-[#FAFAFA] mb-4">Lançamentos manuais</h3>
            <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
                <?php if ($recentEntries->is_empty()): ?>
                    <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhum lançamento no período.</p>
                <?php else: ?>
                    <div class="admin-list-head hidden grid-cols-[1.5fr_0.8fr_0.9fr_auto] gap-3 px-3 py-2 lg:grid">
                        <div>Lançamento</div>
                        <div>Tipo</div>
                        <div>Valor</div>
                        <div class="text-right">Ações</div>
                    </div>
                    <?php foreach ($recentEntries as $item): ?>
                        <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.5fr_0.8fr_0.9fr_auto] lg:items-center">
                            <div class="min-w-0">
                                <span class="admin-list-label">Lançamento</span>
                                <p class="truncate font-medium text-[#FAFAFA]"><?= e($item->title) ?></p>
                                <p class="text-xs text-[#737373]"><?= e($cats[$item->category] ?? $item->category) ?></p>
                            </div>
                            <div>
                                <span class="admin-list-label">Tipo</span>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $item->is_income() ? 'bg-emerald-950/30 text-emerald-300' : 'bg-rose-950/40 text-rose-300' ?>">
                                    <?= $item->is_income() ? 'Entrada' : 'Saída' ?>
                                </span>
                            </div>
                            <div>
                                <span class="admin-list-label">Valor</span>
                                <p class="font-semibold <?= $item->is_income() ? 'text-emerald-400' : 'text-rose-600' ?>">
                                    <?= e(($item->is_income() ? '+' : '-') . ' ' . $money($item->amount)) ?>
                                </p>
                            </div>
                            <div class="lg:text-right">
                                <span class="admin-list-label">Ações</span>
                                <a href="<?= e(to('admin.finance.entries.edit', ['entry' => $item->id])) ?>" class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                                    <i data-lucide="pencil" class="size-3.5"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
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
    var grid = { borderColor: '#222222', strokeDashArray: 4 };
    var axis = { labels: { style: { colors: '#A1A1A1', fontSize: '11px' } } };
    var money = function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR', { minimumFractionDigits: 2 }); };
    var tip = { theme: 'dark', style: { fontSize: '12px' }, y: { formatter: money } };
    var legend = { labels: { colors: '#A1A1A1' } };

    new ApexCharts(document.querySelector('#chart-cashflow'), {
        chart: { type: 'area', height: 320, background: 'transparent', toolbar: { show: false }, animations: { speed: 650 } },
        series: [
            { name: 'Entradas', data: data.income || [] },
            { name: 'Saídas', data: data.expenses || [] }
        ],
        colors: ['#059669', '#e11d48'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.28, opacityTo: 0.02 } },
        stroke: { curve: 'smooth', width: 2.5 },
        dataLabels: { enabled: false },
        legend: Object.assign({ position: 'top', horizontalAlign: 'right', fontSize: '12px' }, legend),
        grid: grid,
        xaxis: Object.assign({ categories: labels, axisBorder: { show: false }, axisTicks: { show: false } }, axis),
        yaxis: { labels: { style: axis.labels.style, formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR'); } } },
        tooltip: tip
    }).render();

    new ApexCharts(document.querySelector('#chart-origin'), {
        chart: { type: 'donut', height: 320, background: 'transparent' },
        series: [
            (data.donations || []).reduce(function (a, b) { return a + Number(b); }, 0),
            (data.manual_income || []).reduce(function (a, b) { return a + Number(b); }, 0)
        ],
        labels: ['Doações MP', 'Entradas manuais'],
        colors: ['#0ea5e9', '#059669'],
        legend: Object.assign({ position: 'bottom', fontSize: '12px' }, legend),
        plotOptions: { pie: { donut: { size: '68%', labels: { show: true, total: { show: true, label: 'Receitas', color: '#FAFAFA', formatter: function (w) {
            return money(w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0));
        } }, value: { color: '#FAFAFA' }, name: { color: '#A1A1A1' } } } } },
        stroke: { width: 0 },
        tooltip: tip
    }).render();

    new ApexCharts(document.querySelector('#chart-profit'), {
        chart: { type: 'bar', height: 280, background: 'transparent', toolbar: { show: false } },
        series: [{ name: 'Lucro', data: data.profit || data.balance || [] }],
        plotOptions: { bar: { borderRadius: 6, columnWidth: '55%', colors: { ranges: [
            { from: -999999999, to: -0.01, color: '#e11d48' },
            { from: 0, to: 999999999, color: '#059669' }
        ] } } },
        dataLabels: { enabled: false },
        grid: grid,
        xaxis: Object.assign({ categories: labels }, axis),
        yaxis: { labels: { style: axis.labels.style, formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR'); } } },
        tooltip: tip
    }).render();

    var catLabels = {$catLabels};
    var catTotals = {$catTotals};
    if (catLabels.length) {
        new ApexCharts(document.querySelector('#chart-categories'), {
            chart: { type: 'donut', height: 280, background: 'transparent' },
            series: catTotals,
            labels: catLabels,
            legend: Object.assign({ position: 'bottom', fontSize: '11px' }, legend),
            stroke: { width: 0 },
            tooltip: tip
        }).render();
    }
});
</script>
JS); ?>
