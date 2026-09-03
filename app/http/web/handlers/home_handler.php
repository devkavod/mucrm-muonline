<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\{character, memb_stat};

class home_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página inicial (Home) do site.
     *
     * @return mixed
     */
    public function index()
    {
        $top_class = $this->get_top_class();

        return $this->view("home", compact('top_class'))->title('Início');
    }

    public function players_online()
    {
        $players_online = memb_stat::query()
            ->select(
                "MEMB_STAT.ServerName as servername",
                "MEMB_INFO.vip as vip",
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

        return $this->view("players_online", compact('players_online'))->title('Jogadores Online');
    }

    private function get_top_class()
    {
        if (!config('app.top_class.active')) {
            return null;
        }

        $classes = collect([
            'sm' => [0, 1],
            'bk' => [16, 17],
            'fe' => [32, 33],
            'mg' => [48],
            'dl' => [64, 65],
        ]);

        $column_resets = config('user.character.columns_profile.resets');

        return $classes->map(function ($class) use ($column_resets) {
            return character::query()
                ->select('Name, Avatar,Class,' . $column_resets . ' as resets')
                ->where_in('Class', $class)
                ->order_by($column_resets, 'desc')
                ->first();
        });
    }
}
