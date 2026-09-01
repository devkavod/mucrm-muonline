<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\character;

class character_handler extends handler
{
    protected string $layout = "panels.admin.layouts.app";

    /**
     * Exibe a listagem paginada de personagens, com suporte a busca.
     *
     * @param request $req
     * @return void
     */
    public function index(request $req)
    {
        $characters = character::query()->select("Name", "AccountID", "cLevel", "CtlCode");

        if ($search = $req->search) {
            $characters->where("Name", "like", "%{$search}%")
                ->or_where("AccountID", "like", "%{$search}%");
        }

        $characters = $characters->paginate(12);

        $this->view("panels.admin.character.index", compact("characters"))->title('Personagens');
    }

    /**
     * Exibe o formulário de edição de um personagem.
     *
     * @param character $character
     * @return void
     */
    public function edit(character $character)
    {
        $this->view("panels.admin.character.edit", compact("character"))->title('Gerenciar personagem');
    }

    /**
     * Valida e atualiza os dados e status (pontos e nível) do personagem.
     *
     * @param request $req
     * @param responder $res
     * @param character $character
     * @return mixed
     */
    public function update(request $req, responder $res, character $character)
    {
        $validate = $req->check([
            "Strength"  => "required|integer",
            "Dexterity" => "required|integer",
            "Vitality"  => "required|integer",
            "Energy"    => "required|integer",
            "Command"   => "nullable|integer",
            "Class"     => "required|integer",
            "cLevel"    => "required|integer",
            "CtlCode"   => "required|in:0,1," . config('user.code_staff'),
        ], [
            "Strength.required"  => 'O campo Força é obrigatório.',
            "Dexterity.required" => 'O campo Agilidade é obrigatório.',
            "Vitality.required"  => 'O campo Vitalidade é obrigatório.',
            "Energy.required"    => 'O campo Energia é obrigatório.',
            "Class.required"     => 'O campo Classe é obrigatório.',
            "cLevel.required"    => 'O campo Level é obrigatório.',
        ]);

        if (!(config('character.classes')[$validate['Class']]['active'] ?? false)) {
            return $res->error('Esta classe está desativada no servidor.')->back();
        }

        $maxPoints = (int) str_replace(['.', ','], '', config('app.server.max_points'));
        $maxLevel  = (int) str_replace(['.', ','], '', config('app.server.max_level'));

        $levelError = match (true) {
            $validate['cLevel'] < 1         => 'Level inválido.',
            $validate['cLevel'] > $maxLevel => 'O personagem já atingiu o nível máximo.',
            default                         => null
        };

        if ($levelError) {
            return $res->error($levelError)->back();
        }

        $stats = ['Strength' => 'Força', 'Dexterity' => 'Agilidade', 'Vitality' => 'Vitalidade', 'Energy' => 'Energia', 'Command' => 'Comando'];

        foreach ($stats as $key => $label) {
            if (($validate[$key] ?? 0) > $maxPoints) {
                return $res->error('O status ' . $label . ' atingiu o limite máximo permitido.')->back();
            }
        }

        $character->Strength  = $validate['Strength'];
        $character->Dexterity = $validate['Dexterity'];
        $character->Vitality  = $validate['Vitality'];
        $character->Energy    = $validate['Energy'];
        $character->Class     = $validate['Class'];
        $character->cLevel    = $validate['cLevel'];
        $character->CtlCode   = $validate['CtlCode'];

        if (in_array($character->Class, [64, 65])) {
            $character->Command = $validate['Command'];
        }

        $character->save();

        return $res->success('Personagem atualizado com sucesso!')->back();
    }

    /**
     * Alterna o status de bloqueio do personagem (CtlCode).
     *
     * @param request $req
     * @param responder $res
     * @param character $character
     * @return mixed
     */
    public function toggle_block(request $req, responder $res, character $character)
    {
        $character->CtlCode = $character->CtlCode == 1 ? 0 : 1;
        $character->save();

        return $res->success($character->CtlCode == 1 ? 'Personagem blocked com sucesso!' : 'Personagem ativado com sucesso!')
            ->back();
    }
}
