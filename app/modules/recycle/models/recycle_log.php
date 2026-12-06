<?php

namespace MUCRM\modules\recycle\models;

use MUCRM\engine\database\schema;

/**
 * Histórico de reciclagem (tabela mucrm_recycle_logs): item reciclado, conta e recompensa.
 */
class recycle_log extends schema
{
    protected string $table = 'mucrm_recycle_logs';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = [
        'account_id',
        'item_details_json',
        'currency',
        'total_amount',
        'created_at',
    ];

    protected $casts = [
        'currency'     => 'integer',
        'total_amount' => 'integer',
    ];
}
