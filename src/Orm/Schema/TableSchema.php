<?php

namespace Schemar\Orm\Schema;

final class TableSchema
{
   
    /**
     * @param PropertySchema[] $properties
     * @param ForeignKeySchema[] $foreignKeys
     */
    public function __construct(
        public readonly string $name,
        public readonly array $properties,
        public readonly ?string $primaryKey,
        public readonly array $foreignKeys = [],
        public readonly array $relations = [],
    ) {}
}
