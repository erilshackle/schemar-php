<?php

namespace Schemar\Orm\Database;

use PDO;
use RuntimeException;

final class ConnectionRegistry
{
    private static ?PDO $pdo = null;

    public static function set(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }

    public static function get(): PDO
    {
        if (!self::$pdo) {
            throw new RuntimeException('Database connection not set');
        }

        return self::$pdo;
    }
}
