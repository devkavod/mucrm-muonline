<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\donate\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\account\models\user;

class donation extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_donations';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'account',
        'price',
        'institution',
        'external_reference',
        'payment_id',
        'status',
        'coin_id',
    ];

    public function user()
    {
        return $this->belongs_to(user::class, 'account', 'memb___id');
    }

}
