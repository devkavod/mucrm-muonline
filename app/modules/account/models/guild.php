<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/**
 * Guild do jogo (tabela Guild, chave G_Name).
 */
class guild extends schema
{
    protected string $table = "Guild";

    protected bool $timestamps = false;

    protected string $primaryKey = "G_Name";
}
