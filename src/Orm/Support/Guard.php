<?php

namespace Schemar\Orm\Support;

final class Guard
{
    private array $tables = [];
    private array $columns = [];

    public function __construct(array $config)
    {
        $this->tables  = $config['tables'] ?? [];
        $this->columns = $config['columns'] ?? [];
    }

    public function ignoreTable(string $table): bool
    {
        return in_array($table, $this->tables, true);
    }

    public function ignoreColumn(string $table, string $column): bool
    {
        return in_array($column, $this->columns[$table] ?? [], true);
    }
}
