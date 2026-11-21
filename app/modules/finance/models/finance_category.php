<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class finance_category extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_finance_categories';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'type',
        'slug',
        'name',
        'is_system',
    ];

    protected $casts = [
        'is_system'  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
