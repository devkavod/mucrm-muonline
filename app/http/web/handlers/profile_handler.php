<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Core Web Component
 * ============================================================================
 *
 * @package    App\web
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 *
 * ============================================================================
 */

namespace MUCRM\http\web\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\{guild, character};
use MUCRM\shared\services\platform_cache;

/**
 * Class ProfileController
 * Renderiza as páginas públicas de perfil para Personagens e Guildas.
 */
class profile_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Direciona a requisição para o perfil correto com base no tipo informado na rota
     *
     * @param request $req
     * @param responder $res
     * @param string $type
     * @param string $name
     * @return mixed
     */
    public function show(request $req, responder $res, string $type, string $name)
    {
        if ($type !== "char" && $type !== "guild") {
            return $res->to("home");
        }

        $profile = $type === "guild" ? $this->profileGuild($name) : $this->profileChar($name);

        if (!$profile) {
            return $res->to("home");
        }

        if (isset($profile->G_Mark)) {
            $profile       = clone $profile;
            $profile->mark = function_exists('mark') ? mark((string) $profile->G_Mark, $type === 'guild' ? 128 : 24) : '';
            unset($profile->G_Mark);
        }

        $this->title($type === 'guild' ? 'Guild: ' . $profile->G_Name : 'Char: ' . $profile->Name);

        return $this->inertia($type === 'guild' ? 'ProfileGuild' : 'ProfileChar', [
            'profile' => $profile,
            'classes' => config('character.classes'),
            'maps'    => config('map'),
            'columns' => config('user.character.columns_profile'),
        ]);
    }

    /**
     * Dados do personagem + guilda (sem Inventory — perfil público não precisa).
     */
    private function profileChar(string $name)
    {
        $cols = config('user.character.columns_profile') ?: [];

        return platform_cache::remember('profile', 'char:' . mb_strtolower($name), function () use ($name, $cols) {
            $select = [
                "Character.Name",
                "Character.Avatar",
                "Character.Class",
                "Character.cLevel",
                "Character.Strength",
                "Character.Dexterity",
                "Character.Vitality",
                "Character.Energy",
                "Character.Leadership",
                "Character.MapNumber",
                "Character.MapPosX",
                "Character.MapPosY",
                "Guild.G_Name",
                "Guild.G_Mark",
            ];

            foreach (['resets', 'resets_daily', 'resets_weekly', 'resets_monthly', 'mresets'] as $key) {
                if (!empty($cols[$key])) {
                    $select[] = "Character.{$cols[$key]}";
                }
            }

            $row = character::select(...array_values(array_unique($select)))
                ->where("Character.Name", $name)
                ->left_join("GuildMember", "GuildMember.Name", "=", "Character.Name")
                ->left_join("Guild", "Guild.G_Name", "=", "GuildMember.G_Name")
                ->first();

            if (!$row) {
                return null;
            }

            $profile = [
                'Name'       => $row->Name,
                'Avatar'     => $row->Avatar,
                'Class'      => $row->Class,
                'cLevel'     => $row->cLevel,
                'Strength'   => $row->Strength,
                'Dexterity'  => $row->Dexterity,
                'Vitality'   => $row->Vitality,
                'Energy'     => $row->Energy,
                'Leadership' => $row->Leadership,
                'MapNumber'  => $row->MapNumber,
                'MapPosX'    => $row->MapPosX,
                'MapPosY'    => $row->MapPosY,
                'G_Name'     => $row->G_Name,
                'G_Mark'     => $row->G_Mark,
            ];

            foreach (['resets', 'resets_daily', 'resets_weekly', 'resets_monthly', 'mresets'] as $key) {
                if (!empty($cols[$key])) {
                    $profile[$cols[$key]] = $row->{$cols[$key]};
                }
            }

            return (object) $profile;
        });
    }

    /**
     * Guilda + membros (agregados + lista).
     */
    private function profileGuild(string $name)
    {
        $columnResets = config('user.character.columns_profile.resets');

        return platform_cache::remember('profile', 'guild:' . mb_strtolower($name), function () use ($name, $columnResets) {
            $guild = guild::select(
                "Guild.G_Name",
                "Guild.G_Mark",
                "Guild.G_Master",
                "Guild.G_Score",
                "SUM(Character.{$columnResets}) as TotalResets",
                "COUNT(GuildMember.Name) as TotalMembers"
            )
                ->join("GuildMember", "GuildMember.G_Name", "=", "Guild.G_Name")
                ->join("Character", "Character.Name", "=", "GuildMember.Name")
                ->where("Guild.G_Name", $name)
                ->group_by("Guild.G_Name", "Guild.G_Mark", "Guild.G_Master", "Guild.G_Score")
                ->first();

            if (!$guild) {
                return null;
            }

            $members = [];

            foreach (
                character::select(
                    "Character.Name",
                    "Character.cLevel",
                    "Character.Class",
                    "Character.{$columnResets} as Resets",
                    "GuildMember.G_Status"
                )
                    ->join("GuildMember", "GuildMember.Name", "=", "Character.Name")
                    ->where("GuildMember.G_Name", $name)
                    ->order_by("GuildMember.G_Status", "DESC")
                    ->order_by("Character.{$columnResets}", "DESC")
                    ->get() as $member
            ) {
                $members[] = (object) [
                    'Name'     => $member->Name,
                    'cLevel'   => $member->cLevel,
                    'Class'    => $member->Class,
                    'Resets'   => $member->Resets,
                    'G_Status' => $member->G_Status,
                ];
            }

            return (object) [
                'G_Name'       => $guild->G_Name,
                'G_Mark'       => $guild->G_Mark,
                'G_Master'     => $guild->G_Master,
                'G_Score'      => $guild->G_Score,
                'TotalResets'  => $guild->TotalResets,
                'TotalMembers' => $guild->TotalMembers,
                'members'      => $members,
            ];
        });
    }
}
