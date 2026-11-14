<?php

namespace MUCRM\engine\inertia;

/**
 * Prop incluída mesmo em partial reload (ex.: errors).
 */
final class always_prop
{
    public function __construct(private mixed $value)
    {
    }

    public function resolve(): mixed
    {
        $value = $this->value;

        return $value instanceof \Closure ? $value() : $value;
    }
}
