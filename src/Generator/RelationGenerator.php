<?php

namespace Schemar\Generator;

use Schemar\Orm\Schema\TableSchema;
use Schemar\Orm\Schema\RelationSchema;
use Schemar\Orm\Support\Naming;

final class RelationGenerator
{
    /**
     * @param TableSchema[] $tables
     * @return TableSchema[]
     */
    public function generate(array $tables): array
    {
        $map = [];
        foreach ($tables as $table) {
            $map[$table->name] = $table;
        }

        foreach ($tables as $table) {
            foreach ($table->foreignKeys as $fk) {
                // belongsTo
                $table->relations[] = new RelationSchema(
                    type: 'belongsTo',
                    name: Naming::singular($fk->referencedTable),
                    targetModel: Naming::className($fk->referencedTable),
                    localKey: $fk->column,
                    foreignKey: $fk->referencedColumn
                );

                // hasMany (inverse)
                if (isset($map[$fk->referencedTable])) {
                    $map[$fk->referencedTable]->relations[] = new RelationSchema(
                        type: 'hasMany',
                        name: $table->name,
                        targetModel: Naming::className($table->name),
                        localKey: $fk->referencedColumn,
                        foreignKey: $fk->column
                    );
                }
            }
        }

        return $tables;
    }
}
