<?php

return [
    'code_staff' => 32,
    'coins'      => [
        0 => [
            'name'   => 'WCoinC',
            'table'  => 'CashShopData',
            'column' => 'WCoinC',
        ],
        1 => [
            'name'   => 'LifePoints',
            'table'  => 'CashShopData',
            'column' => 'WCoinC',
        ],
        2 => [
            'name'   => 'CreationPoints',
            'table'  => 'CashShopData',
            'column' => 'GoblinPoint',
        ],
        3 => [
            'name'   => 'PcPoint',
            'table'  => 'PcPointData',
            'column' => 'PcPoint',
        ],
    ],
    'donation' => [
        'mp_token' => 'APP_USR-6628178157917844-092521-745daee7d9b938fc7857c63ddcb1594b-1491439294',
        'coin'     => 0,
    ],
    'character' => [
        'previlegy' => [
            'nickname' => [
                'active'  => true,
                'vip'     => 0,
                'collect' => [
                    'active' => true,
                    'coin'   => 1,
                    'price'  => 50,
                ],
            ],
            'avatar' => [
                'active' => true,
                'vip'    => 0,
            ],
            'classe' => [
                'active' => true,
                'vip'    => 0,
            ],
            'move' => [
                'active' => true,
                'vip'    => 0,
            ],
        ],
        'columns_profile' => [
            'resets'  => 'Resets',
            'mresets' => 'MResets',
            'pk'      => 'PKTotal',
            'hero'    => 'HeroTotal',
        ],
    ],
    'exchange' => [
        'active'           => true,
        'coin_discount'    => 1,
        'coin_receive'     => 1,
        'quantity_remove'  => 100,
        'quantity_receive' => 1,
    ],
    'alter_email'      => true,
    'alter_password'   => true,
    'alter_personalid' => true,
];
