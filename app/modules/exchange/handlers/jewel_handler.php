<?php

namespace MUCRM\modules\exchange\handlers;

use MUCRM\http\handler;
use MUCRM\shared\services\vault\vault_service;

/**
 * Rascunho de troca de joias pelo baú: não tem rota e o index só despeja os itens do baú (dd) para
 * depuração.
 */
class jewel_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function index()
    {
        $vault = new vault_service();
        dd($vault->getVaultItems());

        return $this->view("Exchange.jewel-vault");
    }
}
