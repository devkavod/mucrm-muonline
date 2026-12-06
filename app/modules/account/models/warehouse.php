<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/**
 * Baú (warehouse) da conta no jogo: os itens ficam em binário no campo Items.
 *
 * Leitura e gravação passam pelo vault_service.
 */
class warehouse extends schema
{
    protected string $table = "warehouse";

    protected bool $timestamps = false;

    protected string $primaryKey = "AccountID";

    protected $fillable = ['AccountID', 'Items'];

    protected $hidden = ['AccountID'];

    public function user()
    {
        return $this->belongs_to(user::class, "AccountID", "AccountID");
    }
}
