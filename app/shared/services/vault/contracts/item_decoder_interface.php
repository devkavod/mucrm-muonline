<?php

namespace MUCRM\shared\services\vault\contracts;

/**
 * Contrato dos decodificadores de item: transformam o hex de um slot do baú em dados do item.
 *
 * Implementações: old_item_decoder (itens de 10 bytes, temporadas antigas) e new_item_decoder (16
 * bytes).
 */
interface item_decoder_interface
{
    /**
     * Decodifica a string Hexadecimal do item em um array estruturado
     *
     * @param string $slotHex
     * @return array|null
     */
    public function decode(string $slotHex): ?array;
}
