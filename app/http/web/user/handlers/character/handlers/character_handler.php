<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */
namespace MUCRM\http\web\user\handlers\character\handlers;

use MUCRM\engine\support\request;
use MUCRM\engine\support\responder;
use MUCRM\http\handler;
use MUCRM\modules\account\models\character;
class character_handler extends handler
{
    protected string $layout = "layouts.app";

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

        return $this->view("user.character.index", compact('character'))->title($character->name);
    }
}
