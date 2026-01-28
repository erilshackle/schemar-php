<?php

namespace Schemar\Orm\Model;

final class AttributeBag
{
    private array $attributes = [];
    private array $original = [];

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
        $this->original = $attributes;
    }

    public function get(string $key): mixed
    {
        return $this->attributes[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->attributes[$key] = $value;
    }

    public function all(): array
    {
        return $this->attributes;
    }

    public function getDirty(): array
    {
        return array_diff_assoc($this->attributes, $this->original);
    }

    public function isDirty(): bool
    {
        return $this->getDirty() !== [];
    }

    public function markAsPersisted(): void
    {
        $this->original = $this->attributes;
    }
}
