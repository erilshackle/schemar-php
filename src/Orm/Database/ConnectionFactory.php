<?php

namespace Schemar\Orm\Database;

use PDO;
use RuntimeException;

final class ConnectionFactory
{
    public static function make(array $config): PDO
    {
        if (!empty($config['callback'])) {
            return self::fromCallback($config['callback']);
        }

        return self::fromConfig($config);
    }

    private static function fromCallback(string $callable): PDO
    {
        if (!is_callable($callable)) {
            throw new RuntimeException("Database callback is not callable");
        }

        $pdo = call_user_func($callable);

        if (!$pdo instanceof PDO) {
            throw new RuntimeException("Callback must return PDO");
        }

        return $pdo;
    }

    private static function fromConfig(array $config): PDO
    {
        $dsn = sprintf(
            "%s:host=%s;port=%s;dbname=%s",
            $config['driver'],
            $config['host'],
            $config['port'],
            $config['name']
        );

        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }
}
