<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */
namespace MUCRM\modules\market\models;

use MUCRM\modules\account\models\character;
use MUCRM\modules\account\models\user;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\engine\database\schema;
class market_character extends schema
{
    use has_uuids;

    protected string $table = "mucrm_market_characters";

    protected string $primaryKey = "id";

    protected $fillable = ['username', 'price', 'character_name'];

    public function character()
    {
        return $this->has_one(character::class, 'Name', 'character_name');
    }

    public function user()
    {
        return $this->has_one(user::class, 'username', 'username');
    }

}
