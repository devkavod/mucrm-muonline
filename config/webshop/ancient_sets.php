<?php

/**
 *   Para renomear um set (ex.: "Warrior") ou alterar as opções/valores
 *   que aparecem no bloco Ancient do tooltip.
 *
 * COMO CONFIGURAR
 *   Chave = ID do set (mesmo número usado em ancient_items.php como TierI/TierII)
 *   Campos:
 *     name    → nome do set no tooltip ("Set Ancient: …")
 *     options → lista de { opt, val }
 *               opt = ID em item_option_names.ancient
 *               val = valor numérico (+10, +20…)
 *
 * ARQUIVOS RELACIONADOS
 *   ancient_items.php       — quais itens usam qual set
 *   item_option_names.php   — nomes das opções (bloco ancient)
 *
 * REFERÊNCIA NO GAMESERVER
 *   ItemSetOption.txt / IGC_ItemSetOption.xml
 * ============================================================================
 */

return array (
  1 => 
  array (
    'name' => 'Warrior',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 0,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 19,
        'val' => 10,
      ),
      2 => 
      array (
        'opt' => 13,
        'val' => 20,
      ),
      3 => 
      array (
        'opt' => 14,
        'val' => 5,
      ),
      4 => 
      array (
        'opt' => 10,
        'val' => 20,
      ),
      5 => 
      array (
        'opt' => 1,
        'val' => 10,
      ),
    ),
  ),
  2 => 
  array (
    'name' => 'Anonymous',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 11,
        'val' => 50,
      ),
      1 => 
      array (
        'opt' => 1,
        'val' => 50,
      ),
      2 => 
      array (
        'opt' => 22,
        'val' => 25,
      ),
    ),
  ),
  3 => 
  array (
    'name' => 'Hyperion',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 2,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 1,
        'val' => 15,
      ),
    ),
  ),
  4 => 
  array (
    'name' => 'Mist',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 3,
        'val' => 20,
      ),
      1 => 
      array (
        'opt' => 19,
        'val' => 30,
      ),
    ),
  ),
  5 => 
  array (
    'name' => 'Eplete',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 9,
        'val' => 50,
      ),
      2 => 
      array (
        'opt' => 7,
        'val' => 5,
      ),
      3 => 
      array (
        'opt' => 11,
        'val' => 50,
      ),
    ),
  ),
  6 => 
  array (
    'name' => 'Berserker',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 6,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 6,
        'val' => 20,
      ),
      2 => 
      array (
        'opt' => 6,
        'val' => 30,
      ),
      3 => 
      array (
        'opt' => 6,
        'val' => 40,
      ),
    ),
  ),
  7 => 
  array (
    'name' => 'Garuda',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 13,
        'val' => 30,
      ),
      1 => 
      array (
        'opt' => 20,
        'val' => 5,
      ),
      2 => 
      array (
        'opt' => 2,
        'val' => 15,
      ),
      3 => 
      array (
        'opt' => 11,
        'val' => 50,
      ),
    ),
  ),
  8 => 
  array (
    'name' => 'Cloud',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 15,
        'val' => 20,
      ),
    ),
  ),
  9 => 
  array (
    'name' => 'Kantata',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 2,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 3,
        'val' => 30,
      ),
      2 => 
      array (
        'opt' => 7,
        'val' => 10,
      ),
      3 => 
      array (
        'opt' => 0,
        'val' => 15,
      ),
    ),
  ),
  10 => 
  array (
    'name' => 'Rave',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 20,
      ),
      1 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
    ),
  ),
  11 => 
  array (
    'name' => 'Hyon',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 10,
        'val' => 25,
      ),
      1 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
      2 => 
      array (
        'opt' => 19,
        'val' => 20,
      ),
    ),
  ),
  12 => 
  array (
    'name' => 'Vicious',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 8,
        'val' => 15,
      ),
      2 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
    ),
  ),
  13 => 
  array (
    'name' => 'Apollo',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 2,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 7,
        'val' => 5,
      ),
      2 => 
      array (
        'opt' => 19,
        'val' => 10,
      ),
      3 => 
      array (
        'opt' => 12,
        'val' => 30,
      ),
      4 => 
      array (
        'opt' => 11,
        'val' => 30,
      ),
      5 => 
      array (
        'opt' => 13,
        'val' => 20,
      ),
    ),
  ),
  14 => 
  array (
    'name' => 'Barnake',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 7,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 2,
        'val' => 20,
      ),
    ),
  ),
  15 => 
  array (
    'name' => 'Evis',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 3,
        'val' => 20,
      ),
      2 => 
      array (
        'opt' => 7,
        'val' => 10,
      ),
    ),
  ),
  16 => 
  array (
    'name' => 'Sylion',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 20,
        'val' => 5,
      ),
      1 => 
      array (
        'opt' => 15,
        'val' => 5,
      ),
      2 => 
      array (
        'opt' => 10,
        'val' => 20,
      ),
    ),
  ),
  17 => 
  array (
    'name' => 'Heras',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 0,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 7,
        'val' => 10,
      ),
      2 => 
      array (
        'opt' => 22,
        'val' => 5,
      ),
      3 => 
      array (
        'opt' => 2,
        'val' => 15,
      ),
      4 => 
      array (
        'opt' => 9,
        'val' => 50,
      ),
    ),
  ),
  18 => 
  array (
    'name' => 'Minet',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 2,
        'val' => 30,
      ),
      1 => 
      array (
        'opt' => 10,
        'val' => 30,
      ),
    ),
  ),
  19 => 
  array (
    'name' => 'Anubis',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 12,
        'val' => 50,
      ),
      2 => 
      array (
        'opt' => 7,
        'val' => 10,
      ),
    ),
  ),
  20 => 
  array (
    'name' => 'Isis',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
      2 => 
      array (
        'opt' => 2,
        'val' => 30,
      ),
    ),
  ),
  21 => 
  array (
    'name' => 'Ceto',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 1,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 11,
        'val' => 50,
      ),
      2 => 
      array (
        'opt' => 10,
        'val' => 20,
      ),
      3 => 
      array (
        'opt' => 22,
        'val' => 5,
      ),
      4 => 
      array (
        'opt' => 2,
        'val' => 10,
      ),
    ),
  ),
  22 => 
  array (
    'name' => 'Drake',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 1,
        'val' => 20,
      ),
      1 => 
      array (
        'opt' => 8,
        'val' => 25,
      ),
      2 => 
      array (
        'opt' => 20,
        'val' => 20,
      ),
    ),
  ),
  23 => 
  array (
    'name' => 'Gaia',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 12,
        'val' => 25,
      ),
      2 => 
      array (
        'opt' => 0,
        'val' => 10,
      ),
      3 => 
      array (
        'opt' => 20,
        'val' => 5,
      ),
    ),
  ),
  24 => 
  array (
    'name' => 'Fase',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 11,
        'val' => 100,
      ),
      1 => 
      array (
        'opt' => 12,
        'val' => 100,
      ),
    ),
  ),
  25 => 
  array (
    'name' => 'Odin',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 2,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 11,
        'val' => 50,
      ),
      2 => 
      array (
        'opt' => 9,
        'val' => 50,
      ),
      3 => 
      array (
        'opt' => 1,
        'val' => 30,
      ),
    ),
  ),
  26 => 
  array (
    'name' => 'Elvian',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 1,
        'val' => 30,
      ),
    ),
  ),
  27 => 
  array (
    'name' => 'Argo',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 6,
        'val' => 20,
      ),
      1 => 
      array (
        'opt' => 19,
        'val' => 25,
      ),
    ),
  ),
  28 => 
  array (
    'name' => 'Karis',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
    ),
  ),
  29 => 
  array (
    'name' => 'Gywen',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 1,
        'val' => 30,
      ),
      1 => 
      array (
        'opt' => 5,
        'val' => 20,
      ),
      2 => 
      array (
        'opt' => 10,
        'val' => 20,
      ),
      3 => 
      array (
        'opt' => 6,
        'val' => 20,
      ),
    ),
  ),
  30 => 
  array (
    'name' => 'Aruan',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 8,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
      2 => 
      array (
        'opt' => 19,
        'val' => 20,
      ),
    ),
  ),
  31 => 
  array (
    'name' => 'Gaion',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 21,
        'val' => 5,
      ),
      1 => 
      array (
        'opt' => 20,
        'val' => 15,
      ),
      2 => 
      array (
        'opt' => 19,
        'val' => 15,
      ),
    ),
  ),
  32 => 
  array (
    'name' => 'Muren',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 19,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 7,
        'val' => 10,
      ),
      2 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
    ),
  ),
  33 => 
  array (
    'name' => 'Agnis',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 20,
        'val' => 10,
      ),
      1 => 
      array (
        'opt' => 10,
        'val' => 40,
      ),
      2 => 
      array (
        'opt' => 19,
        'val' => 20,
      ),
    ),
  ),
  34 => 
  array (
    'name' => 'Broy',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 8,
        'val' => 20,
      ),
      1 => 
      array (
        'opt' => 19,
        'val' => 20,
      ),
      2 => 
      array (
        'opt' => 2,
        'val' => 30,
      ),
    ),
  ),
  35 => 
  array (
    'name' => 'Chrono',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 20,
        'val' => 20,
      ),
      1 => 
      array (
        'opt' => 10,
        'val' => 60,
      ),
      2 => 
      array (
        'opt' => 19,
        'val' => 30,
      ),
    ),
  ),
  36 => 
  array (
    'name' => 'Sedemen',
    'options' => 
    array (
      0 => 
      array (
        'opt' => 7,
        'val' => 15,
      ),
      1 => 
      array (
        'opt' => 19,
        'val' => 25,
      ),
      2 => 
      array (
        'opt' => 2,
        'val' => 30,
      ),
    ),
  ),
);
