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
use MUCRM\modules\account\models\{Guild, character};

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

        $title = $type === "guild" ? "Guild: " . $profile->G_Name : "Char: " . $profile->Name;

        return $this->view("profile.{$type}", compact('profile'))->title($title);
    }

    /**
     * Retorna os dados do personagem vinculando informações de sua respectiva guilda
     */
    private function profileChar(string $name)
    {
        return character::select("Character.*", "Guild.G_Name", "Guild.G_Mark")
            ->where("Character.Name", $name)
            ->left_join("GuildMember", "GuildMember.Name", "=", "Character.Name")
            ->left_join("Guild", "Guild.G_Name", "=", "GuildMember.G_Name")
            ->first();
    }

    /**
     * Retorna os dados da guilda, calcula os totais e popula a lista de membros ordenada por cargo
     */
    private function profileGuild(string $name)
    {
        $columnResets = config('user.character.columns_profile.resets');

        // Busca informações gerais da guilda e faz o cálculo de agregados da DB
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

        // Se a guilda existir, busca a lista completa de membros ativos
        if ($guild) {
            $guild->members = character::select(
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
                ->get();
        }

        return $guild;
    }
}
