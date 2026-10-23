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
    ];

    protected $casts = [
        'amount'     => 'float',
        'due_date'   => 'date',
        'paid_at'    => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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

    public function receipt_url(): ?string
    {
        if (!$this->receipt) {
            return null;
        }

        return (string) src('platform/finance/' . $this->receipt);
    }
}
