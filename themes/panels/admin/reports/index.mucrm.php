<?= view('panels.admin._components.title', ['title' => 'Relatórios financeiros']) ?>

<?php
$period = $filters['period'] ?? 'between';
$from   = $filters['from'] ?? date('Y-m-d', strtotime('-6 days'));
$to     = $filters['to'] ?? date('Y-m-d');
$chartJson = json_encode($chart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);

$incomeCats = \MUCRM\modules\finance\support\finance_schema::income_categories();
$expenseCats = \MUCRM\modules\finance\support\finance_schema::expense_categories();
$allCats = $incomeCats + $expenseCats;
$methods = \MUCRM\modules\finance\support\finance_schema::payment_methods();

$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
$isPdf = fn (?string $file) => $file && str_ends_with(strtolower($file), '.pdf');
?>

<div
    class="space-y-6 mt-4"
    x-data="{
        receiptOpen: false,
        receiptUrl: '',
        receiptTitle: '',
        receiptIsPdf: false,
        openReceipt(url, title, isPdf) {
            this.receiptUrl = url;
            this.receiptTitle = title || 'Comprovante';
            this.receiptIsPdf = !!isPdf;
            this.receiptOpen = true;
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },
        closeReceipt() {
            this.receiptOpen = false;
            this.receiptUrl = '';
        }
    }"
    @keydown.escape.window="closeReceipt()">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.reports.income.create', 'label' => 'Nova entrada', 'icon' => 'plus-circle']) ?>
        <?= view('panels.admin._components.button-action', ['route' => 'admin.reports.expense.create', 'label' => 'Nova saída', 'icon' => 'minus-circle']) ?>
    </div>

    <form method="GET" action="<?= e(to('admin.reports')) ?>" class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
        <input type="hidden" name="period" value="between" />
        <div class="flex flex-col sm:flex-row sm:items-end gap-3">
            <div>
                <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-1.5">De</label>
                <input type="date" name="from" value="<?= e($from) ?>"
                    class="bg-zinc-50 border border-zinc-200 text-zinc-900 text-sm rounded-xl px-3 py-2 outline-none focus:border-zinc-900">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-1.5">Até</label>
                <input type="date" name="to" value="<?= e($to) ?>"
                    class="bg-zinc-50 border border-zinc-200 text-zinc-900 text-sm rounded-xl px-3 py-2 outline-none focus:border-zinc-900">
            </div>
            <button type="submit" class="inline-flex items-center gap-2 bg-zinc-900 text-white text-sm font-semibold rounded-xl px-4 py-2 hover:bg-zinc-800">
                <i data-lucide="filter" class="w-4 h-4"></i> Filtrar
            </button>
            <a href="<?= e(to('admin.reports') . '?period=between&from=' . date('Y-m-d') . '&to=' . date('Y-m-d')) ?>"
                class="inline-flex items-center gap-2 bg-zinc-100 text-zinc-700 text-sm font-medium rounded-xl px-4 py-2 border border-zinc-200 hover:bg-zinc-200 transition-colors">
                Hoje
            </a>
            <a href="<?= e(to('admin.reports.export.csv') . '?from=' . urlencode($from) . '&to=' . urlencode($to)) ?>"
                class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 text-sm font-medium rounded-xl px-4 py-2 border border-emerald-200 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i> Baixar CSV
            </a>
        </div>
        <p class="mt-4 text-xs text-zinc-500">
            Exibindo de <span class="font-semibold text-zinc-800"><?= e(date('d/m/Y', strtotime($from))) ?></span>
            até <span class="font-semibold text-zinc-800"><?= e(date('d/m/Y', strtotime($to))) ?></span>
        </p>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="size-10 flex items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="trending-up" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400 uppercase">Entradas</span>
            </div>
            <h3 class="text-zinc-500 text-sm">Total de entradas</h3>
            <p class="text-zinc-900 font-semibold text-2xl mt-1"><?= e($money($summary['income'])) ?></p>
            <p class="text-[11px] text-zinc-400 mt-1">MP <?= e($money($summary['donations'])) ?> · Manual <?= e($money($summary['manual_income'])) ?></p>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="size-10 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <i data-lucide="trending-down" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400 uppercase">Saídas</span>
            </div>
            <h3 class="text-zinc-500 text-sm">Despesas pagas</h3>
            <p class="text-zinc-900 font-semibold text-2xl mt-1"><?= e($money($summary['expenses'])) ?></p>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="size-10 flex items-center justify-center rounded-xl bg-zinc-100 text-zinc-700">
                    <i data-lucide="wallet" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400 uppercase">Saldo</span>
            </div>
            <h3 class="text-zinc-500 text-sm">Resultado do período</h3>
            <p class="font-semibold text-2xl mt-1 <?= $summary['balance'] >= 0 ? 'text-emerald-600' : 'text-rose-600' ?>">
                <?= e($money($summary['balance'])) ?>
            </p>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="size-10 flex items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <i data-lucide="hand-coins" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400 uppercase">Doações</span>
            </div>
            <h3 class="text-zinc-500 text-sm">Aprovadas (MP)</h3>
            <p class="text-zinc-900 font-semibold text-2xl mt-1"><?= e((int) $summary['donate_count']) ?></p>
            <?php if ((int) $summary['pending_donations'] > 0): ?>
                <p class="text-[11px] text-amber-600 mt-1"><?= e((int) $summary['pending_donations']) ?> pendente(s)</p>
            <?php endif; ?>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-zinc-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="size-10 flex items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <i data-lucide="clock-3" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400 uppercase">A pagar</span>
            </div>
            <h3 class="text-zinc-500 text-sm">Contas pendentes</h3>
            <p class="text-zinc-900 font-semibold text-2xl mt-1"><?= e($money($summary['pending_payables'])) ?></p>
            <p class="text-[11px] text-zinc-400 mt-1"><?= e((int) $summary['pending_count']) ?> conta(s)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="xl:col-span-2 bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Fluxo de caixa</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Entradas (doações + manuais) vs saídas pagas</p>
            </div>
            <div id="chart-cashflow" class="min-h-[320px]"></div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Composição</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Origem dos valores no período</p>
            </div>
            <div id="chart-mix" class="min-h-[320px]"></div>
        </div>

        <div class="xl:col-span-3 bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Saldo acumulado</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Entradas menos saídas por intervalo</p>
            </div>
            <div id="chart-balance" class="min-h-[280px]"></div>
        </div>
    </div>

    <?php if ($pendingEntries->is_not_empty()): ?>
    <div class="bg-white border border-amber-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center gap-2 mb-4">
            <i data-lucide="alert-circle" class="w-4 h-4 text-amber-600"></i>
            <h3 class="text-sm font-semibold text-zinc-900">Contas a pagar</h3>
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
                            <p class="text-xs text-zinc-400"><?= e($allCats[$item->category] ?? $item->category) ?></p>
                        </td>
                        <td class="py-3 text-zinc-600"><?= e($item->due_date ? date('d/m/Y', strtotime((string) $item->due_date)) : '—') ?></td>
                        <td class="py-3 font-semibold text-rose-600"><?= e($money($item->amount)) ?></td>
                        <td class="py-3">
                            <div class="flex items-center justify-end gap-2">
                                <form action="<?= e(to('admin.reports.entries.paid', ['entry' => $item->id])) ?>" method="POST">
                                    <?= csrf() ?> <?= method('PUT') ?>
                                    <button type="submit" class="px-2.5 py-1.5 text-xs rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 hover:bg-emerald-600 hover:text-white">Pagar</button>
                                </form>
                                <a href="<?= e(to('admin.reports.entries.edit', ['entry' => $item->id])) ?>" class="px-2.5 py-1.5 text-xs rounded-lg bg-zinc-100 text-zinc-600 hover:bg-zinc-900 hover:text-white">Editar</a>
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
            <h3 class="text-sm font-semibold text-zinc-900 mb-4">Doações (Mercado Pago)</h3>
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
                                <?php
                                $st = (string) $donate->status;
                                $stClass = match ($st) {
                                    'approved' => 'bg-emerald-50 text-emerald-700',
                                    'pending'  => 'bg-amber-50 text-amber-700',
                                    default    => 'bg-zinc-100 text-zinc-600',
                                };
                                ?>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= e($stClass) ?>"><?= e($st) ?></span>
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
                        <tr><td colspan="4" class="py-8 text-center text-zinc-400 text-xs">Nenhum lançamento manual no período.</td></tr>
                        <?php else: foreach ($recentEntries as $item): ?>
                        <tr>
                            <td class="py-3">
                                <p class="font-medium text-zinc-900"><?= e($item->title) ?></p>
                                <p class="text-xs text-zinc-400">
                                    <?= e($allCats[$item->category] ?? $item->category) ?>
                                    <?php if ($item->receipt): ?>
                                        · <button type="button"
                                            @click='openReceipt(<?= json_encode($item->receipt_url(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, <?= json_encode($item->title, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, <?= $isPdf($item->receipt) ? 'true' : 'false' ?>)'
                                            class="text-sky-600 hover:underline inline-flex items-center gap-1">
                                            <i data-lucide="paperclip" class="w-3 h-3"></i>
                                            comprovante
                                        </button>
                                    <?php endif; ?>
                                </p>
                            </td>
                            <td class="py-3">
                                <?php if ($item->is_income()): ?>
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">Entrada</span>
                                <?php else: ?>
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700">Saída</span>
                                <?php endif; ?>
                                <?php if ($item->is_pending()): ?>
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 ml-1">Pendente</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 font-semibold <?= $item->is_income() ? 'text-emerald-600' : 'text-rose-600' ?>">
                                <?= e(($item->is_income() ? '+' : '-') . ' ' . $money($item->amount)) ?>
                            </td>
                            <td class="py-3">
                                <div class="flex items-center justify-end gap-1.5">
                                    <?php if ($item->receipt): ?>
                                    <button type="button"
                                        @click='openReceipt(<?= json_encode($item->receipt_url(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, <?= json_encode($item->title, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, <?= $isPdf($item->receipt) ? 'true' : 'false' ?>)'
                                        class="p-2 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-600 hover:text-white"
                                        title="Ver comprovante">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <?php endif; ?>
                                    <a href="<?= e(to('admin.reports.entries.edit', ['entry' => $item->id])) ?>"
                                        class="p-2 rounded-lg bg-zinc-100 text-zinc-500 hover:bg-zinc-900 hover:text-white">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <form action="<?= e(to('admin.reports.entries.delete', ['entry' => $item->id])) ?>" method="POST" onsubmit="return confirm('Remover este lançamento?')">
                                        <?= csrf() ?> <?= method('DELETE') ?>
                                        <button type="submit" class="p-2 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal comprovante -->
    <div
        x-show="receiptOpen"
        x-cloak
        class="fixed inset-0 z-[999] overflow-y-auto"
        style="display: none">
        <div
            x-show="receiptOpen"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-zinc-900/50 backdrop-blur-sm"
            @click="closeReceipt()"></div>

        <div class="flex items-center justify-center min-h-screen p-4 sm:p-6">
            <div
                x-show="receiptOpen"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click.away="closeReceipt()"
                class="relative bg-white border border-zinc-200 w-full max-w-3xl rounded-2xl shadow-2xl overflow-hidden">

                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-zinc-100 bg-zinc-50/80">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="size-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="file-image" class="w-4 h-4" x-show="!receiptIsPdf"></i>
                            <i data-lucide="file-text" class="w-4 h-4" x-show="receiptIsPdf"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-zinc-400">Comprovante</p>
                            <h3 class="text-sm font-semibold text-zinc-900 truncate" x-text="receiptTitle"></h3>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a :href="receiptUrl" download
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-white border border-zinc-200 text-zinc-600 hover:bg-zinc-900 hover:text-white hover:border-zinc-900 transition-colors">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            Baixar
                        </a>
                        <button type="button" @click="closeReceipt()"
                            class="size-8 inline-flex items-center justify-center rounded-lg bg-white border border-zinc-200 text-zinc-500 hover:bg-zinc-900 hover:text-white hover:border-zinc-900 transition-colors">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="bg-zinc-100/80 p-4 sm:p-6 max-h-[75vh] overflow-auto">
                    <template x-if="receiptOpen && !receiptIsPdf">
                        <div class="flex items-center justify-center min-h-[280px]">
                            <img :src="receiptUrl" :alt="receiptTitle"
                                class="max-w-full max-h-[68vh] rounded-xl shadow-lg border border-zinc-200 object-contain bg-white" />
                        </div>
                    </template>
                    <template x-if="receiptOpen && receiptIsPdf">
                        <iframe :src="receiptUrl" title="Comprovante PDF"
                            class="w-full h-[68vh] rounded-xl border border-zinc-200 bg-white shadow-inner"></iframe>
                    </template>
                </div>
            </div>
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
    var labels = data.labels || [];
    var grid = { borderColor: '#f4f4f5', strokeDashArray: 4 };
    var axis = { labels: { style: { colors: '#71717a', fontSize: '11px', fontFamily: 'Inter, sans-serif' } } };

    new ApexCharts(document.querySelector('#chart-cashflow'), {
        chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'Inter, sans-serif', animations: { speed: 650 } },
        series: [
            { name: 'Entradas', data: data.income || [] },
            { name: 'Saídas', data: data.expenses || [] }
        ],
        colors: ['#059669', '#e11d48'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.02 } },
        stroke: { curve: 'smooth', width: 2.5 },
        dataLabels: { enabled: false },
        legend: { position: 'top', horizontalAlign: 'right', fontSize: '12px' },
        grid: grid,
        xaxis: Object.assign({ categories: labels, axisBorder: { show: false }, axisTicks: { show: false } }, axis),
        yaxis: { labels: { style: axis.labels.style, formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR'); } } },
        tooltip: { y: { formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR', { minimumFractionDigits: 2 }); } } }
    }).render();

    var mix = [
        (data.donations || []).reduce(function (a, b) { return a + Number(b); }, 0),
        (data.manual_income || []).reduce(function (a, b) { return a + Number(b); }, 0),
        (data.expenses || []).reduce(function (a, b) { return a + Number(b); }, 0)
    ];

    new ApexCharts(document.querySelector('#chart-mix'), {
        chart: { type: 'donut', height: 320, fontFamily: 'Inter, sans-serif' },
        series: mix,
        labels: ['Doações MP', 'Entradas manuais', 'Saídas'],
        colors: ['#0ea5e9', '#059669', '#e11d48'],
        legend: { position: 'bottom', fontSize: '12px' },
        plotOptions: {
            pie: {
                donut: {
                    size: '68%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Movimento',
                            fontSize: '12px',
                            color: '#71717a',
                            formatter: function (w) {
                                return 'R\$ ' + w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0)
                                    .toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            }
                        }
                    }
                }
            }
        },
        stroke: { width: 0 }
    }).render();

    new ApexCharts(document.querySelector('#chart-balance'), {
        chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        series: [{ name: 'Saldo', data: data.balance || [] }],
        colors: ['#18181b'],
        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '55%',
                colors: {
                    ranges: [
                        { from: -999999999, to: -0.01, color: '#e11d48' },
                        { from: 0, to: 999999999, color: '#059669' }
                    ]
                }
            }
        },
        dataLabels: { enabled: false },
        grid: grid,
        xaxis: Object.assign({ categories: labels, axisBorder: { show: false }, axisTicks: { show: false } }, axis),
        yaxis: { labels: { style: axis.labels.style, formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR'); } } },
        tooltip: { y: { formatter: function (v) { return 'R\$ ' + Number(v).toLocaleString('pt-BR', { minimumFractionDigits: 2 }); } } }
    }).render();

    if (window.lucide) lucide.createIcons();
});
</script>
JS);
?>
