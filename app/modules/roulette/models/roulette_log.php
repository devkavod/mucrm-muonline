<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\roulette\models;

use MUCRM\engine\database\schema;

/**
 * Histórico de giros da roleta (tabela mucrm_roulette_logs): conta, prêmio e custo.
 */
class roulette_log extends schema
{
    protected string $table = "mucrm_roulette_logs";

    protected string $primaryKey = "id";

    protected bool $timestamps = false;

    protected $fillable = [
        'account_id',
        'prize_id',
        'prize_name',
        'prize_type',
        'cost',
        'created_at',
    ];
}
