<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\admin\models\download;
use MUCRM\http\handler;

class download_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página de downloads disponíveis.
     *
     * @return mixed
     */
    public function index()
    {
        $downloads = download::query()->get();

        return $this->view("download", compact('downloads'))->title('Download');
    }
}
