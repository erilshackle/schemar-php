<?php

namespace Schemar\Orm\Schema;

final class RelationSchema
{
    public function __construct(
        public readonly string $type, // hasMany | belongsTo | hasOne
        public readonly string $name,
        public readonly string $targetModel,
        public readonly string $localKey,
        public readonly string $foreignKey,
    ) {}
}
