<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\support;

use MUCRM\modules\donate\models\donation;
use MUCRM\modules\finance\models\finance_entry;

/**
 * KPIs e séries do dashboard.
 *
 * Faturamento  = doações approved (created_at) + entradas manuais pagas (paid_at)
 * Despesas     = despesas com status paid (paid_at)
 * Lucro/Saldo  = faturamento - despesas pagas
 * Pendentes    = NÃO entram no lucro
 */
class finance_summary
{
    /**
     * @return array{summary: array, chart: array, filters: array, previous: array}
     */
    public static function dashboard(string $period, ?string $from = null, ?string $to = null): array
    {
        [$period, $from, $to, $group] = finance_period::resolve($period, $from, $to);
        [$prevFrom, $prevTo] = finance_period::previous($from, $to);

        $current  = self::totals($from, $to, $group);
        $previous = self::totals($prevFrom, $prevTo, $group);

        $summary = $current['summary'];
        $summary['ticket_avg'] = $summary['sales_count'] > 0
            ? round($summary['revenue'] / $summary['sales_count'], 2)
            : 0.0;

        $summary['compare'] = [
            'revenue'  => self::delta($summary['revenue'], $previous['summary']['revenue']),
            'expenses' => self::delta($summary['expenses'], $previous['summary']['expenses']),
            'profit'   => self::delta($summary['profit'], $previous['summary']['profit']),
        ];

        return [
            'summary'  => $summary,
            'chart'    => $current['chart'],
            'filters'  => compact('period', 'from', 'to', 'group'),
            'previous' => $previous['summary'],
        ];
    }

    /**
     * @return array{summary: array, chart: array}
     */
    public static function totals(string $from, string $to, string $group = 'day'): array
    {
        $donateExpr = finance_period::period_expression('created_at', $group);
        $paidExpr   = finance_period::period_expression('paid_at', $group);

        $donationsSeries = finance_period::fill_series(
            donation::query()
                ->where('status', 'approved')
                ->where_date('created_at', '>=', $from)
                ->where_date('created_at', '<=', $to)
                ->select_raw("{$donateExpr} as period_key, COUNT(*) as qty, COALESCE(SUM(price), 0) as total")
                ->group_by_raw($donateExpr)
                ->order_by_raw('period_key')
                ->get()
                ->getArrayCopy(),
            $from,
            $to,
            $group,
            ['qty', 'total']
        );

        $manualSeries = finance_period::fill_series(
            finance_entry::query()
                ->where('type', 'income')
                ->where('status', 'paid')
                ->where_raw('paid_at IS NOT NULL')
                ->where('is_template', 0)
                ->where_date('paid_at', '>=', $from)
                ->where_date('paid_at', '<=', $to)
                ->select_raw("{$paidExpr} as period_key, COUNT(*) as qty, COALESCE(SUM(amount), 0) as total")
                ->group_by_raw($paidExpr)
                ->order_by_raw('period_key')
                ->get()
                ->getArrayCopy(),
            $from,
            $to,
            $group,
            ['qty', 'total']
        );

        $expenseSeries = finance_period::fill_series(
            finance_entry::query()
                ->where('type', 'expense')
                ->where('status', 'paid')
                ->where_raw('paid_at IS NOT NULL')
                ->where('is_template', 0)
                ->where_date('paid_at', '>=', $from)
                ->where_date('paid_at', '<=', $to)
                ->select_raw("{$paidExpr} as period_key, COUNT(*) as qty, COALESCE(SUM(amount), 0) as total")
                ->group_by_raw($paidExpr)
                ->order_by_raw('period_key')
                ->get()
                ->getArrayCopy(),
            $from,
            $to,
            $group,
            ['qty', 'total']
        );

        $labels        = array_column($donationsSeries, 'label');
        $donateTotals  = array_map('floatval', array_column($donationsSeries, 'total'));
        $manualTotals  = array_map('floatval', array_column($manualSeries, 'total'));
        $expenseTotals = array_map('floatval', array_column($expenseSeries, 'total'));
        $incomeTotals  = [];
        $profitTotals  = [];

        foreach ($donateTotals as $i => $value) {
            $income = round($value + ($manualTotals[$i] ?? 0), 2);
            $incomeTotals[] = $income;
            $profitTotals[] = round($income - ($expenseTotals[$i] ?? 0), 2);
        }

        $donateSum  = array_sum($donateTotals);
        $manualSum  = array_sum($manualTotals);
        $expenseSum = array_sum($expenseTotals);
        $revenue    = $donateSum + $manualSum;

        $pendingPayables = finance_entry::query()
            ->where('type', 'expense')
            ->where('status', 'pending')
            ->where('is_template', 0)
            ->select_raw('COUNT(*) as qty, COALESCE(SUM(amount), 0) as total')
            ->first();

        $pendingDonations = donation::query()
            ->where('status', 'pending')
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->count();

        $salesCount = (int) array_sum(array_column($donationsSeries, 'qty'))
            + (int) array_sum(array_column($manualSeries, 'qty'));

        return [
            'summary' => [
                'revenue'           => $revenue,
                'donations'         => $donateSum,
                'manual_income'     => $manualSum,
                'expenses'          => $expenseSum,
                'profit'            => $revenue - $expenseSum,
                'balance'           => $revenue - $expenseSum,
                'sales_count'       => $salesCount,
                'pending_payables'  => (float) ($pendingPayables->total ?? 0),
                'pending_count'     => (int) ($pendingPayables->qty ?? 0),
                'pending_donations' => (int) $pendingDonations,
            ],
            'chart' => [
                'labels'        => $labels,
                'income'        => $incomeTotals,
                'donations'     => $donateTotals,
                'manual_income' => $manualTotals,
                'expenses'      => $expenseTotals,
                'profit'        => $profitTotals,
                'balance'       => $profitTotals,
            ],
        ];
    }

    /**
     * Despesas agrupadas por categoria no período (pagas).
     *
     * @return list<array{category: string, label: string, total: float}>
     */
    public static function expenses_by_category(string $from, string $to): array
    {
        $cats = finance_schema::expense_categories();
        $rows = finance_entry::query()
            ->where('type', 'expense')
            ->where('status', 'paid')
            ->where_raw('paid_at IS NOT NULL')
            ->where('is_template', 0)
            ->where_date('paid_at', '>=', $from)
            ->where_date('paid_at', '<=', $to)
            ->select_raw('category, COALESCE(SUM(amount), 0) as total')
            ->group_by('category')
            ->order_by_raw('total', 'DESC')
            ->get();

        $out = [];

        foreach ($rows as $row) {
            $slug = (string) ($row->category ?? 'other');
            $out[] = [
                'category' => $slug,
                'label'    => $cats[$slug] ?? $slug,
                'total'    => (float) $row->total,
            ];
        }

        return $out;
    }

    /**
     * Receitas por origem no período.
     *
     * @return list<array{origin: string, label: string, total: float}>
     */
    public static function revenue_by_origin(string $from, string $to): array
    {
        $donate = (float) (donation::query()
            ->where('status', 'approved')
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->select_raw('COALESCE(SUM(price), 0) as total')
            ->first()->total ?? 0);

        $manual = (float) (finance_entry::query()
            ->where('type', 'income')
            ->where('status', 'paid')
            ->where_raw('paid_at IS NOT NULL')
            ->where('is_template', 0)
            ->where_date('paid_at', '>=', $from)
            ->where_date('paid_at', '<=', $to)
            ->select_raw('COALESCE(SUM(amount), 0) as total')
            ->first()->total ?? 0);

        return [
            ['origin' => 'donation', 'label' => 'Doações (Mercado Pago)', 'total' => $donate],
            ['origin' => 'manual', 'label' => 'Entradas manuais', 'total' => $manual],
        ];
    }

    private static function delta(float $current, float $previous): array
    {
        $diff = round($current - $previous, 2);
        $pct  = $previous != 0.0 ? round(($diff / abs($previous)) * 100, 1) : ($current > 0 ? 100.0 : 0.0);

        return [
            'previous' => $previous,
            'diff'     => $diff,
            'percent'  => $pct,
        ];
    }
}
