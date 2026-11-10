<?php

/*
 * Vencedores dos eventos do site. Preenchimento MANUAL.
 * Aqui ficam só os dados. Os cards são escritos à mão nas views e cada um busca os seus dados
 * com events_handler::champion('chave'). Linha nova aqui não cria card nenhum.
 *
 *  - 'type'  : 'char' (personagem) ou 'guild'.
 *  - 'name'  : nome do vencedor, exatamente como está no jogo (eventos de 1 vencedor).
 *  - 'names' : lista de vencedores (eventos de time). Cada posição é uma vaga: deixe '' para "A definir".
 *  - 'hint'  : texto do ícone (i) ao lado do título.
 *
 * Avatar do personagem e escudo da guild são buscados no banco pelo nome.
 */

return [
    'rei_do_mu' => [
        'title' => 'Rei do Mu',
        'type'  => 'char',
        'name'  => '',
        'hint'  => 'Vencedor do último evento Rei do Mu',
    ],
    'battle_guild' => [
        'title' => 'Battle Guild',
        'type'  => 'guild',
        'name'  => '',
        'hint'  => 'Guild campeã da última Battle Guild',
    ],
    'trio_pvp' => [
        'title' => 'Trio PvP',
        'type'  => 'char',
        'names' => ['', '', ''],
    ],
    'dupla_pvp' => [
        'title' => 'Dupla PvP',
        'type'  => 'char',
        'names' => ['', ''],
    ],
];
