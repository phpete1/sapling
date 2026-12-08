<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector;
use Rector\DeadCode\Rector\MethodCall\RemoveNullArgOnNullDefaultParamRector;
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
        // Every controller method takes its own form request, which validates
        // and authorises just by being resolved, even if the body never reads it.
        RemoveUnusedPublicMethodParameterRector::class => [
            __DIR__.'/app/Http/Controllers/*',
            __DIR__.'/app/Modules/*/Http/Controllers/*',
        ],
        // Config requires every env() call to declare its default, including null.
        RemoveNullArgOnNullDefaultParamRector::class => [
            __DIR__.'/config/*',
            __DIR__.'/app/Modules/*/config/*',
        ],
    ]);
