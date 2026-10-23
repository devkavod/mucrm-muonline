<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\castle_siege\models;

use MUCRM\engine\database\schema;

class castle_data extends schema
{
    protected string $table = "MuCastle_DATA";

    protected bool $timestamps = false;

    protected string $primaryKey = "MAP_SVR_GROUP";
}
