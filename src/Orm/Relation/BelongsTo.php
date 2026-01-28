<?php

namespace Schemar\Orm\Relations;

use Schemar\Orm\Query\ModelQuery;
use Schemar\Orm\Relation\Relation;

final class BelongsTo extends Relation
{
    public function __construct(
        object $parent,
        private string $relatedModel,
        private string $foreignKey,
        private string $ownerKey = 'id'
    ) {
        parent::__construct($parent);
    }

    public function query(): ModelQuery
    {
        $fkValue = $this->parent->{$this->foreignKey};

        return $this->relatedModel::query()
            ->where($this->ownerKey, '=', $fkValue)
            ->limit(1);
    }
}
