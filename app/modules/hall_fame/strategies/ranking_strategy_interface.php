<?php

namespace MUCRM\modules\hall_fame\strategies;

/**
 * Contrato das estratégias de ranking: fetch($ranking, $limit) devolve as linhas do ranking.
 */
interface ranking_strategy_interface
{
    /**
     * Busca os dados do ranking no banco
     */
    public function fetch(array $rankingConfig, int $limit): array;
}
