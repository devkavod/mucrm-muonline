<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/**
 * Tabela PcPointData do jogo: saldo de PcPoints por conta (AccountID). Usada quando uma moeda de
 * config user.coins aponta para essa tabela.
 */
class pc_point_data extends schema
{
    protected string $table = "PcPointData";

    protected bool $timestamps = false;

    protected string $primaryKey = "AccountID";

    protected $fillable = [
        'AccountID',
        'PcPoint',
    ];

    protected $hidden = [
        'AccountID',
    ];
}
