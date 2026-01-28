<?php

namespace Schemar\Introspector;

use PDO;
use Schemar\Orm\Schema\TableSchema;
use Schemar\Orm\Schema\PropertySchema;
use Schemar\Orm\Schema\ForeignKeySchema;
use Schemar\Orm\Support\Guard;
use Schemar\Orm\Support\TypeMapper;

final class MysqlIntrospector
{
    public function __construct(
        private PDO $pdo,
        private Guard $guard,
        private string $database,
    ) {}

    /**
     * @return TableSchema[]
     */
    public function tables(): array
    {
        $tables = [];

        $stmt = $this->pdo->prepare(
            "SELECT TABLE_NAME
             FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = :db"
        );
        $stmt->execute(['db' => $this->database]);

        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $table) {
            if ($this->guard->ignoreTable($table)) {
                continue;
            }

            $tables[] = $this->describeTable($table);
        }

        return $tables;
    }

    private function describeTable(string $table): TableSchema
    {
        $properties = [];
        $primaryKey = null;

        // Columns
        $stmt = $this->pdo->prepare(
            "SELECT *
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = :db AND TABLE_NAME = :table"
        );
        $stmt->execute([
            'db'    => $this->database,
            'table'=> $table
        ]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
            if ($this->guard->ignoreColumn($table, $col['COLUMN_NAME'])) {
                continue;
            }

            $isPrimary = $col['COLUMN_KEY'] === 'PRI';
            if ($isPrimary) {
                $primaryKey = $col['COLUMN_NAME'];
            }

            $properties[] = new PropertySchema(
                name: $col['COLUMN_NAME'],
                dbType: $col['COLUMN_TYPE'],
                phpType: TypeMapper::php($col['DATA_TYPE'], $col['IS_NULLABLE'] === 'YES'),
                nullable: $col['IS_NULLABLE'] === 'YES',
                primary: $isPrimary,
                autoIncrement: str_contains($col['EXTRA'], 'auto_increment'),
                default: $col['COLUMN_DEFAULT']
            );
        }

        // Foreign Keys
        $foreignKeys = $this->foreignKeys($table);

        return new TableSchema(
            name: $table,
            properties: $properties,
            primaryKey: $primaryKey,
            foreignKeys: $foreignKeys,
            relations: [] // será preenchido no passo 2
        );
    }

    /**
     * @return ForeignKeySchema[]
     */
    private function foreignKeys(string $table): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT
                COLUMN_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = :db
               AND TABLE_NAME = :table
               AND REFERENCED_TABLE_NAME IS NOT NULL"
        );

        $stmt->execute([
            'db' => $this->database,
            'table' => $table
        ]);

        return array_map(
            fn ($row) => new ForeignKeySchema(
                column: $row['COLUMN_NAME'],
                referencedTable: $row['REFERENCED_TABLE_NAME'],
                referencedColumn: $row['REFERENCED_COLUMN_NAME']
            ),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }
}
