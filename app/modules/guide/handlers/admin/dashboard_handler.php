<?php

namespace MUCRM\modules\guide\handlers\admin;

use MUCRM\http\handler;
use MUCRM\modules\guide\support\guide_service;

/**
 * Resumo do Guia no painel admin (/admin/guide).
 */
class dashboard_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    /**
     * GET /admin/guide: totais de categorias, páginas, publicadas e rascunhos, e as últimas
     * editadas.
     */
    public function __invoke()
    {
        return $this->view('guide.admin.dashboard', [
            'stats' => guide_service::admin_stats(),
        ])->title('Guia do Jogo');
    }
}
