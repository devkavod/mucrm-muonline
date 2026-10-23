<?php

namespace MUCRM\engine\inertia;

/**
 * Prop avaliada só quando o cliente pede num partial reload.
 * No primeiro HTML/JSON ela não vai no payload.
 */
final class lazy_prop
{
    public function __construct(private \Closure $callback)
    {
    }

    public function resolve(): mixed
    {
        return ($this->callback)();
    }
}
