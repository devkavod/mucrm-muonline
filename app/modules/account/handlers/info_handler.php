<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */
namespace MUCRM\account\handlers;

use MUCRM\http\handler;
class info_handler extends handler
{
    protected string $layout = "layouts.app";

    /**
     * Exibe as informações gerais da conta do usuário.
     *
     * @return mixed
     */
    public function index()
    {
        return $this->view("user.info")->title('Minhas Informações');
    }
}
