<?php

/**
 * Está em dúvida? acesse agora https://mucrm.com.br/docs
 */

return [
  'forum_url' => '',
  'admin' => 
  [
    'username' => 'admin2',
    'password' => 1234,
  ],
  'server' => 
  [
    'name' => 'MUCRM',
    'version' => 'Season 6',
    'experience' => '3000x',
    'bug_bless' => '/zen',
    'max_points' => 32767,
    'max_level' => 400,
    'type_reset' => 'Pontuativo ',
    'status' => 1,
  ],
  'sign_up_bonus' => 
  [
    'active' => 1,
    'time' => 15,
    'vip_type' => 1,
  ],
  'curr_info' => 1,
  'vip' => 
  [
    'column' => 'AccountLevel',
    'types' => 
    [
      0 => 'Free',
      1 => 'Vip',
    ],
  ],
  'castle_siege' => 
  [
    'active' => 1,
    'next_battle' => 'Domingo às 21:00',
  ],
  'top_class' => 
  [
    'active' => true,
  ],
  'plugins' => 
  [
    'shop_guardian' => false,
    'shopping' => true,
    'shopping_combo' => true,
    'gate' => true,
    'packages' => true,
    'market_character' => 
    [
      'active' => true,
      'discount_percentage' => 10,
      'coin' => 0,
    ],
    'market_items' => 
    [
      'active' => true,
      'discount_percentage' => 10,
      'price_min' => 10,
      'coin' => 0,
      'sell' => 
      [
        'allow_normal' => true,
        'allow_ancient' => true,
        'allow_harmony' => true,
        'allow_380' => true,
        'allow_socket' => true,
      ],
    ],
    'roulette' => 
    [
      'active' => true,
      'cost' => 5,
      'coin' => 0,
    ],
    'recycle' => 
    [
      'active' => true,
    ],
    'guild_bank' => 
    [
      'active' => true,
      'price' => 100,
      'coin' => 0,
      'vault_capacity' => 120, // células por página (15 linhas x 8)
      'vault_lines' => 15,
      'vault_cols' => 8,
      'page_price' => 50, // preço de página extra
      'page_coin' => 0,
      'jewel_stack_max' => 255,
      // Moedas liberadas para DEPÓSITO na guild (chaves de user.coins). Saque = só admin.
      'coins' => [0, 1],
      'jewels' => 
      [
        'bless' => 
        [
          'name' => 'Jewel of Bless',
          'section' => 14,
          'index' => 13,
        ],
        'soul' => 
        [
          'name' => 'Jewel of Soul',
          'section' => 14,
          'index' => 14,
        ],
        'chaos' => 
        [
          'name' => 'Jewel of Chaos',
          'section' => 12,
          'index' => 15,
        ],
        'life' => 
        [
          'name' => 'Jewel of Life',
          'section' => 14,
          'index' => 16,
        ],
        'creation' => 
        [
          'name' => 'Jewel of Creation',
          'section' => 14,
          'index' => 22,
        ],
        'harmony' => 
        [
          'name' => 'Jewel of Harmony',
          'section' => 14,
          'index' => 42,
        ],
      ],
    ],
  ],
];
