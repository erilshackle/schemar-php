<?php

namespace Schemar\Config;

use Exception;
use RuntimeException;
use Symfony\Component\Yaml\Yaml;

final class Config
{
    private array $config;

    public function __construct(string $path)
    {
        if (!file_exists($path)) {
            throw new RuntimeException("Config file not found: {$path}");
        }

        $this->config = $this->load($path);
    }

    public function database(): array
    {
        return $this->config['database'] ?? [];
    }

    public function guard(): array
    {
        return $this->config['guard'] ?? [];
    }

    public function baseClassSuffix(): string
    {
        return $this->config['generation']['base_class_suffix'] ?? 'Base';
    }

    private function load(string $path): array
    {
        try {
            $data = Yaml::parseFile($path);

            if (!is_array($data)) {
                throw new RuntimeException("Invalid YAML config");
            }
        } catch (Exception $e) {
            throw new Exception("Error parsing YAML config: " . $e->getMessage());
        }

        return $this->resolveEnv($data);
    }

    private function resolveEnv(array $config): array
    {
        array_walk_recursive($config, function (&$value) {
            if (is_string($value) && preg_match('/^env\((.+)\)$/', $value, $m)) {
                $value = $_ENV[$m[1]] ?? getenv($m[1]) ?? null;
            }
        });

        return $config;
    }
}
