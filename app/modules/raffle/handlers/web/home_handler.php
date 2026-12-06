<?php

namespace MUCRM\modules\raffle\handlers\web;

use MUCRM\http\handler;
use MUCRM\modules\raffle\models\raffle;

/**
 * Página pública de sorteios (/sorteios): próximos sorteios agendados e sorteios já concluídos.
 */
class home_handler extends handler
{
    protected string $layout = '_layouts.app';

    /** GET /sorteios: próximos sorteios e resultados. */
    public function __invoke()
    {
        $upcoming = raffle::query()
            ->with(['proto'])
            ->where('status', raffle::STATUS_PENDING)
            ->where_not_null('scheduled_at')
            ->order_by('scheduled_at', 'ASC')
            ->get();

        $history = raffle::query()
            ->with(['proto'])
            ->where('status', raffle::STATUS_COMPLETED)
            ->order_by('executed_at', 'DESC')
            ->limit(30)
            ->get();

        return $this->view('Raffle.web.index', [
            'upcoming'  => $upcoming,
            'history'   => $history,
            'serverNow' => time() * 1000,
        ])->title('Sorteios');
    }
}
