<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector;
use Rector\Php85\Rector\Property\AddOverrideAttributeToOverriddenPropertiesRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/bootstrap/app.php',
        __DIR__.'/bootstrap/providers.php',
    ])
    // Rector's binary sets memory_limit to -1 on startup, so `php -d` can't cap it.
    // This runs after that and is passed on to the parallel workers.
    ->withMemoryLimit('2G')
    ->withPhpSets()
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        privatization: true,
    )
    ->withSkip([
        '*/tests/*',
        '*/Tests/*',
        AddOverrideAttributeToOverriddenPropertiesRector::class,
        // A form request validates and authorises just by being resolved, so a
        // controller can take one even if the body never reads it.
        RemoveUnusedPublicMethodParameterRector::class => [
            __DIR__.'/app/Http/Controllers/*',
            __DIR__.'/app/Modules/*/Http/Controllers/*',
        ],
    ]);
