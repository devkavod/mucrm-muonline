<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\support;

use MUCRM\modules\donate\models\donation;
use MUCRM\modules\finance\models\finance_entry;

/**
 * Histórico unificado: doações + lançamentos manuais (sem templates).
 */
class finance_ledger
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function movements(
        string $from,
        string $to,
        ?string $direction = null,
        ?string $search = null,
        ?string $status = null
    ): array {
        $cats    = finance_schema::income_categories() + finance_schema::expense_categories();
        $methods = finance_schema::payment_methods();
        $rows    = [];

        $includeIncome  = !$direction || $direction === 'income' || $direction === 'in';
        $includeExpense = !$direction || $direction === 'expense' || $direction === 'out';

        if ($includeIncome) {
            $donateQuery = donation::query()
                ->where_date('created_at', '>=', $from)
                ->where_date('created_at', '<=', $to)
                ->order_by('created_at', 'DESC');

            if ($status) {
                $donateQuery->where('status', $status);
            }

            if ($search) {
                $donateQuery->where(function ($q) use ($search) {
                    $q->where('account', 'like', '%' . $search . '%')
                        ->or_where('payment_id', 'like', '%' . $search . '%')
                        ->or_where('external_reference', 'like', '%' . $search . '%');
                });
            }

            foreach ($donateQuery->limit(500)->get() as $donate) {
                $rows[] = [
                    'id'         => 'donation:' . $donate->id,
                    'source'     => 'donation',
                    'direction'  => 'income',
                    'title'      => (string) ($donate->account ?: 'Doação'),
                    'category'   => 'Doação online',
                    'amount'     => (float) $donate->price,
                    'status'     => (string) $donate->status,
                    'method'     => (string) ($donate->institution ?: 'mercadopago'),
                    'reference'  => (string) ($donate->payment_id ?: $donate->external_reference ?: ''),
                    'description'=> '',
                    'occurred_at'=> (string) ($donate->created_at ?? ''),
                    'editable'   => false,
                    'entry_id'   => null,
                ];
            }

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
                })
                ->order_by('created_at', 'DESC');

            if ($status) {
                $manualQuery->where('status', $status);
            }

            if ($search) {
                $manualQuery->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->or_where('description', 'like', '%' . $search . '%')
                        ->or_where('reference', 'like', '%' . $search . '%');
                });
            }

            foreach ($manualQuery->limit(500)->get() as $item) {
                $rows[] = self::from_entry($item, $cats, $methods);
            }
        }

        if ($includeExpense) {
            $expenseQuery = finance_entry::query()
                ->where('type', 'expense')
                ->where('is_template', 0)
                ->where(function ($q) use ($from, $to) {
                    $q->where(function ($q2) use ($from, $to) {
                        $q2->where_raw('paid_at IS NOT NULL')
                            ->where_date('paid_at', '>=', $from)
                            ->where_date('paid_at', '<=', $to);
                    })->or_where(function ($q2) use ($from, $to) {
                        $q2->where_raw('paid_at IS NULL')
                            ->where(function ($q3) use ($from, $to) {
                                $q3->where(function ($q4) use ($from, $to) {
                                    $q4->where_raw('due_date IS NOT NULL')
                                        ->where_date('due_date', '>=', $from)
                                        ->where_date('due_date', '<=', $to);
                                })->or_where(function ($q4) use ($from, $to) {
                                    $q4->where_raw('due_date IS NULL')
                                        ->where_date('created_at', '>=', $from)
                                        ->where_date('created_at', '<=', $to);
                                });
                            });
                    });
                })
                ->order_by('created_at', 'DESC');

            if ($status) {
                $expenseQuery->where('status', $status);
            }

            if ($search) {
                $expenseQuery->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->or_where('description', 'like', '%' . $search . '%')
                        ->or_where('reference', 'like', '%' . $search . '%');
                });
            }

            foreach ($expenseQuery->limit(500)->get() as $item) {
                $rows[] = self::from_entry($item, $cats, $methods);
            }
        }

        usort($rows, function ($a, $b) {
            return strcmp((string) ($b['occurred_at'] ?? ''), (string) ($a['occurred_at'] ?? ''));
        });

        return $rows;
    }

    /**
     * @param array<string, string> $cats
     * @param array<string, string> $methods
     * @return array<string, mixed>
     */
    public static function from_entry(finance_entry $item, array $cats = [], array $methods = []): array
    {
        if (!$cats) {
            $cats = finance_schema::income_categories() + finance_schema::expense_categories();
        }

        if (!$methods) {
            $methods = finance_schema::payment_methods();
        }

        $occurred = $item->paid_at ?: ($item->due_date ?: $item->created_at);

        return [
            'id'          => 'entry:' . $item->id,
            'source'      => 'manual',
            'direction'   => $item->type,
            'title'       => (string) $item->title,
            'category'    => $cats[$item->category] ?? (string) $item->category,
            'amount'      => (float) $item->amount,
            'status'      => (string) $item->status,
            'method'      => $methods[$item->payment_method] ?? (string) ($item->payment_method ?? ''),
            'reference'   => (string) ($item->reference ?? ''),
            'description' => (string) ($item->description ?? ''),
            'occurred_at' => (string) $occurred,
            'editable'    => true,
            'entry_id'    => $item->id,
            'receipt'     => $item->receipt,
            'receipt_url' => $item->receipt_url(),
            'is_overdue'  => $item->is_overdue(),
        ];
    }
}
