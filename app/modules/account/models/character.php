<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

class character extends schema
{
    protected string $table = "Character";

    protected bool $timestamps = false;

    protected string $primaryKey = "Name";

    public function account()
    {
        return $this->belongs_to(user::class, 'AccountID', 'memb___id');
    }

    public static function verify_and_get(string $name)
    {
        $columns = config('user.character.columns_profile');

        return auth()->characters()
            ->select("Name", "Avatar", "Strength", "Dexterity", "Energy", "Class", "Inventory", "cLevel", "Vitality", $columns['resets'], $columns['mresets'], "Leadership", "MapNumber", "MapPosX", "MapPosY", $columns['pk'], $columns['hero'])
            ->where("Name", $name)
            ->first();
    }

    public static function get_staffs()
    {
        return self::select("Character.Name, MEMB_STAT.ConnectStat, AccountCharacter.GameIDC")
            ->join("AccountCharacter", "AccountCharacter.Id", "=", "Character.AccountID")
            ->join("MEMB_STAT", "MEMB_STAT.memb___id", "=", "Character.AccountID")
            ->where("Character.CtlCode", "=", config('user.code_staff'))
            ->get();
    }

}
