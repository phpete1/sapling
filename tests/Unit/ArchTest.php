<?php

declare(strict_types=1);

use Composer\Autoload\ClassLoader;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\ValidatorAwareRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Finder\Finder;

/**
 * The App namespace for a type folder (such as Rules, or Http/Requests), plus
 * the matching namespace in every module that has that folder, keyed by directory.
 *
 * Built from the folders that exist, because Pest's wildcard namespaces
 * error when a module doesn't have the folder.
 *
 * @return array<string, string>
 */
function typeNamespaces(string $folder): array
{
    $psr4 = array_values(ClassLoader::getRegisteredLoaders())[0]->getPrefixesPsr4();
    $subNamespace = str_replace('/', '\\', $folder);
    $namespaces = [];

    foreach ($psr4['App\\'] ?? [] as $root) {
        $namespaces[realpath($root).'/'.$folder] = 'App\\'.$subNamespace.'\\';
    }

    foreach ($psr4['Modules\\'] ?? [] as $root) {
        $moduleRoot = realpath($root);

        foreach (glob($moduleRoot.'/*/'.$folder, GLOB_ONLYDIR) ?: [] as $directory) {
            $module = str($directory)->after($moduleRoot.'/')->before('/')->toString();
            $namespaces[$directory] = 'Modules\\'.$module.'\\'.$subNamespace.'\\';
        }
    }

    return $namespaces;
}

/**
 * Every class in a type folder (such as Integrations) in the app and its modules.
 * Uses Finder, not the File facade, because this runs before the app boots.
 *
 * @return list<class-string>
 */
function typeClasses(string $folder): array
{
    $classes = [];

    foreach (typeNamespaces($folder) as $directory => $namespace) {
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
 * Every class in App\Integrations and in each module's Integrations namespace.
 *
 * @return list<class-string>
 */
function integrationClasses(): array
{
    return typeClasses('Integrations');
}

/**
 * Every class in the App namespace and in every module. Uses Finder, not the
 * File facade, because this runs before the app boots.
 *
 * @return list<class-string>
 */
function appClasses(): array
{
    $psr4 = array_values(ClassLoader::getRegisteredLoaders())[0]->getPrefixesPsr4();
    $appRoots = array_filter(array_map(realpath(...), $psr4['App\\'] ?? []));
    $moduleRoots = array_filter(array_map(realpath(...), $psr4['Modules\\'] ?? []));
    $classes = [];

    $roots = [
        ...array_map(fn (string $root): array => [$root, 'App\\'], $appRoots),
        ...array_map(fn (string $root): array => [$root, 'Modules\\'], $moduleRoots),
    ];

    foreach ($roots as [$root, $namespace]) {
        foreach (Finder::create()->files()->name('*.php')->in($root) as $file) {
            // Modules live inside app/, so skip them while scanning the App namespace.
            $isModuleFile = $namespace === 'App\\' && array_any(
                $moduleRoots,
                fn (string $moduleRoot): bool => str_starts_with($file->getRealPath(), $moduleRoot.'/'),
            );

            // Only load files that declare a class, so route files and the like aren't run.
            $declaresClass = preg_match(
                '/^(?:(?:final|abstract|readonly)\s+)*class\s+'.preg_quote($file->getBasename('.php'), '/').'\b/m',
                $file->getContents(),
            ) === 1;

            if ($isModuleFile || ! $declaresClass) {
                continue;
            }

            /** @var class-string $class */
            $class = $namespace.str($file->getRelativePathname())->beforeLast('.php')->replace('/', '\\')->toString();
            $classes[] = $class;
        }
    }

    return $classes;
}

/**
 * Every abstract class in the app and its modules.
 *
 * @return list<class-string>
 */
function abstractClasses(): array
{
    return array_values(array_filter(
        appClasses(),
        fn (string $class): bool => new ReflectionClass($class)->isAbstract(),
    ));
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
// Abstract classes are the one exception to the strict preset: it bans abstract
// classes, requires final, and bans the protected methods they may share with
// their child classes. The tests below still hold them to the rest of it.
arch()->preset()->strict()->ignoring(abstractClasses());
arch()->preset()->security();
arch()->preset()->laravel();

arch('abstract classes use strict types and strict equality')
    ->expect(abstractClasses())
    ->toUseStrictTypes()
    ->toUseStrictEquality();

test('classes have no protected properties, except abstract classes', function (): void {
    $violations = [];

    foreach (appClasses() as $class) {
        $reflection = new ReflectionClass($class);

        if ($reflection->isAbstract()) {
            continue;
        }

        foreach ($reflection->getProperties(ReflectionProperty::IS_PROTECTED) as $property) {
            if ($property->getDeclaringClass()->getName() === $class) {
                $violations[] = $class.'::$'.$property->getName();
            }
        }
    }

    expect($violations)->toBeEmpty('These properties must be public or private, not protected: '.implode(', ', $violations));
});

/**
 * Every class in the stateless type folders (actions, queries, rulesets, rule
 * classes and integrations) that can be readonly. A class can't be readonly
 * when it extends a class that isn't readonly, other than one of these classes
 * (which must be readonly itself), or when it implements a framework
 * interface that writes to it after it's created, such as DataAwareRule.
 *
 * @return list<class-string>
 */
function statelessClasses(): array
{
    $classes = [
        ...typeClasses('Actions'),
        ...typeClasses('Queries'),
        ...typeClasses('Rulesets'),
        ...typeClasses('Rules'),
        ...typeClasses('Integrations'),
    ];

    $settableInterfaces = [DataAwareRule::class, ValidatorAwareRule::class];

    return array_values(array_filter($classes, function (string $class) use ($classes, $settableInterfaces): bool {
        $reflection = new ReflectionClass($class);
        $parent = $reflection->getParentClass();

        $extendsMutableClass = $parent !== false
            && ! $parent->isReadOnly()
            && ! in_array($parent->getName(), $classes, true);

        $isWrittenToByFramework = array_any(
            $settableInterfaces,
            fn (string $interface): bool => $reflection->implementsInterface($interface),
        );

        return ! $extendsMutableClass && ! $isWrittenToByFramework;
    }));
}

test('stateless classes are readonly', function (): void {
    $violations = array_values(array_filter(
        statelessClasses(),
        fn (string $class): bool => ! new ReflectionClass($class)->isReadOnly(),
    ));

    expect($violations)->toBeEmpty('These classes must be readonly: '.implode(', ', $violations));
});

arch('data classes are final, readonly and have the Data suffix')
    ->expect(array_values(typeNamespaces('Data')))
    ->toBeFinal()
    ->toBeReadonly()
    ->toHaveSuffix('Data');

arch('sprintf is not used in the app or its modules')
    ->expect('sprintf')
    ->not->toBeUsedIn(['App', 'Modules']);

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

arch('form requests extend FormRequest and have the Request suffix')
    ->expect(array_values(typeNamespaces('Http/Requests')))
    ->toExtend(FormRequest::class)
    ->toHaveSuffix('Request');

test('form requests have something to validate or authorise', function (): void {
    $violations = array_values(array_filter(
        typeClasses('Http/Requests'),
        function (string $class): bool {
            if (new ReflectionClass($class)->isAbstract()) {
                return false;
            }

            $request = new $class();

            // Laravel resolves both methods through the container, and treats
            // a missing authorize() as allowing everyone. A method that throws
            // without a real request needs one, so it isn't empty.
            try {
                $rules = method_exists($request, 'rules') ? app()->call([$request, 'rules']) : [];
                $authorized = method_exists($request, 'authorize') ? app()->call([$request, 'authorize']) : true;
            } catch (Throwable) {
                return false;
            }

            return $rules === [] && $authorized === true;
        },
    ));

    expect($violations)->toBeEmpty('These requests have nothing to validate or authorise, so remove them: '.implode(', ', $violations));
});
