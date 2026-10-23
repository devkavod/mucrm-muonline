<?php

namespace MUCRM\engine\eloquent\relations;

use ArrayObject;
use JsonSerializable;
use Stringable;

class collection extends ArrayObject implements Stringable, JsonSerializable
{
    public function __construct(mixed $items = [])
    {
        // Garante chaves numéricas sequenciais logo no nascimento
        parent::__construct(array_values((array) $items));
    }

    public function __toString(): string
    {
        return $this->to_json();
    }

    /**
     * Suporte nativo para json_encode($collection)
     */
    public function jsonSerialize(): array
    {
        return $this->getArrayCopy();
    }

    public function to_json(int $options = 0): string
    {
        return json_encode($this->jsonSerialize(), $options);
    }

    public function get_items(): array
    {
        return $this->getArrayCopy();
    }

    public function is_empty(): bool
    {
        return $this->count() === 0;
    }

    public function is_not_empty(): bool
    {
        return !$this->is_empty();
    }

    /**
     * Helper interno para ler propriedades independentemente de ser Array ou Objeto.
     */
    protected function value_retriever(mixed $item, string $key): mixed
    {
        if (is_object($item)) {
            return $item->$key ?? null;
        }

        return is_array($item) ? ($item[$key] ?? null) : null;
    }

    public function drop(?string $childRelation = null): void
    {
        $nextRelation = null;

        if ($childRelation && str_contains($childRelation, '.')) {
            [$currentRelation, $nextRelation] = explode('.', $childRelation, 2);
        } else {
            $currentRelation = $childRelation;
        }

        foreach ($this as $item) {
            if ($currentRelation && is_object($item) && method_exists($item, $currentRelation)) {
                $item->$currentRelation()->drop($nextRelation);
            }

            if (is_object($item) && method_exists($item, 'delete')) {
                $item->delete();
            }
        }
    }

    public function each(callable $callback): self
    {
        foreach ($this as $item) {
            $callback($item);
        }

        return $this;
    }

    public function pluck(string $column): array
    {
        return array_map(fn ($item) => $this->value_retriever($item, $column), $this->getArrayCopy());
    }

    public function filter(callable $callback): self
    {
        return new self(array_values(array_filter($this->getArrayCopy(), $callback)));
    }

    public function map(callable $callback): self
    {
        return new self(array_map($callback, $this->getArrayCopy()));
    }

    public function group_by(string $column): array
    {
        $grouped = [];

        foreach ($this as $item) {
            $key = $this->value_retriever($item, $column);

            if ($key !== null) {

                $grouped[(string)$key][] = $item;
            }
        }

        return array_map(fn ($group) => new self($group), $grouped);
    }

    public function sum(string $column): float|int
    {
        return array_sum($this->pluck($column));
    }

    public function avg(string $column): float|int
    {
        $count = $this->count();

        return $count > 0 ? $this->sum($column) / $count : 0;
    }

    public function first(?callable $callback = null)
    {
        if ($callback === null) {
            return $this->count() > 0 ? $this->getArrayCopy()[0] : null;
        }

        foreach ($this as $item) {
            if ($callback($item)) {
                return $item;
            }
        }

        return null;
    }

    public function last(?callable $callback = null)
    {
        $data = $this->getArrayCopy();

        if ($callback === null) {
            return $this->count() > 0 ? end($data) : null;
        }

        for ($i = count($data) - 1; $i >= 0; $i--) {
            if ($callback($data[$i])) {
                return $data[$i];
            }
        }

        return null;
    }

    public function implode(string $column, string $glue = ', '): string
    {
        return implode($glue, array_filter($this->pluck($column)));
    }

    public function take(int $limit): self
    {
        return new self(array_slice($this->getArrayCopy(), 0, $limit));
    }

    public function sort_by(string $column, string $direction = 'asc'): self
    {
        $data      = $this->getArrayCopy();
        $direction = strtolower($direction);

        usort($data, function ($a, $b) use ($column, $direction) {

            $valA = $this->value_retriever($a, $column) ?? 0;
            $valB = $this->value_retriever($b, $column) ?? 0;

            if ($valA == $valB) {
                return 0;
            }

            if ($direction === 'desc') {
                return ($valA < $valB) ? 1 : -1;
            }

            return ($valA > $valB) ? 1 : -1;
        });

        return new self(array_values($data));
    }
}
