<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;

/**
 * Página de prova do protocolo Inertia.
 * O restante do site continua em views .mucrm.php.
 */
class inertia_handler extends handler
{
    public function index()
    {
        $this->title('Inertia');

        return $this->inertia('Welcome', [
            'server' => [
                'name'    => (string) config('app.server.name', 'MUCRM'),
                'version' => (string) config('app.server.version', ''),
            ],
        ]);
    }

    public function ping()
    {
        $data = request()->check([
            'name' => 'required',
        ]);

        request()->message('Protocolo ok, ' . $data['name'] . '.');
        request()->redirect('inertia.welcome');
    }
}
