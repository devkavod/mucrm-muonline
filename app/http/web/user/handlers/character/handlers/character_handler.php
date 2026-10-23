<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers\character\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\character;

class character_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página principal de gerenciamento de um personagem específico.
     *
     * @param request $req
     * @param responder $res
     * @param string $name
     * @return mixed
     */
    public function index(request $req, responder $res, string $name)
    {
        $character = character::verify_and_get($name);

        if (!$character) {
            return $res->to("home");
        }

        $row = $character->to_array();
        unset($row['Inventory']);

        $this->title((string) $character->Name);

        return $this->inertia('Account/Character', [
            'character' => $row,
            'classes'   => config('character.classes'),
            'maps'      => config('map'),
            'columns'   => config('user.character.columns_profile'),
            'actions'   => [
                'avatar'   => (bool) config('user.character.previlegy.avatar.active'),
                'nickname' => (bool) config('user.character.previlegy.nickname.active'),
                'classe'   => (bool) config('user.character.previlegy.classe.active'),
                'move'     => (bool) config('user.character.previlegy.move.active'),
            ],
        ]);
    }
}
