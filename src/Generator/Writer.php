<?php

namespace Schemar\Generator;

use RuntimeException;

final class Writer
{
    public function write(string $path, string $content, bool $overwrite): void
    {
        if (file_exists($path) && !$overwrite) {
            return;
        }

        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        file_put_contents($path, $content);
    }
}
