<?php

namespace MUCRM\modules\hall_fame\strategies;

/**
 * Escolhe a estratégia de ranking pela tabela configurada: Character, Guild ou qualquer outra
 * (custom_table_ranking_strategy).
 */
class ranking_strategy_factory
{
    /** Estratégia para a tabela $table. */
    public static function make(string $table): ranking_strategy_interface
    {
        $customStrategies = [
            'Character' => character_ranking_strategy::class,
            'Guild'     => guild_ranking_strategy::class,
        ];

        if (isset($customStrategies[$table])) {
            $class = $customStrategies[$table];

            return new $class();
        }

        return new custom_table_ranking_strategy();
    }
}
