<?php


namespace Schemar\Orm\Schema;

final class PropertySchema
{
    public function __construct(
        public readonly string $name,
        public readonly string $dbType,
        public readonly string $phpType,
        public readonly bool $nullable,
        public readonly bool $primary,
        public readonly bool $autoIncrement,
        public readonly mixed $default,
    ) {}
}
