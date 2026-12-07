<?php

declare(strict_types=1);

use Composer\Autoload\ClassLoader;
use Illuminate\Contracts\Validation\ValidationRule;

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

arch()->preset()->php();
arch()->preset()->strict();
arch()->preset()->security();
arch()->preset()->laravel();

arch('rule classes implement ValidationRule')
    ->expect(array_values(typeNamespaces('Rules')))
    ->toImplement(ValidationRule::class);
