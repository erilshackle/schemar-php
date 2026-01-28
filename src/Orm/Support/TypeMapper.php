<?php
namespace Schemar\Orm\Support;

final class TypeMapper
{
    public static function php(string $sqlType, bool $nullable): string
    {
        $map = [
            'int' => 'int',
            'tinyint' => 'int',
            'varchar' => 'string',
            'text' => 'string',
            'datetime' => '\DateTimeImmutable',
            'timestamp' => '\DateTimeImmutable',
            'bool' => 'bool',
        ];

        foreach ($map as $db => $php) {
            if (str_starts_with($sqlType, $db)) {
                return $nullable ? "?{$php}" : $php;
            }
        }

        return 'mixed';
    }
}
