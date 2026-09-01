<?php

declare(strict_types = 1);

namespace MUCRM\engine\http\web;

/**
 * Registro fluente de rotas.
 */
final class route
{
    /** @param array<string, mixed> $route */
    public function __construct(private array &$route)
    {
    }

    public function name(string $name): self
    {
        $this->route['name'] = $name;

        return $this;
    }

    /** @param class-string $middleware */
    public function middleware(string $middleware): self
    {
        $this->route['middleware'][] = $middleware;

        return $this;
    }
}
