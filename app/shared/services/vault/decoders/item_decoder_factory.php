<?php

namespace MUCRM\shared\services\vault\decoders;

use MUCRM\shared\services\vault\contracts\item_decoder_interface;

/**
 * Escolhe o decodificador de item pelo tipo de servidor: OLD/97D/99I usam old_item_decoder; o
 * resto, new_item_decoder.
 */
class item_decoder_factory
{
    /** Decodificador para o tipo de servidor informado. */
    public static function make(string $serverType): item_decoder_interface
    {
        return match (strtoupper($serverType)) {
            'OLD', '97D', '99I' => new old_item_decoder(),
            default => new new_item_decoder(),
        };
    }
}
