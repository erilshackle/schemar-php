<?php

namespace Schemar\Orm\Query;

use Schemar\Orm\Model\AbstractModel;

final class ResultHydrator
{
    /**
     * @param class-string<AbstractModel> $model
     * @return AbstractModel[]
     */
    public static function hydrate(string $model, array $rows): array
    {
        return array_map(function (array $row) use ($model) {
            /** @var AbstractModel $instance */
            $instance = new $model($row);

            // 🔑 ponto crítico
            $instance->attributes()->markAsPersisted();

            return $instance;
        }, $rows);
    }
}
