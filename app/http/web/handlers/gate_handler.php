<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;

class gate_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página de gates disponíveis.
     *
     * @return mixed
     */
    public function __invoke()
    {
        $this->title((string) config('app.server.name') . ' | Redes Sociais');

        return $this->inertia('Gates', [
            'gates' => config('gate.gates'),
        ]);
    }
}
