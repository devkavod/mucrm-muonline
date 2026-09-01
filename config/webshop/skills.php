<?php

/**
 *   Para traduzir/renomear skills que aparecem no tooltip
 *   (ex.: "Cyclone (Mana : 9)") ou ajustar mp/damage exibidos.
 *
 * COMO CONFIGURAR
 *   Chave = SkillIndex (mesmo ID do Skill.txt)
 *   Campos:
 *     name    → nome exibido
 *     damage  → dano base (informativo)
 *     mp      → mana (exibida no tooltip)
 *     bp      → AG/BP
 *
 *   Quem liga item → skill é item_skills.php ("seção:índice" => SkillIndex).
 *
 * ARQUIVOS RELACIONADOS
 *   item_skills.php — mapa item → SkillIndex
 *   fenrir.php      — skill do Fenrir (texto separado)
 *
 * REFERÊNCIA NO GAMESERVER
 *   Skill.txt / SkillList.xml
 * ============================================================================
 */

return array (
  1 => 
  array (
    'name' => 'Poison',
    'damage' => 12,
    'mp' => 42,
    'bp' => 0,
  ),
  2 => 
  array (
    'name' => 'Meteorite',
    'damage' => 21,
    'mp' => 12,
    'bp' => 0,
  ),
  3 => 
  array (
    'name' => 'Lightning',
    'damage' => 17,
    'mp' => 15,
    'bp' => 0,
  ),
  4 => 
  array (
    'name' => 'Fire Ball',
    'damage' => 8,
    'mp' => 3,
    'bp' => 0,
  ),
  5 => 
  array (
    'name' => 'Flame',
    'damage' => 25,
    'mp' => 50,
    'bp' => 0,
  ),
  6 => 
  array (
    'name' => 'Teleport',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  7 => 
  array (
    'name' => 'Ice',
    'damage' => 10,
    'mp' => 38,
    'bp' => 0,
  ),
  8 => 
  array (
    'name' => 'Twister',
    'damage' => 35,
    'mp' => 60,
    'bp' => 0,
  ),
  9 => 
  array (
    'name' => 'Evil Spirit',
    'damage' => 45,
    'mp' => 90,
    'bp' => 0,
  ),
  10 => 
  array (
    'name' => 'Hell Fire',
    'damage' => 120,
    'mp' => 160,
    'bp' => 0,
  ),
  11 => 
  array (
    'name' => 'Power Wave',
    'damage' => 14,
    'mp' => 5,
    'bp' => 0,
  ),
  12 => 
  array (
    'name' => 'Aqua Beam',
    'damage' => 80,
    'mp' => 140,
    'bp' => 0,
  ),
  13 => 
  array (
    'name' => 'Blast',
    'damage' => 70,
    'mp' => 150,
    'bp' => 0,
  ),
  14 => 
  array (
    'name' => 'Inferno',
    'damage' => 100,
    'mp' => 200,
    'bp' => 0,
  ),
  15 => 
  array (
    'name' => 'Teleport Party',
    'damage' => 0,
    'mp' => 90,
    'bp' => 25,
  ),
  16 => 
  array (
    'name' => 'Mana Shield',
    'damage' => 0,
    'mp' => 70,
    'bp' => 22,
  ),
  17 => 
  array (
    'name' => 'Energy Ball',
    'damage' => 3,
    'mp' => 1,
    'bp' => 0,
  ),
  18 => 
  array (
    'name' => 'Defense',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  19 => 
  array (
    'name' => 'Falling Slash',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  20 => 
  array (
    'name' => 'Lunge',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  21 => 
  array (
    'name' => 'Uppercut',
    'damage' => 0,
    'mp' => 8,
    'bp' => 0,
  ),
  22 => 
  array (
    'name' => 'Cyclone',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  23 => 
  array (
    'name' => 'Slash',
    'damage' => 0,
    'mp' => 10,
    'bp' => 0,
  ),
  24 => 
  array (
    'name' => 'Triple Shot',
    'damage' => 0,
    'mp' => 5,
    'bp' => 0,
  ),
  26 => 
  array (
    'name' => 'Heal',
    'damage' => 0,
    'mp' => 20,
    'bp' => 0,
  ),
  27 => 
  array (
    'name' => 'Greater Defense',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  28 => 
  array (
    'name' => 'Greater Damage',
    'damage' => 0,
    'mp' => 40,
    'bp' => 0,
  ),
  30 => 
  array (
    'name' => 'Summon Goblin',
    'damage' => 0,
    'mp' => 40,
    'bp' => 0,
  ),
  31 => 
  array (
    'name' => 'Summon Stone Golem',
    'damage' => 0,
    'mp' => 70,
    'bp' => 0,
  ),
  32 => 
  array (
    'name' => 'Summon Assassin',
    'damage' => 0,
    'mp' => 110,
    'bp' => 0,
  ),
  33 => 
  array (
    'name' => 'Summon Elite Yeti',
    'damage' => 0,
    'mp' => 160,
    'bp' => 0,
  ),
  34 => 
  array (
    'name' => 'Summon Dark Knight',
    'damage' => 0,
    'mp' => 200,
    'bp' => 0,
  ),
  35 => 
  array (
    'name' => 'Summon Bali',
    'damage' => 0,
    'mp' => 250,
    'bp' => 0,
  ),
  36 => 
  array (
    'name' => 'Summon Soldier',
    'damage' => 0,
    'mp' => 350,
    'bp' => 0,
  ),
  38 => 
  array (
    'name' => 'Decay',
    'damage' => 95,
    'mp' => 110,
    'bp' => 7,
  ),
  39 => 
  array (
    'name' => 'Ice Storm',
    'damage' => 80,
    'mp' => 100,
    'bp' => 5,
  ),
  40 => 
  array (
    'name' => 'Nova',
    'damage' => 0,
    'mp' => 180,
    'bp' => 45,
  ),
  41 => 
  array (
    'name' => 'Twisting Slash',
    'damage' => 0,
    'mp' => 10,
    'bp' => 10,
  ),
  42 => 
  array (
    'name' => 'Rageful Blow',
    'damage' => 60,
    'mp' => 25,
    'bp' => 20,
  ),
  43 => 
  array (
    'name' => 'Death Stab',
    'damage' => 70,
    'mp' => 15,
    'bp' => 12,
  ),
  44 => 
  array (
    'name' => 'Crescent Moon Slash',
    'damage' => 90,
    'mp' => 22,
    'bp' => 15,
  ),
  45 => 
  array (
    'name' => 'Mana Glaive',
    'damage' => 90,
    'mp' => 150,
    'bp' => 10,
  ),
  46 => 
  array (
    'name' => 'Starfall',
    'damage' => 120,
    'mp' => 20,
    'bp' => 15,
  ),
  47 => 
  array (
    'name' => 'Impale',
    'damage' => 15,
    'mp' => 8,
    'bp' => 0,
  ),
  48 => 
  array (
    'name' => 'Greater Life',
    'damage' => 0,
    'mp' => 22,
    'bp' => 24,
  ),
  49 => 
  array (
    'name' => 'Fire Breath',
    'damage' => 30,
    'mp' => 9,
    'bp' => 0,
  ),
  50 => 
  array (
    'name' => 'Monster Area Attack',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  51 => 
  array (
    'name' => 'Ice Arrow',
    'damage' => 105,
    'mp' => 10,
    'bp' => 12,
  ),
  52 => 
  array (
    'name' => 'Penetration',
    'damage' => 70,
    'mp' => 7,
    'bp' => 9,
  ),
  55 => 
  array (
    'name' => 'Fire Slash',
    'damage' => 80,
    'mp' => 15,
    'bp' => 20,
  ),
  56 => 
  array (
    'name' => 'Power Slash',
    'damage' => 0,
    'mp' => 15,
    'bp' => 0,
  ),
  57 => 
  array (
    'name' => 'Spiral Slash',
    'damage' => 75,
    'mp' => 20,
    'bp' => 15,
  ),
  60 => 
  array (
    'name' => 'Force',
    'damage' => 10,
    'mp' => 10,
    'bp' => 0,
  ),
  61 => 
  array (
    'name' => 'Fire Burst',
    'damage' => 100,
    'mp' => 25,
    'bp' => 0,
  ),
  62 => 
  array (
    'name' => 'Earthquake',
    'damage' => 150,
    'mp' => 0,
    'bp' => 50,
  ),
  63 => 
  array (
    'name' => 'Summon Party',
    'damage' => 0,
    'mp' => 70,
    'bp' => 30,
  ),
  64 => 
  array (
    'name' => 'Greater Critical Damage',
    'damage' => 0,
    'mp' => 50,
    'bp' => 50,
  ),
  65 => 
  array (
    'name' => 'Electric Spark',
    'damage' => 250,
    'mp' => 0,
    'bp' => 100,
  ),
  66 => 
  array (
    'name' => 'Force Wave',
    'damage' => 50,
    'mp' => 10,
    'bp' => 0,
  ),
  67 => 
  array (
    'name' => 'Stern',
    'damage' => 0,
    'mp' => 70,
    'bp' => 50,
  ),
  68 => 
  array (
    'name' => 'Remove Stern',
    'damage' => 0,
    'mp' => 25,
    'bp' => 30,
  ),
  69 => 
  array (
    'name' => 'Greater Mana',
    'damage' => 0,
    'mp' => 35,
    'bp' => 30,
  ),
  70 => 
  array (
    'name' => 'Invisibility',
    'damage' => 0,
    'mp' => 80,
    'bp' => 60,
  ),
  71 => 
  array (
    'name' => 'Remove Invisibility',
    'damage' => 0,
    'mp' => 40,
    'bp' => 30,
  ),
  72 => 
  array (
    'name' => 'Remove All Effect',
    'damage' => 0,
    'mp' => 90,
    'bp' => 70,
  ),
  73 => 
  array (
    'name' => 'Mana Rays',
    'damage' => 85,
    'mp' => 130,
    'bp' => 7,
  ),
  74 => 
  array (
    'name' => 'Fire Blast',
    'damage' => 150,
    'mp' => 30,
    'bp' => 10,
  ),
  75 => 
  array (
    'name' => 'Brand',
    'damage' => 0,
    'mp' => 100,
    'bp' => 35,
  ),
  76 => 
  array (
    'name' => 'Plasma Storm',
    'damage' => 60,
    'mp' => 50,
    'bp' => 20,
  ),
  77 => 
  array (
    'name' => 'Infinity Arrow',
    'damage' => 0,
    'mp' => 50,
    'bp' => 10,
  ),
  78 => 
  array (
    'name' => 'Fire Scream',
    'damage' => 130,
    'mp' => 45,
    'bp' => 10,
  ),
  79 => 
  array (
    'name' => 'Explosion',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  200 => 
  array (
    'name' => 'Monster Summon',
    'damage' => 0,
    'mp' => 40,
    'bp' => 0,
  ),
  201 => 
  array (
    'name' => 'Magic Damage Immunity',
    'damage' => 0,
    'mp' => 40,
    'bp' => 0,
  ),
  202 => 
  array (
    'name' => 'Physi Damage Immunity',
    'damage' => 0,
    'mp' => 40,
    'bp' => 0,
  ),
  210 => 
  array (
    'name' => 'Order of Protection',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  211 => 
  array (
    'name' => 'Order of Restraint',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  212 => 
  array (
    'name' => 'Order of Tracking',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  213 => 
  array (
    'name' => 'Order of Weaken',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  214 => 
  array (
    'name' => 'Drain Life',
    'damage' => 35,
    'mp' => 50,
    'bp' => 0,
  ),
  215 => 
  array (
    'name' => 'Chain Lightning',
    'damage' => 70,
    'mp' => 85,
    'bp' => 0,
  ),
  216 => 
  array (
    'name' => 'Electric Surge',
    'damage' => 90,
    'mp' => 100,
    'bp' => 0,
  ),
  217 => 
  array (
    'name' => 'Damage Reflect',
    'damage' => 0,
    'mp' => 40,
    'bp' => 10,
  ),
  218 => 
  array (
    'name' => 'Sword Power',
    'damage' => 0,
    'mp' => 100,
    'bp' => 50,
  ),
  219 => 
  array (
    'name' => 'Sleep',
    'damage' => 0,
    'mp' => 20,
    'bp' => 3,
  ),
  221 => 
  array (
    'name' => 'Lesser Damage',
    'damage' => 0,
    'mp' => 50,
    'bp' => 15,
  ),
  222 => 
  array (
    'name' => 'Lesser Defense',
    'damage' => 0,
    'mp' => 70,
    'bp' => 15,
  ),
  223 => 
  array (
    'name' => 'Sahamutt',
    'damage' => 40,
    'mp' => 90,
    'bp' => 5,
  ),
  224 => 
  array (
    'name' => 'Neil',
    'damage' => 65,
    'mp' => 110,
    'bp' => 10,
  ),
  225 => 
  array (
    'name' => 'Ghost Phantom',
    'damage' => 80,
    'mp' => 120,
    'bp' => 15,
  ),
  230 => 
  array (
    'name' => 'Red Storm',
    'damage' => 95,
    'mp' => 115,
    'bp' => 7,
  ),
  232 => 
  array (
    'name' => 'Frozen Stab',
    'damage' => 110,
    'mp' => 30,
    'bp' => 24,
  ),
  233 => 
  array (
    'name' => 'Magic Circle',
    'damage' => 0,
    'mp' => 200,
    'bp' => 50,
  ),
  234 => 
  array (
    'name' => 'Shield Recover',
    'damage' => 0,
    'mp' => 40,
    'bp' => 10,
  ),
  235 => 
  array (
    'name' => 'Five Shot',
    'damage' => 40,
    'mp' => 10,
    'bp' => 7,
  ),
  236 => 
  array (
    'name' => 'Sword Slash',
    'damage' => 140,
    'mp' => 20,
    'bp' => 25,
  ),
  237 => 
  array (
    'name' => 'Lightning Storm',
    'damage' => 110,
    'mp' => 120,
    'bp' => 10,
  ),
  238 => 
  array (
    'name' => 'Birds',
    'damage' => 190,
    'mp' => 50,
    'bp' => 15,
  ),
  239 => 
  array (
    'name' => 'Self Explosion',
    'damage' => 140,
    'mp' => 20,
    'bp' => 25,
  ),
  260 => 
  array (
    'name' => 'Large Ring Blower',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  261 => 
  array (
    'name' => 'Upper Beast',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  262 => 
  array (
    'name' => 'Chain Driver',
    'damage' => 0,
    'mp' => 15,
    'bp' => 20,
  ),
  263 => 
  array (
    'name' => 'Dark Side',
    'damage' => 0,
    'mp' => 70,
    'bp' => 0,
  ),
  264 => 
  array (
    'name' => 'Dragon Lore',
    'damage' => 0,
    'mp' => 50,
    'bp' => 30,
  ),
  265 => 
  array (
    'name' => 'Dragon Slayer',
    'damage' => 0,
    'mp' => 100,
    'bp' => 100,
  ),
  266 => 
  array (
    'name' => 'Greater Ignore Damage Rate',
    'damage' => 0,
    'mp' => 50,
    'bp' => 10,
  ),
  267 => 
  array (
    'name' => 'Fitness',
    'damage' => 0,
    'mp' => 50,
    'bp' => 10,
  ),
  268 => 
  array (
    'name' => 'Greater Defense Success Rate',
    'damage' => 0,
    'mp' => 50,
    'bp' => 10,
  ),
  269 => 
  array (
    'name' => 'Charge',
    'damage' => 90,
    'mp' => 20,
    'bp' => 15,
  ),
  270 => 
  array (
    'name' => 'Phoenix Shot',
    'damage' => 0,
    'mp' => 30,
    'bp' => 0,
  ),
  300 => 
  array (
    'name' => 'Add Item Durability Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  301 => 
  array (
    'name' => 'Add Defense Success Rate PvP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  302 => 
  array (
    'name' => 'Add Max SD',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  303 => 
  array (
    'name' => 'Add MP Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  304 => 
  array (
    'name' => 'Add Poison Resistance',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  305 => 
  array (
    'name' => 'Add Item Durability Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  306 => 
  array (
    'name' => 'Add SD Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  307 => 
  array (
    'name' => 'Add HP Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  308 => 
  array (
    'name' => 'Add Lightning Resistance',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  309 => 
  array (
    'name' => 'Add Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  310 => 
  array (
    'name' => 'Add BP Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  311 => 
  array (
    'name' => 'Add Ice Resistance',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  312 => 
  array (
    'name' => 'Add Item Durability Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  313 => 
  array (
    'name' => 'Add Defense Success Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  315 => 
  array (
    'name' => 'Add Armor Set Bonus',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  316 => 
  array (
    'name' => 'Add Reflect Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  317 => 
  array (
    'name' => 'Add Energy',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  318 => 
  array (
    'name' => 'Add Vitality',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  319 => 
  array (
    'name' => 'Add Agility',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  320 => 
  array (
    'name' => 'Add Strength',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  322 => 
  array (
    'name' => 'Add DK Wing Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  324 => 
  array (
    'name' => 'Add DK Wing Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  325 => 
  array (
    'name' => 'Add Attack Success Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  326 => 
  array (
    'name' => 'Add Cyclone Improved',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  327 => 
  array (
    'name' => 'Add Slash Improved',
    'damage' => 0,
    'mp' => 10,
    'bp' => 0,
  ),
  328 => 
  array (
    'name' => 'Add Falling Slash Improved',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  329 => 
  array (
    'name' => 'Add Lunge Improved',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  330 => 
  array (
    'name' => 'Add Twisting Slash Improved',
    'damage' => 0,
    'mp' => 10,
    'bp' => 10,
  ),
  331 => 
  array (
    'name' => 'Add Rageful Blow Improved',
    'damage' => 60,
    'mp' => 25,
    'bp' => 22,
  ),
  332 => 
  array (
    'name' => 'Add Twisting Slash Enhanced',
    'damage' => 0,
    'mp' => 22,
    'bp' => 20,
  ),
  333 => 
  array (
    'name' => 'Add Rageful Blow Enhanced',
    'damage' => 60,
    'mp' => 50,
    'bp' => 30,
  ),
  334 => 
  array (
    'name' => 'Add Max HP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  335 => 
  array (
    'name' => 'Add Weapon Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  336 => 
  array (
    'name' => 'Add Death Stab Improved',
    'damage' => 70,
    'mp' => 15,
    'bp' => 13,
  ),
  337 => 
  array (
    'name' => 'Add Frozen Stab Improved',
    'damage' => 110,
    'mp' => 30,
    'bp' => 24,
  ),
  338 => 
  array (
    'name' => 'Add Max MP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  339 => 
  array (
    'name' => 'Add Death Stab Enhanced',
    'damage' => 70,
    'mp' => 30,
    'bp' => 26,
  ),
  340 => 
  array (
    'name' => 'Add Frozen Stab Enhanced',
    'damage' => 110,
    'mp' => 30,
    'bp' => 24,
  ),
  341 => 
  array (
    'name' => 'Add Max BP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  342 => 
  array (
    'name' => 'Add Death Stab Mastered',
    'damage' => 70,
    'mp' => 30,
    'bp' => 26,
  ),
  343 => 
  array (
    'name' => 'Add Frozen Stab Mastered',
    'damage' => 110,
    'mp' => 30,
    'bp' => 24,
  ),
  344 => 
  array (
    'name' => 'Add Blood Storm',
    'damage' => 25,
    'mp' => 87,
    'bp' => 29,
  ),
  345 => 
  array (
    'name' => 'Add Combo Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  346 => 
  array (
    'name' => 'Add Blood Storm Improved',
    'damage' => 25,
    'mp' => 95,
    'bp' => 31,
  ),
  347 => 
  array (
    'name' => 'Add Attack Success Rate PvP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  348 => 
  array (
    'name' => 'Add Two Hand Sword Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  349 => 
  array (
    'name' => 'Add One Hand Sword Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  350 => 
  array (
    'name' => 'Add Mace Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  351 => 
  array (
    'name' => 'Add Spear Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  352 => 
  array (
    'name' => 'Add Two Hand Sword Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  353 => 
  array (
    'name' => 'Add One Hand Sword Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  354 => 
  array (
    'name' => 'Add Mace Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  355 => 
  array (
    'name' => 'Add Spear Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  356 => 
  array (
    'name' => 'Add Greater Life Improved',
    'damage' => 0,
    'mp' => 24,
    'bp' => 26,
  ),
  357 => 
  array (
    'name' => 'Add MP Consumption Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  358 => 
  array (
    'name' => 'Add Hunt SD',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  359 => 
  array (
    'name' => 'Add Hunt HP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  360 => 
  array (
    'name' => 'Add Greater Life Enhanced',
    'damage' => 0,
    'mp' => 26,
    'bp' => 28,
  ),
  361 => 
  array (
    'name' => 'Add Min Physi Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  362 => 
  array (
    'name' => 'Add Hunt MP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  363 => 
  array (
    'name' => 'Add Greater Life Mastered',
    'damage' => 0,
    'mp' => 28,
    'bp' => 30,
  ),
  364 => 
  array (
    'name' => 'Add Max Physi Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  366 => 
  array (
    'name' => 'Add Critical Damage Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  367 => 
  array (
    'name' => 'Add Restore MP Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  368 => 
  array (
    'name' => 'Add Restore HP Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  369 => 
  array (
    'name' => 'Add Excellent Damage Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  370 => 
  array (
    'name' => 'Add Double Damage Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  371 => 
  array (
    'name' => 'Add Ignore Defense Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  372 => 
  array (
    'name' => 'Add Restore SD Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  375 => 
  array (
    'name' => 'Add DW Wing Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  377 => 
  array (
    'name' => 'Add DW Wing Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  378 => 
  array (
    'name' => 'Add Flame Improved',
    'damage' => 25,
    'mp' => 55,
    'bp' => 0,
  ),
  379 => 
  array (
    'name' => 'Add Lightning Improved',
    'damage' => 17,
    'mp' => 20,
    'bp' => 0,
  ),
  380 => 
  array (
    'name' => 'Add Magic Circle Improved',
    'damage' => 0,
    'mp' => 220,
    'bp' => 55,
  ),
  381 => 
  array (
    'name' => 'Add Inferno Improved',
    'damage' => 100,
    'mp' => 220,
    'bp' => 0,
  ),
  382 => 
  array (
    'name' => 'Add Blast Improved',
    'damage' => 70,
    'mp' => 165,
    'bp' => 0,
  ),
  383 => 
  array (
    'name' => 'Add Magic Circle Enhanced',
    'damage' => 0,
    'mp' => 220,
    'bp' => 55,
  ),
  384 => 
  array (
    'name' => 'Add Poison Improved',
    'damage' => 12,
    'mp' => 46,
    'bp' => 0,
  ),
  385 => 
  array (
    'name' => 'Add Evil Spirit Improved',
    'damage' => 45,
    'mp' => 108,
    'bp' => 0,
  ),
  386 => 
  array (
    'name' => 'Add Magic Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  387 => 
  array (
    'name' => 'Add Decay Improved',
    'damage' => 95,
    'mp' => 120,
    'bp' => 10,
  ),
  388 => 
  array (
    'name' => 'Add Hell Fire Improved',
    'damage' => 120,
    'mp' => 176,
    'bp' => 0,
  ),
  389 => 
  array (
    'name' => 'Add Ice Improved',
    'damage' => 10,
    'mp' => 42,
    'bp' => 0,
  ),
  390 => 
  array (
    'name' => 'Add Meteorite Improved',
    'damage' => 21,
    'mp' => 13,
    'bp' => 0,
  ),
  391 => 
  array (
    'name' => 'Add Ice Storm Improved',
    'damage' => 80,
    'mp' => 110,
    'bp' => 5,
  ),
  392 => 
  array (
    'name' => 'Add Nova Improved',
    'damage' => 22,
    'mp' => 198,
    'bp' => 49,
  ),
  393 => 
  array (
    'name' => 'Add Ice Storm Enhanced',
    'damage' => 80,
    'mp' => 110,
    'bp' => 5,
  ),
  394 => 
  array (
    'name' => 'Add Meteorite Enhanced',
    'damage' => 21,
    'mp' => 14,
    'bp' => 0,
  ),
  397 => 
  array (
    'name' => 'Add One Hand Staff Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  398 => 
  array (
    'name' => 'Add Two Hand Staff Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  399 => 
  array (
    'name' => 'Add Shield Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  400 => 
  array (
    'name' => 'Add One Hand Staff Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  401 => 
  array (
    'name' => 'Add Two Hand Staff Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  402 => 
  array (
    'name' => 'Add Shield Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  403 => 
  array (
    'name' => 'Add Mana Shield Improved',
    'damage' => 0,
    'mp' => 77,
    'bp' => 27,
  ),
  404 => 
  array (
    'name' => 'Add Mana Shield Enhanced',
    'damage' => 0,
    'mp' => 84,
    'bp' => 27,
  ),
  405 => 
  array (
    'name' => 'Add Min Magic Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  406 => 
  array (
    'name' => 'Add Mana Shield Mastered',
    'damage' => 0,
    'mp' => 92,
    'bp' => 28,
  ),
  407 => 
  array (
    'name' => 'Add Max Magic Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  410 => 
  array (
    'name' => 'Add FE Wing Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  411 => 
  array (
    'name' => 'Add Five Shot Improved',
    'damage' => 40,
    'mp' => 11,
    'bp' => 7,
  ),
  412 => 
  array (
    'name' => 'Add FE Wing Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  413 => 
  array (
    'name' => 'Add Heal Improved',
    'damage' => 0,
    'mp' => 22,
    'bp' => 0,
  ),
  414 => 
  array (
    'name' => 'Add Triple Shot Improved',
    'damage' => 0,
    'mp' => 5,
    'bp' => 0,
  ),
  415 => 
  array (
    'name' => 'Add Summon Life',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  416 => 
  array (
    'name' => 'Add Penetration Improved',
    'damage' => 70,
    'mp' => 10,
    'bp' => 11,
  ),
  417 => 
  array (
    'name' => 'Add Greater Defense Improved',
    'damage' => 0,
    'mp' => 33,
    'bp' => 0,
  ),
  418 => 
  array (
    'name' => 'Add Triple Shot Enhanced',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  419 => 
  array (
    'name' => 'Add Summon Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  420 => 
  array (
    'name' => 'Add Greater Damage Improved',
    'damage' => 0,
    'mp' => 44,
    'bp' => 0,
  ),
  421 => 
  array (
    'name' => 'Add Weapon Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  422 => 
  array (
    'name' => 'Add Greater Damage Enhanced',
    'damage' => 0,
    'mp' => 48,
    'bp' => 0,
  ),
  423 => 
  array (
    'name' => 'Add Greater Defense Enhanced',
    'damage' => 0,
    'mp' => 36,
    'bp' => 0,
  ),
  424 => 
  array (
    'name' => 'Add Ice Arrow Improved',
    'damage' => 105,
    'mp' => 15,
    'bp' => 18,
  ),
  425 => 
  array (
    'name' => 'Add Cure',
    'damage' => 0,
    'mp' => 72,
    'bp' => 10,
  ),
  426 => 
  array (
    'name' => 'Add Party Healing',
    'damage' => 0,
    'mp' => 66,
    'bp' => 12,
  ),
  427 => 
  array (
    'name' => 'Add Poison Arrow',
    'damage' => 27,
    'mp' => 22,
    'bp' => 27,
  ),
  428 => 
  array (
    'name' => 'Add Summon Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  429 => 
  array (
    'name' => 'Add Party Healing Improved',
    'damage' => 22,
    'mp' => 72,
    'bp' => 13,
  ),
  430 => 
  array (
    'name' => 'Add Bless',
    'damage' => 0,
    'mp' => 108,
    'bp' => 18,
  ),
  431 => 
  array (
    'name' => 'Add Five Shot Enhanced',
    'damage' => 40,
    'mp' => 12,
    'bp' => 8,
  ),
  432 => 
  array (
    'name' => 'Add Summon Satyros',
    'damage' => 0,
    'mp' => 525,
    'bp' => 52,
  ),
  433 => 
  array (
    'name' => 'Add Bless Improved',
    'damage' => 0,
    'mp' => 118,
    'bp' => 20,
  ),
  434 => 
  array (
    'name' => 'Add Poison Arrow Improved',
    'damage' => 27,
    'mp' => 24,
    'bp' => 29,
  ),
  435 => 
  array (
    'name' => 'Add Bow Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  436 => 
  array (
    'name' => 'Add Cross Bow Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  437 => 
  array (
    'name' => 'Add Shield Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  438 => 
  array (
    'name' => 'Add Bow Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  439 => 
  array (
    'name' => 'Add Cross Bow Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  440 => 
  array (
    'name' => 'Add Shield Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  441 => 
  array (
    'name' => 'Add Infinity Arrow Improved',
    'damage' => 0,
    'mp' => 55,
    'bp' => 11,
  ),
  442 => 
  array (
    'name' => 'Add Min Physi Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  443 => 
  array (
    'name' => 'Add Max Physi Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  446 => 
  array (
    'name' => 'Add SU Wing Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  447 => 
  array (
    'name' => 'Add SU Wing Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  448 => 
  array (
    'name' => 'Add Sahamutt Improved',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  449 => 
  array (
    'name' => 'Add Neil Improved',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  450 => 
  array (
    'name' => 'Add Ghost Phantom Improved',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  451 => 
  array (
    'name' => 'Add Sahamutt Enhanced',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  452 => 
  array (
    'name' => 'Add Neil Enhanced',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  453 => 
  array (
    'name' => 'Add Ghost Phantom Enhanced',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  454 => 
  array (
    'name' => 'Add Sleep Improved',
    'damage' => 0,
    'mp' => 30,
    'bp' => 7,
  ),
  455 => 
  array (
    'name' => 'Add Chain Lightning Improved',
    'damage' => 70,
    'mp' => 103,
    'bp' => 0,
  ),
  456 => 
  array (
    'name' => 'Add Red Storm Improved',
    'damage' => 95,
    'mp' => 125,
    'bp' => 10,
  ),
  457 => 
  array (
    'name' => 'Add Magic Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  458 => 
  array (
    'name' => 'Add Drain Life Improved',
    'damage' => 35,
    'mp' => 57,
    'bp' => 0,
  ),
  459 => 
  array (
    'name' => 'Add Lesser Damage Improved',
    'damage' => 3,
    'mp' => 55,
    'bp' => 17,
  ),
  460 => 
  array (
    'name' => 'Add Lesser Defense Improved',
    'damage' => 3,
    'mp' => 77,
    'bp' => 17,
  ),
  461 => 
  array (
    'name' => 'Add Blind',
    'damage' => 0,
    'mp' => 115,
    'bp' => 25,
  ),
  462 => 
  array (
    'name' => 'Add Drain Life Enhanced',
    'damage' => 35,
    'mp' => 62,
    'bp' => 0,
  ),
  463 => 
  array (
    'name' => 'Add Blind Improved',
    'damage' => 0,
    'mp' => 126,
    'bp' => 27,
  ),
  465 => 
  array (
    'name' => 'Add Stick Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  466 => 
  array (
    'name' => 'Add Book Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  467 => 
  array (
    'name' => 'Add Stick Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  468 => 
  array (
    'name' => 'Add Book Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  469 => 
  array (
    'name' => 'Add Sword Power Improved',
    'damage' => 0,
    'mp' => 150,
    'bp' => 65,
  ),
  470 => 
  array (
    'name' => 'Add Sword Power Enhanced',
    'damage' => 0,
    'mp' => 165,
    'bp' => 82,
  ),
  471 => 
  array (
    'name' => 'Add Min Magic Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  472 => 
  array (
    'name' => 'Add Sword Power Mastered',
    'damage' => 0,
    'mp' => 181,
    'bp' => 90,
  ),
  473 => 
  array (
    'name' => 'Add Max Magic Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  476 => 
  array (
    'name' => 'Add MG Wing Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  478 => 
  array (
    'name' => 'Add MG Wing Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  479 => 
  array (
    'name' => 'Add Cyclone Improved',
    'damage' => 0,
    'mp' => 9,
    'bp' => 0,
  ),
  480 => 
  array (
    'name' => 'Add Lightning Improved',
    'damage' => 17,
    'mp' => 20,
    'bp' => 0,
  ),
  481 => 
  array (
    'name' => 'Add Twisting Slash Improved',
    'damage' => 0,
    'mp' => 10,
    'bp' => 10,
  ),
  482 => 
  array (
    'name' => 'Add Power Slash Improved',
    'damage' => 0,
    'mp' => 15,
    'bp' => 0,
  ),
  483 => 
  array (
    'name' => 'Add Flame Improved',
    'damage' => 25,
    'mp' => 55,
    'bp' => 0,
  ),
  484 => 
  array (
    'name' => 'Add Blast Improved',
    'damage' => 70,
    'mp' => 165,
    'bp' => 0,
  ),
  485 => 
  array (
    'name' => 'Add Weapon Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  486 => 
  array (
    'name' => 'Add Inferno Improved',
    'damage' => 100,
    'mp' => 220,
    'bp' => 0,
  ),
  487 => 
  array (
    'name' => 'Add Evil Spirit Improved',
    'damage' => 45,
    'mp' => 108,
    'bp' => 0,
  ),
  488 => 
  array (
    'name' => 'Add Magic Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  489 => 
  array (
    'name' => 'Add Ice Improved',
    'damage' => 10,
    'mp' => 42,
    'bp' => 0,
  ),
  490 => 
  array (
    'name' => 'Add Fire Slash Improved',
    'damage' => 80,
    'mp' => 15,
    'bp' => 22,
  ),
  491 => 
  array (
    'name' => 'Add Ice Enhanced',
    'damage' => 1,
    'mp' => 46,
    'bp' => 0,
  ),
  492 => 
  array (
    'name' => 'Add Sword Slash Improved',
    'damage' => 140,
    'mp' => 30,
    'bp' => 37,
  ),
  493 => 
  array (
    'name' => 'Add Fire Slash Enhanced',
    'damage' => 80,
    'mp' => 17,
    'bp' => 24,
  ),
  494 => 
  array (
    'name' => 'Add Sword Slash Enhanced',
    'damage' => 140,
    'mp' => 33,
    'bp' => 40,
  ),
  495 => 
  array (
    'name' => 'Add Earth Prison',
    'damage' => 26,
    'mp' => 180,
    'bp' => 15,
  ),
  496 => 
  array (
    'name' => 'Add Lightning Storm Improved',
    'damage' => 110,
    'mp' => 132,
    'bp' => 11,
  ),
  497 => 
  array (
    'name' => 'Add Earth Prison Improved',
    'damage' => 26,
    'mp' => 198,
    'bp' => 17,
  ),
  505 => 
  array (
    'name' => 'Add DL Wing Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  506 => 
  array (
    'name' => 'Add Leadership',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  507 => 
  array (
    'name' => 'Add DL Wing Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  508 => 
  array (
    'name' => 'Add Fire Burst Improved',
    'damage' => 100,
    'mp' => 25,
    'bp' => 0,
  ),
  509 => 
  array (
    'name' => 'Add Force Wave Improved',
    'damage' => 50,
    'mp' => 15,
    'bp' => 0,
  ),
  510 => 
  array (
    'name' => 'Add Dark Horse Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  511 => 
  array (
    'name' => 'Add Greater C. D. Improved',
    'damage' => 0,
    'mp' => 75,
    'bp' => 75,
  ),
  512 => 
  array (
    'name' => 'Add Earthquake Improved',
    'damage' => 150,
    'mp' => 0,
    'bp' => 75,
  ),
  513 => 
  array (
    'name' => 'Add Weapon Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  514 => 
  array (
    'name' => 'Add Fire Burst Enhanced',
    'damage' => 100,
    'mp' => 27,
    'bp' => 0,
  ),
  515 => 
  array (
    'name' => 'Add Greater C. D. Enhanced',
    'damage' => 0,
    'mp' => 82,
    'bp' => 82,
  ),
  516 => 
  array (
    'name' => 'Add Earthquake Enhanced',
    'damage' => 150,
    'mp' => 0,
    'bp' => 75,
  ),
  517 => 
  array (
    'name' => 'Add Greater C. D. Mastered',
    'damage' => 0,
    'mp' => 100,
    'bp' => 100,
  ),
  518 => 
  array (
    'name' => 'Add Fire Scream Improved',
    'damage' => 130,
    'mp' => 45,
    'bp' => 11,
  ),
  519 => 
  array (
    'name' => 'Add Electric Spark Improved',
    'damage' => 250,
    'mp' => 0,
    'bp' => 150,
  ),
  520 => 
  array (
    'name' => 'Add Fire Scream Enhanced',
    'damage' => 130,
    'mp' => 49,
    'bp' => 12,
  ),
  521 => 
  array (
    'name' => 'Add Iron Defense ',
    'damage' => 0,
    'mp' => 64,
    'bp' => 29,
  ),
  522 => 
  array (
    'name' => 'Add Greater C. D. Extended',
    'damage' => 0,
    'mp' => 110,
    'bp' => 110,
  ),
  523 => 
  array (
    'name' => 'Add Birds Improved',
    'damage' => 190,
    'mp' => 75,
    'bp' => 22,
  ),
  524 => 
  array (
    'name' => 'Add Iron Defense Improved',
    'damage' => 0,
    'mp' => 70,
    'bp' => 31,
  ),
  526 => 
  array (
    'name' => 'Add Dark Spirit Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  527 => 
  array (
    'name' => 'Add Scepter Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  528 => 
  array (
    'name' => 'Add Shield Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  529 => 
  array (
    'name' => 'Add Scepter Pet Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  530 => 
  array (
    'name' => 'Add Dark Spirit C. D. Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  531 => 
  array (
    'name' => 'Add Scepter Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  532 => 
  array (
    'name' => 'Add Shield Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  533 => 
  array (
    'name' => 'Add Defense By Leadership',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  534 => 
  array (
    'name' => 'Add Dark Spirit E. D. Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  535 => 
  array (
    'name' => 'Add Pet Durability Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  536 => 
  array (
    'name' => 'Add Dark Spirit Attack Speed',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  538 => 
  array (
    'name' => 'Add Dark Spirit D. D. Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  539 => 
  array (
    'name' => 'Add Dark Spirit I. D. Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  549 => 
  array (
    'name' => 'Add RF Wing Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  550 => 
  array (
    'name' => 'Add RF Wing Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  551 => 
  array (
    'name' => 'Add Large Ring Blower Improved',
    'damage' => 0,
    'mp' => 10,
    'bp' => 0,
  ),
  552 => 
  array (
    'name' => 'Add Upper Beast Improved',
    'damage' => 0,
    'mp' => 10,
    'bp' => 0,
  ),
  554 => 
  array (
    'name' => 'Add Large Ring Blower Enhanced',
    'damage' => 0,
    'mp' => 10,
    'bp' => 0,
  ),
  555 => 
  array (
    'name' => 'Add Upper Beast Enhanced',
    'damage' => 0,
    'mp' => 10,
    'bp' => 0,
  ),
  556 => 
  array (
    'name' => 'Add Defense Success Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  557 => 
  array (
    'name' => 'Add Weapon Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  558 => 
  array (
    'name' => 'Add Chain Driver Improved',
    'damage' => 0,
    'mp' => 22,
    'bp' => 22,
  ),
  559 => 
  array (
    'name' => 'Add Dark Side Improved',
    'damage' => 0,
    'mp' => 84,
    'bp' => 0,
  ),
  560 => 
  array (
    'name' => 'Add Dragon Lore Improved',
    'damage' => 0,
    'mp' => 60,
    'bp' => 33,
  ),
  561 => 
  array (
    'name' => 'Add Dragon Lore Enhanced',
    'damage' => 0,
    'mp' => 66,
    'bp' => 36,
  ),
  562 => 
  array (
    'name' => 'Add Chain Driver Enhanced',
    'damage' => 0,
    'mp' => 24,
    'bp' => 22,
  ),
  563 => 
  array (
    'name' => 'Add Dark Side Enhanced',
    'damage' => 0,
    'mp' => 92,
    'bp' => 0,
  ),
  564 => 
  array (
    'name' => 'Add Dragon Slayer Improved',
    'damage' => 0,
    'mp' => 110,
    'bp' => 110,
  ),
  565 => 
  array (
    'name' => 'Add Blood Howling',
    'damage' => 0,
    'mp' => 100,
    'bp' => 200,
  ),
  566 => 
  array (
    'name' => 'Add Dragon Slayer Enhanced',
    'damage' => 0,
    'mp' => 121,
    'bp' => 121,
  ),
  567 => 
  array (
    'name' => 'Add Blood Howling Improved',
    'damage' => 0,
    'mp' => 110,
    'bp' => 220,
  ),
  568 => 
  array (
    'name' => 'Add Glove Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  569 => 
  array (
    'name' => 'Add Greater D. S. Rate Improved',
    'damage' => 0,
    'mp' => 55,
    'bp' => 11,
  ),
  571 => 
  array (
    'name' => 'Add Glove Mastery',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  572 => 
  array (
    'name' => 'Add Greater D. S. Rate Enhanced',
    'damage' => 0,
    'mp' => 60,
    'bp' => 12,
  ),
  573 => 
  array (
    'name' => 'Add Fitness Improved',
    'damage' => 0,
    'mp' => 55,
    'bp' => 11,
  ),
  578 => 
  array (
    'name' => 'Add Item Durability Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  579 => 
  array (
    'name' => 'Add Defense Success Rate PvP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  580 => 
  array (
    'name' => 'Add Max SD',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  581 => 
  array (
    'name' => 'Add MP Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  582 => 
  array (
    'name' => 'Add Poison Resistance',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  583 => 
  array (
    'name' => 'Add Item Durability Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  584 => 
  array (
    'name' => 'Add SD Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  585 => 
  array (
    'name' => 'Add HP Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  586 => 
  array (
    'name' => 'Add Lightning Resistance',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  587 => 
  array (
    'name' => 'Add Defense',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  588 => 
  array (
    'name' => 'Add BP Recovery Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  589 => 
  array (
    'name' => 'Add Ice Resistance',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  590 => 
  array (
    'name' => 'Add Item Durability Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  591 => 
  array (
    'name' => 'Add Defense Success Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  593 => 
  array (
    'name' => 'Add Armor Set Bonus',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  594 => 
  array (
    'name' => 'Add Reflect Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  595 => 
  array (
    'name' => 'Add Energy',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  596 => 
  array (
    'name' => 'Add Vitality',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  597 => 
  array (
    'name' => 'Add Agility',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  598 => 
  array (
    'name' => 'Add Strength',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  599 => 
  array (
    'name' => 'Add Attack Success Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  600 => 
  array (
    'name' => 'Add Max HP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  601 => 
  array (
    'name' => 'Add Max MP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  602 => 
  array (
    'name' => 'Add Max BP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  603 => 
  array (
    'name' => 'Add Attack Success Rate PvP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  604 => 
  array (
    'name' => 'Add MP Consumption Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  605 => 
  array (
    'name' => 'Add Hunt SD',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  606 => 
  array (
    'name' => 'Add Hunt HP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  607 => 
  array (
    'name' => 'Add Min Physi Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  608 => 
  array (
    'name' => 'Add Hunt MP',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  609 => 
  array (
    'name' => 'Add Max Physi Damage',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  610 => 
  array (
    'name' => 'Add Critical Damage Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  611 => 
  array (
    'name' => 'Add Restore MP Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  612 => 
  array (
    'name' => 'Add Restore HP Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  613 => 
  array (
    'name' => 'Add Excellent Damage Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  614 => 
  array (
    'name' => 'Add Double Damage Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  615 => 
  array (
    'name' => 'Add Ignore Defense Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  616 => 
  array (
    'name' => 'Add Restore SD Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
  617 => 
  array (
    'name' => 'Add Triple Damage Rate',
    'damage' => 0,
    'mp' => 0,
    'bp' => 0,
  ),
);
