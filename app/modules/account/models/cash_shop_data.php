<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

class cash_shop_data extends schema
{
    protected string $table = "CashShopData";

    protected bool $timestamps = false;

    protected string $primaryKey = "AccountID";

    protected $fillable = [
        'AccountID',
        'WCoinC',
        'WCoinP',
        'GoblinPoint',
    ];

    protected $hidden = [
        'AccountID',
    ];
}
