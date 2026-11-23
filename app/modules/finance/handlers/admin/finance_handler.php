<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\handlers\admin;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\finance\models\finance_entry;
use MUCRM\modules\finance\support\{
    finance_export,
    finance_ledger,
    finance_period,
    finance_recurrence,
    finance_schema,
    finance_summary
};

class finance_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function __construct()
    {
        // authorize_plugin('finance', [
        //     'title'   => 'Painel Financeiro bloqueado',
        //     'message' => 'Você não tem permissão para acessar o painel de controle do financeiro.',
        // ]);
    }

    public function __invoke(request $req)
    {
        if (!$this->plugin_active()) {
            return $this->view('finance.admin.disabled')->title('Painel Financeiro');
        }

        finance_schema::seed_system_categories();
        finance_recurrence::process_due();

        $period = (string) $req->input('period', 'last_30');
        $from   = $req->input('from');
        $to     = $req->input('to');

        $data = finance_summary::dashboard($period, $from, $to);
        [$period, $from, $to] = [$data['filters']['period'], $data['filters']['from'], $data['filters']['to']];

        $recentDonations = donation::query()
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->order_by('created_at', 'DESC')
            ->limit(10)
            ->get();

        $recentEntries = finance_entry::query()
            ->where('is_template', 0)
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->order_by('created_at', 'DESC')
            ->limit(10)
            ->get();

        $pendingEntries = finance_entry::query()
            ->where('type', 'expense')
            ->where('status', 'pending')
            ->where('is_template', 0)
            ->order_by('due_date', 'ASC')
            ->limit(12)
            ->get();

        $byCategory = finance_summary::expenses_by_category($from, $to);
        $byOrigin   = finance_summary::revenue_by_origin($from, $to);

        return $this->view('finance.admin.dashboard', [
            'summary'          => $data['summary'],
            'chart'            => $data['chart'],
            'filters'          => $data['filters'],
            'previous'         => $data['previous'],
            'recentDonations'  => $recentDonations,
            'recentEntries'    => $recentEntries,
            'pendingEntries'   => $pendingEntries,
            'byCategory'       => $byCategory,
            'byOrigin'         => $byOrigin,
        ])->title('Painel Financeiro', 'Faturamento, despesas e lucro');
    }

    public function revenues(request $req)
    {
        if (!$this->plugin_active()) {
            return $this->view('finance.admin.disabled')->title('Receitas');
        }

        [$period, $from, $to] = finance_period::resolve(
            (string) $req->input('period', 'last_30'),
            $req->input('from'),
            $req->input('to')
        );

        $status = $req->input('status');
        $search = trim((string) $req->input('q', ''));

        $donationsQuery = donation::query()
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to);

        if ($status) {
            $donationsQuery->where('status', $status);
        }

        if ($search !== '') {
            $donationsQuery->where(function ($inner) use ($search) {
                $inner->where('account', 'like', '%' . $search . '%')
                    ->or_where('payment_id', 'like', '%' . $search . '%')
                    ->or_where('external_reference', 'like', '%' . $search . '%');
            });
        }

        $donations = $donationsQuery->order_by('created_at', 'DESC')->paginate(20);

        $manualQuery = finance_entry::query()
            ->where('type', 'income')
            ->where('is_template', 0)
            ->where(function ($q) use ($from, $to) {
                $q->where(function ($q2) use ($from, $to) {
                    $q2->where_raw('paid_at IS NOT NULL')
                        ->where_date('paid_at', '>=', $from)
                        ->where_date('paid_at', '<=', $to);
                })->or_where(function ($q2) use ($from, $to) {
                    $q2->where_raw('paid_at IS NULL')
                        ->where_date('created_at', '>=', $from)
                        ->where_date('created_at', '<=', $to);
                });
            });

        if ($search !== '') {
            $manualQuery->where(function ($inner) use ($search) {
                $inner->where('title', 'like', '%' . $search . '%')
                    ->or_where('reference', 'like', '%' . $search . '%');
            });
        }

        $manual = $manualQuery->order_by('created_at', 'DESC')->paginate(20);

        $totals = finance_summary::revenue_by_origin($from, $to);

        return $this->view('finance.admin.revenues', [
            'donations' => $donations,
            'manual'    => $manual,
            'totals'    => $totals,
            'filters'   => compact('period', 'from', 'to', 'status', 'search'),
        ])->title('Receitas', 'Doações aprovadas e entradas manuais');
    }

    public function expenses(request $req)
    {
        if (!$this->plugin_active()) {
            return $this->view('finance.admin.disabled')->title('Despesas');
        }

        [$period, $from, $to] = finance_period::resolve(
            (string) $req->input('period', 'last_30'),
            $req->input('from'),
            $req->input('to')
        );

        $status   = $req->input('status');
        $category = $req->input('category');
        $search   = trim((string) $req->input('q', ''));
        $tab      = (string) $req->input('tab', 'all');

        $query = finance_entry::query()
            ->where('type', 'expense')
            ->where('is_template', 0);

        if ($tab === 'templates') {
            $query = finance_entry::query()
                ->where('type', 'expense')
                ->where('is_template', 1);
        } elseif ($tab === 'pending') {
            $query->where('status', 'pending');
        } elseif ($tab === 'paid') {
            $query->where('status', 'paid')
                ->where_raw('paid_at IS NOT NULL')
                ->where_date('paid_at', '>=', $from)
                ->where_date('paid_at', '<=', $to);
        } elseif ($tab === 'overdue') {
            $query->where('status', 'pending')
                ->where_raw('due_date IS NOT NULL')
                ->where_date('due_date', '<', date('Y-m-d'));
        } else {
            $query->where(function ($q) use ($from, $to) {
                $q->where(function ($q2) use ($from, $to) {
                    $q2->where_raw('paid_at IS NOT NULL')
                        ->where_date('paid_at', '>=', $from)
                        ->where_date('paid_at', '<=', $to);
                })->or_where(function ($q2) use ($from, $to) {
                    $q2->where('status', 'pending')
                        ->where(function ($q3) use ($from, $to) {
                            $q3->where_raw('due_date IS NULL')
                                ->or_where(function ($q4) use ($from, $to) {
                                    $q4->where_date('due_date', '>=', $from)
                                        ->where_date('due_date', '<=', $to);
                                });
                        });
                });
            });
        }

        if ($status && $tab !== 'templates') {
            $query->where('status', $status);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->or_where('description', 'like', '%' . $search . '%')
                    ->or_where('reference', 'like', '%' . $search . '%');
            });
        }

        $entries = $query->order_by('created_at', 'DESC')->paginate(20);

        return $this->view('finance.admin.expenses', [
            'entries'    => $entries,
            'categories' => finance_schema::expense_categories(),
            'filters'    => compact('period', 'from', 'to', 'status', 'category', 'search', 'tab'),
        ])->title('Despesas', 'Contas a pagar, pagas e recorrentes');
    }

    public function history(request $req)
    {
        if (!$this->plugin_active()) {
            return $this->view('finance.admin.disabled')->title('Histórico');
        }

        [$period, $from, $to] = finance_period::resolve(
            (string) $req->input('period', 'last_30'),
            $req->input('from'),
            $req->input('to')
        );

        $direction = $req->input('direction');
        $status    = $req->input('status');
        $search    = trim((string) $req->input('q', ''));
        $page      = max(1, (int) $req->input('page', 1));
        $perPage   = 30;

        $all = finance_ledger::movements($from, $to, $direction, $search !== '' ? $search : null, $status);
        $total = count($all);
        $rows  = array_slice($all, ($page - 1) * $perPage, $perPage);

        return $this->view('finance.admin.history', [
            'rows'      => $rows,
            'total'     => $total,
            'page'      => $page,
            'perPage'   => $perPage,
            'pageCount' => (int) ceil(max(1, $total) / $perPage),
            'filters'   => compact('period', 'from', 'to', 'direction', 'status', 'search'),
        ])->title('Histórico financeiro', 'Todas as movimentações');
    }

    public function reports(request $req)
    {
        if (!$this->plugin_active()) {
            return $this->view('finance.admin.disabled')->title('Relatórios');
        }

        [$period, $from, $to] = finance_period::resolve(
            (string) $req->input('period', 'this_month'),
            $req->input('from'),
            $req->input('to')
        );

        $payload = finance_export::report_payload($from, $to);
        $days    = (int) ((strtotime($to) - strtotime($from)) / 86400);
        $group   = $days > 62 ? 'month' : 'day';
        $chart   = finance_summary::totals($from, $to, $group)['chart'];

        return $this->view('finance.admin.reports', [
            'payload' => $payload,
            'chart'   => $chart,
            'filters' => compact('period', 'from', 'to'),
        ])->title('Relatórios financeiros');
    }

    public function export_csv(request $req, responder $res)
    {
        if (!$this->plugin_active()) {
            return $res->error('Painel Financeiro desativado.')->to('admin.finance');
        }

        [, $from, $to] = finance_period::resolve(
            (string) $req->input('period', 'between'),
            $req->input('from'),
            $req->input('to')
        );

        finance_export::csv($from, $to);
    }

    public function export_pdf(request $req)
    {
        if (!$this->plugin_active()) {
            return $this->view('finance.admin.disabled')->title('Relatório PDF');
        }

        [, $from, $to] = finance_period::resolve(
            (string) $req->input('period', 'between'),
            $req->input('from'),
            $req->input('to')
        );

        $this->layout = 'finance.admin._layouts.print';

        return $this->view('finance.admin.print', finance_export::report_payload($from, $to))
            ->title('Relatório financeiro');
    }

    public function toggle_plugin(request $req, responder $res)
    {
        $current = (bool) (config('app.plugins.finance.active') ?? config('app.plugins.finance'));
        config_write::set('app.plugins.finance.active', !$current);

        $message = !$current ? 'Painel Financeiro ativado.' : 'Painel Financeiro desativado.';

        return $res->success($message)->back();
    }

    private function plugin_active(): bool
    {
        $flag = config('app.plugins.finance');

        if (is_array($flag)) {
            return (bool) ($flag['active'] ?? false);
        }

        return (bool) $flag;
    }
}
