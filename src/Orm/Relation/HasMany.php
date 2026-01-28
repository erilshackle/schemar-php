<?php

namespace Schemar\Orm\Relations;

use Schemar\Orm\Query\ModelQuery;
use Schemar\Orm\Relation\Relation;

final class HasMany extends Relation
{
    public function __construct(
        object $parent,
        private string $relatedModel,
        private string $foreignKey,
        private string $localKey = 'id'
    ) {
        parent::__construct($parent);
    }

    public function query(): ModelQuery
    {
        $localValue = $this->parent->{$this->localKey};

        return $this->relatedModel::query()
            ->where($this->foreignKey, '=', $localValue);
    }
}
