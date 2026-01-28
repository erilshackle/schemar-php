<?php

namespace Schemar\Orm\Query;

final class SqlBuilder
{
    private string $table;
    private array $wheres = [];
    private array $bindings = [];
    private ?int $limit = null;
    private ?int $offset = null;

    public function __construct(string $table)
    {
        $this->table = $table;
    }

    public function where(string $column, string $operator, mixed $value): self
    {
        $clone = clone $this;

        $param = ':p' . count($clone->bindings);
        $clone->wheres[] = "{$column} {$operator} {$param}";
        $clone->bindings[$param] = $value;

        return $clone;
    }

    public function whereNull(string $column): self
    {
        $clone = clone $this;
        $clone->wheres[] = "{$column} IS NULL";
        return $clone;
    }

    public function limit(int $limit): self
    {
        $clone = clone $this;
        $clone->limit = $limit;
        return $clone;
    }

    public function offset(int $offset): self
    {
        $clone = clone $this;
        $clone->offset = $offset;
        return $clone;
    }

    public function toSql(): string
    {
        $sql = "SELECT * FROM {$this->table}";

        if ($this->wheres) {
            $sql .= ' WHERE ' . implode(' AND ', $this->wheres);
        }

        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
        }

        if ($this->offset !== null) {
            $sql .= " OFFSET {$this->offset}";
        }

        return $sql;
    }

    public function bindings(): array
    {
        return $this->bindings;
    }
}
