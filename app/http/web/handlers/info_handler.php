<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;

/**
 * Página de informações do servidor (/info), com os dados de config app.server.
 */
class info_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página de informações do servidor.
     *
     * @return mixed
     */
    public function index()
    {
        return $this->view("info")->title('Informações');
    }
}
