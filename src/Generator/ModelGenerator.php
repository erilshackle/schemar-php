<?php

namespace Schemar\Generator;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Schemar\Orm\Schema\TableSchema;
use Schemar\Orm\Support\Naming;
use Schemar\Orm\Support\TypeMapper;

final class ModelGenerator
{
    private Environment $twig;

    public function __construct(
        private string $outputDir,
        private string $namespace,
        private string $baseSuffix,
        private Writer $writer,
    ) {
        $loader = new FilesystemLoader(__DIR__ . '/../../templates');
        $this->twig = new Environment($loader);
    }

    /**
     * @param TableSchema[] $tables
     */
    public function generate(array $tables): void
    {
        foreach ($tables as $table) {
            $this->generateModel($table);
        }
    }

    private function generateModel(TableSchema $table): void
    {
        $class = Naming::className($table->name);
        $base  = $class . $this->baseSuffix;

        $basePath  = "{$this->outputDir}/{$base}.php";
        $finalPath = "{$this->outputDir}/{$class}.php";

        $context = [
            'namespace' => $this->namespace,
            'table'     => $table,
            'class'     => $class,
            'base'      => $base,
            'types'     => TypeMapper::class,
        ];

        // BASE (sempre sobrescreve)
        $baseCode = $this->twig->render('model.base.php.twig', $context);
        $this->writer->write($basePath, $baseCode, true);

        // FINAL (só cria se não existir)
        if (!file_exists($finalPath)) {
            $finalCode = $this->twig->render('model.final.php.twig', $context);
            $this->writer->write($finalPath, $finalCode, false);
        }
    }
}
