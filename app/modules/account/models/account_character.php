<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

class account_character extends schema
{
    protected string $table = "AccountCharacter";

    protected bool $timestamps = false;

    protected string $primaryKey = "Id";

    protected $hidden = [
        'Id',
    ];
}
