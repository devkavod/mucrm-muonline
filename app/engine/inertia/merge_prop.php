<?php

namespace MUCRM\engine\inertia;

/**
 * Marca a prop para o cliente concatenar (mergeProps) em vez de substituir.
 */
final class merge_prop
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
