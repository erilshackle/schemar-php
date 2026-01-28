<?php

namespace Schemar\Orm\Model;

final class RelationBag
{
    private array $relations = [];

    public function get(string $name): mixed
    {
        return $this->relations[$name] ?? null;
    }

    public function set(string $name, mixed $value): void
    {
        $this->relations[$name] = $value;
    }

    public function all(): array
    {
        return $this->relations;
    }
}
