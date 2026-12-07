<?php

declare(strict_types=1);

use Composer\Autoload\ClassLoader;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Finder\Finder;

/**
 * The App namespace for a type folder (such as Rules), plus the matching
 * namespace in every module that has that folder, keyed by directory.
 *
 * Built from the folders that exist, because Pest's wildcard namespaces
 * error when a module doesn't have the folder.
 *
 * @return array<string, string>
 */
function typeNamespaces(string $folder): array
{
    $psr4 = array_values(ClassLoader::getRegisteredLoaders())[0]->getPrefixesPsr4();
    $namespaces = [];

    foreach ($psr4['App\\'] ?? [] as $root) {
        $namespaces[realpath($root).'/'.$folder] = 'App\\'.$folder.'\\';
    }

    foreach ($psr4['Modules\\'] ?? [] as $root) {
        foreach (glob(realpath($root).'/*/'.$folder, GLOB_ONLYDIR) ?: [] as $directory) {
            $namespaces[$directory] = 'Modules\\'.basename(dirname($directory)).'\\'.$folder.'\\';
        }
    }

    return $namespaces;
}

/**
 * Every class in App\Integrations and in each module's Integrations namespace.
 * Uses Finder, not the File facade, because this runs before the app boots.
 *
 * @return list<class-string>
 */
function integrationClasses(): array
{
    $classes = [];

    foreach (typeNamespaces('Integrations') as $directory => $namespace) {
        if (! is_dir($directory)) {
            continue;
        }

        foreach (Finder::create()->files()->name('*.php')->in($directory) as $file) {
            /** @var class-string $class */
            $class = $namespace.str($file->getRelativePathname())->beforeLast('.php')->replace('/', '\\')->toString();
            $classes[] = $class;
        }
    }

    return $classes;
}

/**
 * The abstract service base classes, such as EsvIntegration.
 *
 * @return list<class-string>
 */
function integrationBaseClasses(): array
{
    return array_values(array_filter(
        integrationClasses(),
        fn (string $class): bool => new ReflectionClass($class)->isAbstract(),
    ));
}

arch()->preset()->php();
// Abstract integration base classes are the one exception to the strict preset:
// they're abstract and share the HTTP client through a protected method.
arch()->preset()->strict()->ignoring(integrationBaseClasses());
arch()->preset()->security();
arch()->preset()->laravel();

arch('rule classes implement ValidationRule')
    ->expect(array_values(typeNamespaces('Rules')))
    ->toImplement(ValidationRule::class);

arch('integrations have the Integration suffix')
    ->expect(array_values(typeNamespaces('Integrations')))
    ->toHaveSuffix('Integration');

arch('integrations use strict types and strict equality')
    ->expect(array_values(typeNamespaces('Integrations')))
    ->toUseStrictTypes()
    ->toUseStrictEquality();

arch('only integrations use the Http facade')
    ->expect(Http::class)
    ->toOnlyBeUsedIn(array_values(typeNamespaces('Integrations')));

test('concrete integrations are final and extend an abstract service base class', function (): void {
    $baseClasses = integrationBaseClasses();

    $violations = array_values(array_filter(
        integrationClasses(),
        function (string $class) use ($baseClasses): bool {
            $reflection = new ReflectionClass($class);
            $parent = $reflection->getParentClass();

            if ($reflection->isAbstract()) {
                return false;
            }

            return ! $reflection->isFinal()
                || $parent === false
                || ! in_array($parent->getName(), $baseClasses, true);
        },
    ));

    expect($violations)->toBeEmpty('These integrations must be final and extend an abstract service base class: '.implode(', ', $violations));
});
