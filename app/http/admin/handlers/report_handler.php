<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use DateInterval;
use DatePeriod;
use DateTimeImmutable;
use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\finance\models\finance_entry;
use MUCRM\modules\finance\support\finance_schema;

class report_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    protected array $messages = [
        'title.required'          => 'O título é obrigatório.',
        'title.max'               => 'O título deve ter no máximo 150 caracteres.',
        'amount.required'         => 'O valor é obrigatório.',
        'amount.numeric'          => 'Informe um valor numérico válido.',
        'amount.min'              => 'O valor deve ser maior que zero.',
        'category.required'       => 'Selecione uma categoria.',
        'status.required'         => 'Selecione o status.',
        'status.in'               => 'Status inválido.',
        'payment_method.required' => 'Selecione a forma de pagamento.',
        'description.max'         => 'A descrição deve ter no máximo 500 caracteres.',
    ];

    /**
     * Dashboard financeiro: doações MP + entradas manuais + saídas.
     */
    public function __invoke(request $req)
    {

        [$period, $from, $to, $group] = $this->resolve_period($req);

        $donatePeriod = $this->period_expression('created_at', $group);
        $paidPeriod   = $this->period_expression('paid_at', $group);

        $donationsSeries = $this->aggregate_series(
            donation::query()
                ->where('status', 'approved')
                ->where_date('created_at', '>=', $from)
                ->where_date('created_at', '<=', $to)
                ->select_raw("{$donatePeriod} as period_key, COUNT(*) as qty, COALESCE(SUM(price), 0) as total")
                ->group_by_raw($donatePeriod)
                ->order_by_raw('period_key')
                ->get()
                ->getArrayCopy(),
            $from,
            $to,
            $group,
            ['qty', 'total']
        );

        $manualIncomeSeries = $this->aggregate_series(
            finance_entry::query()
                ->where('type', 'income')
                ->where('status', 'paid')
                ->where_raw('paid_at IS NOT NULL')
                ->where_date('paid_at', '>=', $from)
                ->where_date('paid_at', '<=', $to)
                ->select_raw("{$paidPeriod} as period_key, COUNT(*) as qty, COALESCE(SUM(amount), 0) as total")
                ->group_by_raw($paidPeriod)
                ->order_by_raw('period_key')
                ->get()
                ->getArrayCopy(),
            $from,
            $to,
            $group,
            ['qty', 'total']
        );

        $expenseSeries = $this->aggregate_series(
            finance_entry::query()
                ->where('type', 'expense')
                ->where('status', 'paid')
                ->where_raw('paid_at IS NOT NULL')
                ->where_date('paid_at', '>=', $from)
                ->where_date('paid_at', '<=', $to)
                ->select_raw("{$paidPeriod} as period_key, COUNT(*) as qty, COALESCE(SUM(amount), 0) as total")
                ->group_by_raw($paidPeriod)
                ->order_by_raw('period_key')
                ->get()
                ->getArrayCopy(),
            $from,
            $to,
            $group,
            ['qty', 'total']
        );

        $labels         = array_column($donationsSeries, 'label');
        $donateTotals   = array_map('floatval', array_column($donationsSeries, 'total'));
        $manualTotals   = array_map('floatval', array_column($manualIncomeSeries, 'total'));
        $expenseTotals  = array_map('floatval', array_column($expenseSeries, 'total'));
        $incomeTotals   = [];

        foreach ($donateTotals as $i => $value) {
            $incomeTotals[] = round($value + ($manualTotals[$i] ?? 0), 2);
        }

        $balanceTotals = [];

        foreach ($incomeTotals as $i => $income) {
            $balanceTotals[] = round($income - ($expenseTotals[$i] ?? 0), 2);
        }

        $donateSum  = array_sum($donateTotals);
        $manualSum  = array_sum($manualTotals);
        $expenseSum = array_sum($expenseTotals);
        $incomeSum  = $donateSum + $manualSum;

        $pendingPayables = finance_entry::query()
            ->where('type', 'expense')
            ->where('status', 'pending')
            ->select_raw('COUNT(*) as qty, COALESCE(SUM(amount), 0) as total')
            ->first();

        $pendingDonations = donation::query()
            ->where('status', 'pending')
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->count();

        $summary = [
            'income'            => $incomeSum,
            'donations'         => $donateSum,
            'manual_income'     => $manualSum,
            'expenses'          => $expenseSum,
            'balance'           => $incomeSum - $expenseSum,
            'donate_count'      => (int) array_sum(array_column($donationsSeries, 'qty')),
            'pending_payables'  => (float) ($pendingPayables->total ?? 0),
            'pending_count'     => (int) ($pendingPayables->qty ?? 0),
            'pending_donations' => $pendingDonations,
        ];

        $chart = [
            'labels'        => $labels,
            'income'        => $incomeTotals,
            'donations'     => $donateTotals,
            'manual_income' => $manualTotals,
            'expenses'      => $expenseTotals,
            'balance'       => $balanceTotals,
        ];

        $filters = [
            'period' => $period,
            'from'   => $from,
            'to'     => $to,
            'group'  => $group,
        ];

        $recentDonations = donation::query()
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->order_by('created_at', 'DESC')
            ->limit(12)
            ->get();

        $recentEntries = finance_entry::query()
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->order_by('created_at', 'DESC')
            ->limit(12)
            ->get();

        $pendingEntries = finance_entry::query()
            ->where('type', 'expense')
            ->where('status', 'pending')
            ->order_by('due_date', 'ASC')
            ->limit(12)
            ->get();

        return $this->view('panels.admin.reports.index', compact(
            'summary',
            'chart',
            'filters',
            'recentDonations',
            'recentEntries',
            'pendingEntries'
        ))->title('Relatórios financeiros', 'Doações, entradas manuais e contas a pagar');
    }

    /**
     * Exporta o relatório do período em CSV (Excel-friendly com BOM UTF-8).
     */
    public function export_csv(request $req): never
    {
        [, $from, $to] = $this->resolve_period($req);

        $incomeCats  = finance_schema::income_categories();
        $expenseCats = finance_schema::expense_categories();
        $methods     = finance_schema::payment_methods();
        $allCats     = $incomeCats + $expenseCats;

        $donations = donation::query()
            ->where_date('created_at', '>=', $from)
            ->where_date('created_at', '<=', $to)
            ->order_by('created_at', 'ASC')
            ->get();

        $manualIncome = finance_entry::query()
            ->where('type', 'income')
            ->where('status', 'paid')
            ->where_raw('paid_at IS NOT NULL')
            ->where_date('paid_at', '>=', $from)
            ->where_date('paid_at', '<=', $to)
            ->order_by('paid_at', 'ASC')
            ->get();

        $expensesPaid = finance_entry::query()
            ->where('type', 'expense')
            ->where('status', 'paid')
            ->where_raw('paid_at IS NOT NULL')
            ->where_date('paid_at', '>=', $from)
            ->where_date('paid_at', '<=', $to)
            ->order_by('paid_at', 'ASC')
            ->get();

        $expensesPending = finance_entry::query()
            ->where('type', 'expense')
            ->where('status', 'pending')
            ->order_by('due_date', 'ASC')
            ->get();

        $filename = sprintf('relatorio-financeiro_%s_%s.csv', $from, $to);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");

        fputcsv($out, [
            'Data',
            'Tipo',
            'Origem',
            'Titulo / Conta',
            'Categoria',
            'Status',
            'Forma de pagamento',
            'Valor (R$)',
            'Referencia',
            'Descricao',
        ], ';');

        $rows = [];

        foreach ($donations as $donate) {
            $rows[] = [
                'sort'   => strtotime((string) ($donate->created_at ?? '')),
                'data'   => $donate->created_at ? date('d/m/Y H:i', strtotime((string) $donate->created_at)) : '',
                'tipo'   => 'Entrada',
                'origem' => 'Mercado Pago',
                'titulo' => (string) ($donate->account ?? ''),
                'cat'    => 'Doacao online',
                'status' => (string) ($donate->status ?? ''),
                'method' => (string) ($donate->institution ?? 'mercadopago'),
                'valor'  => number_format((float) ($donate->price ?? 0), 2, ',', '.'),
                'ref'    => (string) ($donate->payment_id ?? $donate->external_reference ?? ''),
                'desc'   => '',
                'signed' => (float) ($donate->price ?? 0),
            ];
        }

        foreach ($manualIncome as $item) {
            $date   = $item->paid_at ?: $item->created_at;
            $rows[] = [
                'sort'   => strtotime((string) $date),
                'data'   => $date ? date('d/m/Y H:i', strtotime((string) $date)) : '',
                'tipo'   => 'Entrada',
                'origem' => 'Manual',
                'titulo' => (string) $item->title,
                'cat'    => $allCats[$item->category] ?? (string) $item->category,
                'status' => (string) $item->status,
                'method' => $methods[$item->payment_method] ?? (string) ($item->payment_method ?? ''),
                'valor'  => number_format((float) $item->amount, 2, ',', '.'),
                'ref'    => (string) ($item->reference ?? ''),
                'desc'   => (string) ($item->description ?? ''),
                'signed' => (float) $item->amount,
            ];
        }

        foreach ($expensesPaid as $item) {
            $date   = $item->paid_at ?: $item->created_at;
            $rows[] = [
                'sort'   => strtotime((string) $date),
                'data'   => $date ? date('d/m/Y H:i', strtotime((string) $date)) : '',
                'tipo'   => 'Saida',
                'origem' => 'Manual',
                'titulo' => (string) $item->title,
                'cat'    => $allCats[$item->category] ?? (string) $item->category,
                'status' => (string) $item->status,
                'method' => $methods[$item->payment_method] ?? (string) ($item->payment_method ?? ''),
                'valor'  => number_format((float) $item->amount, 2, ',', '.'),
                'ref'    => (string) ($item->reference ?? ''),
                'desc'   => (string) ($item->description ?? ''),
                'signed' => -1 * (float) $item->amount,
            ];
        }

        foreach ($expensesPending as $item) {
            $due     = $item->due_date ? date('Y-m-d', strtotime((string) $item->due_date)) : null;
            $created = $item->created_at ? date('Y-m-d', strtotime((string) $item->created_at)) : null;
            $inRange = ($due && $due >= $from && $due <= $to)
                || (!$due && $created && $created >= $from && $created <= $to);

            if (!$inRange) {
                continue;
            }

            $date   = $item->due_date ?: $item->created_at;
            $rows[] = [
                'sort'   => strtotime((string) $date),
                'data'   => $date ? date($item->due_date ? 'd/m/Y' : 'd/m/Y H:i', strtotime((string) $date)) : '',
                'tipo'   => 'Saida',
                'origem' => 'Conta a pagar',
                'titulo' => (string) $item->title,
                'cat'    => $allCats[$item->category] ?? (string) $item->category,
                'status' => 'pending',
                'method' => $methods[$item->payment_method] ?? (string) ($item->payment_method ?? ''),
                'valor'  => number_format((float) $item->amount, 2, ',', '.'),
                'ref'    => (string) ($item->reference ?? ''),
                'desc'   => (string) ($item->description ?? ''),
                'signed' => -1 * (float) $item->amount,
            ];
        }

        usort($rows, fn ($a, $b) => $a['sort'] <=> $b['sort']);

        $totalIn  = 0.0;
        $totalOut = 0.0;

        foreach ($rows as $row) {
            if ($row['tipo'] === 'Entrada' && in_array($row['status'], ['approved', 'paid'], true)) {
                $totalIn += abs($row['signed']);
            } elseif ($row['tipo'] === 'Saida' && $row['status'] === 'paid') {
                $totalOut += abs($row['signed']);
            }

            fputcsv($out, [
                $row['data'],
                $row['tipo'],
                $row['origem'],
                $row['titulo'],
                $row['cat'],
                $row['status'],
                $row['method'],
                $row['valor'],
                $row['ref'],
                $row['desc'],
            ], ';');
        }

        fputcsv($out, [], ';');
        fputcsv($out, ['Resumo do periodo', "{$from} ate {$to}"], ';');
        fputcsv($out, ['Total entradas (aprovadas/pagas)', number_format($totalIn, 2, ',', '.')], ';');
        fputcsv($out, ['Total saidas pagas', number_format($totalOut, 2, ',', '.')], ';');
        fputcsv($out, ['Saldo', number_format($totalIn - $totalOut, 2, ',', '.')], ';');
        fputcsv($out, ['Linhas exportadas', (string) count($rows)], ';');

        fclose($out);
        exit;
    }

    public function create_income()
    {

        return $this->view('panels.admin.reports.form', [
            'entry'           => null,
            'type'            => 'income',
            'categories'      => finance_schema::income_categories(),
            'paymentMethods'  => finance_schema::payment_methods(),
        ])->title('Nova entrada');
    }

    public function create_expense()
    {

        return $this->view('panels.admin.reports.form', [
            'entry'           => null,
            'type'            => 'expense',
            'categories'      => finance_schema::expense_categories(),
            'paymentMethods'  => finance_schema::payment_methods(),
        ])->title('Nova saída / conta a pagar');
    }

    public function store(request $req, responder $res)
    {

        $type = (string) $req->input('type', 'income');

        if (!in_array($type, ['income', 'expense'], true)) {
            return $res->error('Tipo de lançamento inválido.')->back();
        }

        $categories = $type === 'income'
            ? implode(',', array_keys(finance_schema::income_categories()))
            : implode(',', array_keys(finance_schema::expense_categories()));

        $methods = implode(',', array_keys(finance_schema::payment_methods()));

        $validate = $req->check([
            'title'           => 'required|string|max:150',
            'description'     => 'nullable|string|max:500',
            'category'        => "required|in:{$categories}",
            'amount'          => 'required|numeric|min:0.01',
            'status'          => 'required|in:paid,pending',
            'due_date'        => 'nullable|string',
            'payment_method'  => "required|in:{$methods}",
            'reference'       => 'nullable|string|max:100',
            'paid_at'         => 'nullable|string',
        ], $this->messages);

        if ($type === 'income') {
            $validate['status'] = 'paid';
        }

        $paidAt = null;

        if ($validate['status'] === 'paid') {
            $paidAt = !empty($validate['paid_at'])
                ? date('Y-m-d H:i:s', strtotime($validate['paid_at']))
                : date('Y-m-d H:i:s');
        }

        $dueDate = !empty($validate['due_date'])
            ? date('Y-m-d', strtotime($validate['due_date']))
            : null;

        $receipt = $this->store_receipt($res);

        if ($receipt === false) {
            return;
        }

        finance_entry::create([
            'type'           => $type,
            'title'          => $validate['title'],
            'description'    => $validate['description'] ?? null,
            'category'       => $validate['category'],
            'amount'         => round((float) $validate['amount'], 2),
            'status'         => $validate['status'],
            'due_date'       => $dueDate,
            'paid_at'        => $paidAt,
            'payment_method' => $validate['payment_method'] ?? null,
            'receipt'        => $receipt,
            'reference'      => $validate['reference'] ?? null,
        ]);

        $label = $type === 'income' ? 'Entrada' : 'Saída';

        return $res->success("{$label} registrada com sucesso!")->to('admin.reports');
    }

    public function edit(finance_entry $entry)
    {

        $categories = $entry->is_income()
            ? finance_schema::income_categories()
            : finance_schema::expense_categories();

        return $this->view('panels.admin.reports.form', [
            'entry'          => $entry,
            'type'           => $entry->type,
            'categories'     => $categories,
            'paymentMethods' => finance_schema::payment_methods(),
        ])->title('Editar lançamento');
    }

    public function update(request $req, responder $res, finance_entry $entry)
    {

        $type = $entry->type;

        $categories = $type === 'income'
            ? implode(',', array_keys(finance_schema::income_categories()))
            : implode(',', array_keys(finance_schema::expense_categories()));

        $methods = implode(',', array_keys(finance_schema::payment_methods()));

        $validate = $req->check([
            'title'           => 'required|string|max:150',
            'description'     => 'nullable|string|max:500',
            'category'        => "required|in:{$categories}",
            'amount'          => 'required|numeric|min:0.01',
            'status'          => 'required|in:paid,pending',
            'due_date'        => 'nullable|string',
            'payment_method'  => "required|in:{$methods}",
            'reference'       => 'nullable|string|max:100',
            'paid_at'         => 'nullable|string',
        ], $this->messages);

        if ($type === 'income') {
            $validate['status'] = 'paid';
        }

        $paidAt = null;

        if ($validate['status'] === 'paid') {
            $paidAt = !empty($validate['paid_at'])
                ? date('Y-m-d H:i:s', strtotime($validate['paid_at']))
                : ($entry->paid_at ? (string) $entry->paid_at : date('Y-m-d H:i:s'));
        }

        $dueDate = !empty($validate['due_date'])
            ? date('Y-m-d', strtotime($validate['due_date']))
            : null;

        $receipt = $entry->receipt;

        if (uploaded_file::has('receipt')) {
            $stored = $this->store_receipt($res);

            if ($stored === false) {
                return;
            }

            if ($entry->receipt) {
                uploaded_file::delete('platform/finance/' . $entry->receipt);
            }

            $receipt = $stored;
        }

        $entry->update([
            'title'          => $validate['title'],
            'description'    => $validate['description'] ?? null,
            'category'       => $validate['category'],
            'amount'         => round((float) $validate['amount'], 2),
            'status'         => $validate['status'],
            'due_date'       => $dueDate,
            'paid_at'        => $paidAt,
            'payment_method' => $validate['payment_method'] ?? null,
            'receipt'        => $receipt,
            'reference'      => $validate['reference'] ?? null,
        ]);

        return $res->success('Lançamento atualizado com sucesso!')->to('admin.reports');
    }

    public function mark_paid(responder $res, finance_entry $entry)
    {

        if (!$entry->is_expense()) {
            return $res->error('Apenas saídas podem ser marcadas como pagas.')->back();
        }

        $entry->update([
            'status'  => 'paid',
            'paid_at' => date('Y-m-d H:i:s'),
        ]);

        return $res->success('Conta marcada como paga.')->back();
    }

    public function delete(responder $res, finance_entry $entry)
    {

        if ($entry->receipt) {
            uploaded_file::delete('platform/finance/' . $entry->receipt);
        }

        $entry->delete();

        return $res->success('Lançamento removido.')->to('admin.reports');
    }

    /**
     * @return string|null|false null = sem arquivo, false = erro (resposta já enviada), string = nome
     */
    protected function store_receipt(responder $res): string|null|false
    {
        if (!uploaded_file::has('receipt')) {
            return null;
        }

        try {
            $file = uploaded_file::resolve('receipt');

            if (!$file) {
                return null;
            }

            $ext = $file->get_client_original_extension();

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
                $res->error('Comprovante deve ser imagem (JPG/PNG/WEBP) ou PDF.')->back();

                return false;
            }

            $fileName = md5($file->get_client_original_name() . microtime(true)) . '.' . $ext;

            if ($ext === 'pdf') {
                $file->store('platform/finance', $fileName, ['pdf'], ['application/pdf']);
            } else {
                $file->store('platform/finance', $fileName, ['jpg', 'jpeg', 'png', 'webp']);
            }

            return $fileName;
        } catch (\Throwable $e) {
            $res->error('Falha ao enviar comprovante: ' . $e->getMessage())->back();

            return false;
        }
    }

    /**
     * Resolve o intervalo a partir dos campos de data (De / Até).
     *
     * @return array{0:string,1:string,2:string,3:string} [period, from, to, group]
     */
    protected function resolve_period(request $req): array
    {
        $today = new DateTimeImmutable('today');

        $fromRaw = (string) $req->input('from', $today->modify('-6 days')->format('Y-m-d'));
        $toRaw   = (string) $req->input('to', $today->format('Y-m-d'));

        $from = DateTimeImmutable::createFromFormat('Y-m-d', $fromRaw) ?: $today->modify('-6 days');
        $to   = DateTimeImmutable::createFromFormat('Y-m-d', $toRaw) ?: $today;

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $days = (int) $from->diff($to)->days;

        $group = match (true) {
            $days === 0 => 'hour',
            $days > 90  => 'month',
            default     => 'day',
        };

        return ['between', $from->format('Y-m-d'), $to->format('Y-m-d'), $group];
    }

    protected function period_expression(string $column, string $group): string
    {
        $driver = (string) config('system.database.default');

        return match ($group) {
            'hour' => match (true) {
                in_array($driver, ['sqlsrv', 'dblib'], true) => "CONVERT(varchar(13), {$column}, 120) + ':00'",
                $driver === 'pgsql'                          => "TO_CHAR({$column}, 'YYYY-MM-DD HH24:00')",
                default                                      => "DATE_FORMAT({$column}, '%Y-%m-%d %H:00')",
            },
            'month' => match (true) {
                in_array($driver, ['sqlsrv', 'dblib'], true) => "CONVERT(varchar(7), {$column}, 120)",
                $driver === 'pgsql'                          => "TO_CHAR({$column}, 'YYYY-MM')",
                default                                      => "DATE_FORMAT({$column}, '%Y-%m')",
            },
            default => match (true) {
                in_array($driver, ['sqlsrv', 'dblib'], true) => "CONVERT(varchar(10), {$column}, 120)",
                $driver === 'pgsql'                          => "TO_CHAR({$column}, 'YYYY-MM-DD')",
                default                                      => "DATE_FORMAT({$column}, '%Y-%m-%d')",
            },
        };
    }

    /**
     * @param array<int, object> $rows
     * @param array<int, string> $metrics
     * @return array<int, array<string, mixed>>
     */
    protected function aggregate_series(array $rows, string $from, string $to, string $group, array $metrics): array
    {
        $map = [];

        foreach ($rows as $row) {
            $map[(string) ($row->period_key ?? '')] = $row;
        }

        $series = [];

        foreach ($this->build_slots($from, $to, $group) as $slot) {
            $entry = [
                'key'   => $slot['key'],
                'label' => $slot['label'],
            ];

            $row = $map[$slot['key']] ?? null;

            foreach ($metrics as $metric) {
                $entry[$metric] = $row ? (float) ($row->{$metric} ?? 0) : 0;
            }

            $series[] = $entry;
        }

        return $series;
    }

    /**
     * @return array<int, array{key:string,label:string}>
     */
    protected function build_slots(string $from, string $to, string $group): array
    {
        $start = new DateTimeImmutable($from . ' 00:00:00');
        $end   = new DateTimeImmutable($to . ' 23:59:59');
        $slots = [];

        if ($group === 'hour') {
            $cursor = $start;

            while ($cursor <= $end) {
                $slots[] = [
                    'key'   => $cursor->format('Y-m-d H:00'),
                    'label' => $cursor->format('H\h'),
                ];
                $cursor = $cursor->modify('+1 hour');
            }

            return $slots;
        }

        if ($group === 'month') {
            $cursor = $start->modify('first day of this month');
            $last   = $end->modify('first day of this month');

            while ($cursor <= $last) {
                $slots[] = [
                    'key'   => $cursor->format('Y-m'),
                    'label' => $this->month_label($cursor),
                ];
                $cursor = $cursor->modify('+1 month');
            }

            return $slots;
        }

        $period = new DatePeriod($start, new DateInterval('P1D'), $end->modify('+1 day'));

        foreach ($period as $day) {
            $slots[] = [
                'key'   => $day->format('Y-m-d'),
                'label' => $day->format('d/m'),
            ];
        }

        return $slots;
    }

    protected function month_label(DateTimeImmutable $date): string
    {
        $months = [
            1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr',
            5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez',
        ];

        return ($months[(int) $date->format('n')] ?? $date->format('M')) . '/' . $date->format('y');
    }
}
