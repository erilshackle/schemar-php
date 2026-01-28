<?php

namespace Schemar\Orm\Model;

use Schemar\Orm\Query\ModelQuery;
use Schemar\Orm\Relation\Relation as OrmRelation;
use Schemar\Orm\Relations\Relation;

abstract class AbstractModel
{
    use PersistenceTrait;

     protected static string $table;
    protected static string $primaryKey = 'id';
    protected AttributeBag $attributes;
    protected RelationBag $relations;
    protected bool $exists = false;

    public function __construct(array $attributes = [])
    {
        $this->attributes = new AttributeBag($attributes);
        $this->relations = new RelationBag();
    }

    public function attributes(): AttributeBag
    {
        return $this->attributes;
    }

    public function exists(): bool
    {
        return $this->exists;
    }

        public static function table(): string
    {
        return static::$table;
    }

    public static function primaryKey(): string
    {
        return static::$primaryKey;
    }


    public function __get(string $key)
    {
        if ($this->attributes()->all()[$key] ?? false) {
            return $this->attributes()->get($key);
        }

        if ($this->relations()->all()[$key] ?? false) {
            return $this->relations()->get($key);
        }

        if (method_exists($this, $key)) {
            $relation = $this->$key();

            if (!$relation instanceof OrmRelation) {
                throw new \RuntimeException("Relation {$key} must return Relation instance");
            }

            $result = $relation instanceof \Schemar\Orm\Relations\BelongsTo
                ? $relation->query()->first()
                : $relation->query()->get();

            $this->relations()->set($key, $result);
            return $result;
        }

        return null;
    }

    public function relations(): RelationBag
    {
        return $this->relations;
    }

    public function setRelation(string $name, mixed $value): void
    {
        $this->relations()->set($name, $value);
    }

    public static function query(): ModelQuery
    {
        return new ModelQuery(static::class);
    }
}
