<?php

namespace Schemar\Orm\Support;

final class Naming
{
    public static function className(string $table): string
    {
        return str_replace(' ', '', ucwords(str_replace('_', ' ', self::singular($table))));
    }

    public static function singular(string $value): string
    {
        return preg_replace('/s$/', '', $value);
    }
}
