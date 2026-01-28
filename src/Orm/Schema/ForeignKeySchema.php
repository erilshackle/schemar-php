<?php

namespace Schemar\Orm\Schema;

final class ForeignKeySchema
{
    public function __construct(
        public readonly string $column,
        public readonly string $referencedTable,
        public readonly string $referencedColumn,
    ) {}
}
