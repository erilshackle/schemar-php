<?php

namespace Schemar\Orm\Schema;

final class ColumnSchema
{
    public function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly bool $nullable,
        public readonly mixed $default,
        public readonly bool $primary,
    ) {}
}
