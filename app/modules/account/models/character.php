<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/**
 * Personagem do jogo (tabela Character, chave Name).
 */
class character extends schema
{
    protected string $table = "Character";

    protected bool $timestamps = false;

    protected string $primaryKey = "Name";

    /** Conta dona do personagem (MEMB_INFO). */
    public function account()
    {
        return $this->belongs_to(user::class, 'AccountID', 'memb___id');
    }

    /**
     * Personagem $name da conta logada, com atributos, resets, mapa, PK e hero (colunas de
     * user.character.columns_profile); null se não for dele.
     */
    public static function verify_and_get(string $name)
    {
        $columns = config('user.character.columns_profile');

        return auth()->characters()
            ->select("Name", "Avatar", "Strength", "Dexterity", "Energy", "Class", "Inventory", "cLevel", "Vitality", $columns['resets'], $columns['mresets'], "Leadership", "MapNumber", "MapPosX", "MapPosY", $columns['pk'], $columns['hero'])
            ->where("Name", $name)
            ->first();
    }

    /** Personagens da equipe (CtlCode = user.code_staff) com o status de conexão. */
    public static function get_staffs()
    {
        return self::select("Character.Name, MEMB_STAT.ConnectStat, AccountCharacter.GameIDC")
            ->join("AccountCharacter", "AccountCharacter.Id", "=", "Character.AccountID")
            ->join("MEMB_STAT", "MEMB_STAT.memb___id", "=", "Character.AccountID")
            ->where("Character.CtlCode", "=", config('user.code_staff'))
            ->get();
    }

    /**
     * Jogadores conectados (MEMB_STAT.ConnectStat = 1) com personagem em uso, nível, classe, mapa,
     * VIP e guild.
     */
    public static function get_players_online()
    {
        $vip_column = config("app.vip.column");

        return memb_stat::query()
            ->select(
                "MEMB_STAT.ServerName as servername",
                "MEMB_STAT.IP as ip",
                "MEMB_INFO.{$vip_column} as vip",
                "Character.Name as name",
                "Character.cLevel as level",
                "Character.Class as class",
                "Character.MapNumber as mapnumber",
                "Character.MapPosX as mapx",
                "Character.MapPosY as mapy",
                "GuildMember.G_Name as guild",
                "Guild.G_Mark as mark"
            )
            ->join("AccountCharacter", "AccountCharacter.Id", "=", "MEMB_STAT.memb___id")
            ->left_join("MEMB_INFO", "MEMB_INFO.memb___id", "=", "MEMB_STAT.memb___id")
            ->left_join("Character", "Character.Name", "=", "AccountCharacter.GameIDC")
            ->left_join("GuildMember", "GuildMember.Name", "=", "Character.Name")
            ->left_join("Guild", "Guild.G_Name", "=", "GuildMember.G_Name")
            ->where("MEMB_STAT.ConnectStat", 1)
            ->get();
    }

}
