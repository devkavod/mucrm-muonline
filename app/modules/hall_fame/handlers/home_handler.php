<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\hall_fame\handlers;

use MUCRM\engine\foundation\f_controller;
use MUCRM\engine\support\config\config;
use MUCRM\modules\hall_fame\strategies\ranking_strategy_factory;

class home_handler extends f_controller
{
    /**
     * Ponto de entrada para os rankings da Home.
     *
     * @return array
     */
    public static function rankings(): array
    {
        return self::processRankingsConfig("rankings.home_stats");
    }

    /**
     * Ponto de entrada para os rankings de eventos da Home.
     *
     * @return array
     */
    public static function rankingsEvents(): array
    {
        return self::processRankingsConfig("rankings.home_stats_events");
    }

    /**
     * Processa a chave de configuração e delega a geração do ranking.
     *
     * @param string $configKey
     * @return array
     */
    private static function processRankingsConfig(string $configKey): array
    {
        $config = config::get($configKey);

        if (!$config || !($config['enable'] ?? false)) {
            return [];
        }

        $style = $config['style'] ?? 'box';

        return match ($style) {
            'box' => self::generateRankingsBox($config['rankings']),
            'table', 'compact' => self::generateRankingsTable($config['rankings'], $config['limit'] ?? 5),
            default => self::generateRankingsBox($config['rankings']),
        };
    }

    /**
     * Ranking estilo "Box" (Top 1) usando Strategies
     *
     * @param array $rankings
     * @return array
     */
    private static function generateRankingsBox(array $rankings): array
    {
        $data = [];

        foreach ($rankings as $ranking) {
            $strategy = ranking_strategy_factory::make($ranking['table']);
            $result   = $strategy->fetch($ranking, 1);

            if (!empty($result)) {
                $data[] = $result[0];
            }
        }

        return ['rankings' => $data];
    }

    /**
     * Ranking estilo "Table" (Top X) usando Strategies
     *
     * @param array $rankings
     * @param int $limit
     * @return array
     */
    private static function generateRankingsTable(array $rankings, int $limit): array
    {
        $result = [];

        foreach ($rankings as $ranking) {
            $strategy = ranking_strategy_factory::make($ranking['table']);

            $result[] = [
                'title'    => $ranking['title'],
                'rankings' => $strategy->fetch($ranking, $limit),
            ];
        }

        return $result;
    }
}
