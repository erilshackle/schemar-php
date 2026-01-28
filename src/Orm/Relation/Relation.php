<?php

namespace Schemar\Orm\Relation;

use Schemar\Orm\Query\ModelQuery;

abstract class Relation
{
    public function __construct(
        protected object $parent,
        // protected string $target,
        // protected string $localKey,
        // protected string $foreignKey
    ) {}

    abstract public function query(): ModelQuery;
}
