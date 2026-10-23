<?php

namespace MUCRM\engine\inertia;

/**
 * Prop omitida na visita inicial e listada em deferredProps.
 * O cliente pede o valor logo em seguida, num partial reload.
 */
final class defer_prop
{
    public function __construct(
        private \Closure $callback,
        private string $group = 'default',
    ) {
    }

    public function group(): string
    {
        return $this->group !== '' ? $this->group : 'default';
    }

    public function resolve(): mixed
    {
        return ($this->callback)();
    }
}
