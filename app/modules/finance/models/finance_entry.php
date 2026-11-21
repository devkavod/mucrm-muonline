<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class finance_entry extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_finance_entries';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'type',
        'title',
        'description',
        'category',
        'amount',
        'status',
        'due_date',
        'paid_at',
        'payment_method',
        'receipt',
        'reference',
        'recurrence',
        'recurrence_of',
        'next_run_at',
        'is_template',
    ];

    protected $casts = [
        'amount'      => 'float',
        'due_date'    => 'date',
        'paid_at'     => 'datetime',
        'next_run_at' => 'date',
        'is_template' => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function is_income(): bool
    {
        return $this->type === 'income';
    }

    public function is_expense(): bool
    {
        return $this->type === 'expense';
    }

    public function is_pending(): bool
    {
        return $this->status === 'pending';
    }

    public function is_overdue(): bool
    {
        if (!$this->is_expense() || !$this->is_pending() || !$this->due_date) {
            return false;
        }

        $due = is_object($this->due_date) && method_exists($this->due_date, 'format')
            ? $this->due_date->format('Y-m-d')
            : substr((string) $this->due_date, 0, 10);

        return $due < date('Y-m-d');
    }

    public function receipt_url(): ?string
    {
        if (!$this->receipt) {
            return null;
        }

        return (string) src('platform/finance/' . $this->receipt);
    }
}
