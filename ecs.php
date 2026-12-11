<?php

declare(strict_types=1);

use Symplify\EasyCodingStandard\Config\ECSConfig;
use Zing\CodingStandard\Set\ECSSetList;

return ECSConfig::configure()
    ->withSets([ECSSetList::PHP_82, ECSSetList::CUSTOM])
    ->withParallel()
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests', __DIR__ . '/ecs.php', __DIR__ . '/rector.php'])
    ->withSkip([
        \PHP_CodeSniffer\Standards\Generic\Sniffs\Metrics\CyclomaticComplexitySniff::class => [
            __DIR__ . '/src/OssServiceProvider.php',
        ],
        \PhpCsFixer\Fixer\FunctionNotation\StaticLambdaFixer::class => [__DIR__ . '/src/OssServiceProvider.php'],
    ]);

