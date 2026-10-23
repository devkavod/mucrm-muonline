<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;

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
        $this->title('Informações');

        return $this->inertia('Info', [
            'server' => config('app.server'),
        ]);
    }
}
