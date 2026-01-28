<?php


namespace Schemar\Orm\Query;

use Schemar\Orm\Relations\BelongsTo;
use Schemar\Orm\Relations\HasMany;
use RuntimeException;

final class EagerLoader
{
    public static function load(array $models, array $relations): void
    {
        if (!$models) {
            return;
        }

        foreach ($relations as $relationName) {
            self::loadRelation($models, $relationName);
        }
    }

    private static function loadRelation(array $models, string $name): void
    {
        $first = $models[0];

        if (!method_exists($first, $name)) {
            throw new RuntimeException("Relation {$name} not defined");
        }

        $relation = $first->$name();

        match (true) {
            $relation instanceof BelongsTo => self::belongsTo($models, $name),
            $relation instanceof HasMany   => self::hasMany($models, $name),
            default => throw new RuntimeException("Unsupported relation type")
        };
    }

    private static function belongsTo(array $models, string $name): void
    {
        $relation = $models[0]->$name();

        $fk = $relation->foreignKey;
        $owner = $relation->ownerKey;
        $related = $relation->relatedModel;

        $ids = array_unique(array_filter(
            array_map(fn($m) => $m->$fk, $models)
        ));

        if (!$ids) return;

        $relatedModels = $related::query()
            ->whereIn($owner, $ids)
            ->get();

        $map = [];
        foreach ($relatedModels as $rm) {
            $map[$rm->$owner] = $rm;
        }

        foreach ($models as $m) {
            $m->setRelation($name, $map[$m->$fk] ?? null);
        }
    }

    private static function hasMany(array $models, string $name): void
    {
        $relation = $models[0]->$name();

        $fk = $relation->foreignKey;
        $local = $relation->localKey;
        $related = $relation->relatedModel;

        $ids = array_unique(
            array_map(fn($m) => $m->$local, $models)
        );

        $relatedModels = $related::query()
            ->whereIn($fk, $ids)
            ->get();

        $grouped = [];
        foreach ($relatedModels as $rm) {
            $grouped[$rm->$fk][] = $rm;
        }

        foreach ($models as $m) {
            $m->setRelation($name, $grouped[$m->$local] ?? []);
        }
    }
}
