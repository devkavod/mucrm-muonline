<?php

/**
 * style, Você pode por três tipo (compact/box/table)
 */

return [
    'home_stats' => [
        'enable'   => true,
        'limit'    => 2,
        'style'    => 'compact',
        'rankings' => [
            0 => [
                'title'  => 'Resets Mensal',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
            ],
            1 => [
                'title'  => 'Resets Diário',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
            ],
            2 => [
                'title'  => 'Guild',
                'table'  => 'Guild',
                'column' => 'G_Score',
                'tag'    => 'RR',
            ],
            3 => [
                'title'  => 'Resets Diário',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
            ],
        ],
    ],
    'home_stats_events' => [
        'enable'   => true,
        'limit'    => 2,
        'style'    => 'table',
        'rankings' => [
            0 => [
                'title'  => 'Resets Mensal',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
            ],
        ],
    ],
    'geral_stats' => [
        'enable'   => true,
        'limit'    => 5,
        'style'    => 'box',
        'rankings' => [
            0 => [
                'title'  => 'Resets Mensal',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
                'slug'   => 'resets-mensal',
            ],
            1 => [
                'title'  => 'Resets Diário',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
                'slug'   => 'resets-diario',
            ],
            2 => [
                'title'  => 'Guild',
                'table'  => 'Guild',
                'column' => 'G_Score',
                'tag'    => 'RR',
                'slug'   => 'guild',
            ],
            3 => [
                'title'  => 'Resets Diário',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
                'slug'   => 'resets-diario',
            ],
            4 => [
                'title'  => 'Resets Diário',
                'table'  => 'Character',
                'column' => 'Resets',
                'tag'    => 'RR',
                'slug'   => 'resets-diario',
            ],
        ],
    ],
];
