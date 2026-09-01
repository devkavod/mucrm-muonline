<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

class memb_stat extends schema
{
    protected string $table = "MEMB_STAT";

    protected bool $timestamps = false;

    protected string $primaryKey = "memb___id";
}
