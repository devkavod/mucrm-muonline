<?php
namespace MUCRM\hall_fame\strategies;
interface ranking_strategy_interface
{
    /**
     * Busca os dados do ranking no banco
     */
    public function fetch(array $rankingConfig, int $limit): array;
}
