<?php

namespace Schemar\Orm\Query;

use Schemar\Orm\Database\ConnectionRegistry;
use Schemar\Orm\Model\AbstractModel;
use PDO;
use RuntimeException;

final class ModelQuery
{
    private SqlBuilder $builder;
    protected array $with = [];

    /**
     * @param class-string<AbstractModel> $model
     */
    public function __construct(
        private string $model,
        ?SqlBuilder $builder = null
    ) {
        $this->builder = $builder ?? new SqlBuilder($model::table());
    }

    public function with(string|array $relations): static
    {
        foreach ((array) $relations as $relation) {
            $this->with[] = $relation;
        }
        return $this;
    }

    public function where(string $column, string $operator, mixed $value): self
    {
        return new self(
            $this->model,
            $this->builder->where($column, $operator, $value)
        );
    }

    public function whereNull(string $column): self
    {
        return new self(
            $this->model,
            $this->builder->whereNull($column)
        );
    }

    public function limit(int $limit): self
    {
        return new self(
            $this->model,
            $this->builder->limit($limit)
        );
    }

    public function offset(int $offset): self
    {
        return new self(
            $this->model,
            $this->builder->offset($offset)
        );
    }

    public function first(): ?AbstractModel
    {
        return $this->limit(1)->get()[0] ?? null;
    }

    /**
     * @return AbstractModel[]
     */
    public function get(): array
    {
        $pdo = ConnectionRegistry::get();
        $stmt = $pdo->prepare($this->builder->toSql());
        $stmt->execute($this->builder->bindings());

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $models = ResultHydrator::hydrate($this->model, $rows);

        if ($this->with) {
            EagerLoader::load($models, $this->with);
        }

        return $models;
    }

    public function insert(array $attributes): int
    {
        $pdo = ConnectionRegistry::get();

        $columns = array_keys($attributes);
        $placeholders = array_map(fn($col) => ":$col", $columns);

        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->model::table(),
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = $pdo->prepare($sql);
        $stmt->execute($attributes);

        return (int) $pdo->lastInsertId();
    }

    public function update(array $attributes): int
    {
        $primaryKey = $this->model::primaryKey();

        if (!isset($attributes[$primaryKey])) {
            throw new RuntimeException("Primary key '$primaryKey' is required for update.");
        }

        $setColumns = array_filter(array_keys($attributes), fn($col) => $col !== $primaryKey);
        if (!$setColumns) return 0;

        $set = implode(', ', array_map(fn($col) => "$col = :$col", $setColumns));

        $sql = sprintf(
            "UPDATE %s SET %s WHERE %s = :_pk",
            $this->model::table(),
            $set,
            $primaryKey
        );

        $bindings = [];
        foreach ($setColumns as $col) {
            $bindings[$col] = $attributes[$col];
        }
        $bindings['_pk'] = $attributes[$primaryKey];

        $pdo = ConnectionRegistry::get();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($bindings);

        return $stmt->rowCount();
    }

    public function delete(array $criteria): int
    {
        if (empty($criteria)) {
            throw new RuntimeException("Delete requires at least one condition.");
        }

        $where = implode(' AND ', array_map(fn($col) => "$col = :$col", array_keys($criteria)));
        $sql = sprintf("DELETE FROM %s WHERE %s", $this->model::table(), $where);

        $pdo = ConnectionRegistry::get();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($criteria);

        return $stmt->rowCount();
    }
}
