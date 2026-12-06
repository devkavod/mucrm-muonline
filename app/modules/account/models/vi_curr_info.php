<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/**
 * Tabela VI_CURR_INFO do jogo: informações adicionais da conta, criadas no cadastro quando
 * app.curr_info está ligado.
 */
class vi_curr_info extends schema
{
    protected string $table = "VI_CURR_INFO";

    protected bool $timestamps = false;

    protected string $primaryKey = "memb___id";

    protected $fillable = [
        'memb___id',
        'memb_name',
        'memb_guid',
        'sno__numb',
        'chek_code',
        'used_time',
        'Bill_Section',
        'Bill_Value',
        'Bill_Hour',
        'Surplus_Point',
        'Surplus_Minute',
        'Increase_Days',
        'ends_days',
    ];
}
