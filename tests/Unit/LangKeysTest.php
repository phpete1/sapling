<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

/**
 * Every PHP lang file in the root lang folder and in each module's lang folder.
 *
 * @return list<string>
 */
function langFiles(): array
{
    $directories = array_values(array_filter(
        [base_path('lang'), ...glob(app_path('Modules/*/lang'), GLOB_ONLYDIR) ?: []],
        is_dir(...),
    ));

    $files = [];

    foreach (Finder::create()->files()->name('*.php')->in($directories) as $file) {
        $files[] = $file->getRealPath();
    }

    return $files;
}

/**
 * Every key in a lang array, at every level of nesting, as a dotted path.
 *
 * @param  array<array-key, mixed>  $lines
 * @return list<string>
 */
function langKeys(array $lines, string $prefix = ''): array
{
    $keys = [];

    foreach ($lines as $key => $value) {
        $path = $prefix.$key;
        $keys[] = $path;

        if (is_array($value)) {
            $keys = [...$keys, ...langKeys($value, $path.'.')];
        }
    }

    return $keys;
}

test('lang keys are never split into singular and plural forms', function (): void {
    $violations = [];

    foreach (langFiles() as $file) {
        /** @var array<array-key, mixed> $lines */
        $lines = require $file;

        foreach (langKeys($lines) as $key) {
            if (str($key)->afterLast('.')->endsWith(['_singular', '_plural', '_one', '_many'])) {
                $violations[] = str($file)->after(base_path().'/')->toString().': '.$key;
            }
        }
    }

    expect($violations)->toBeEmpty('Use one key with pluralisation syntax and trans_choice() instead of: '.implode(', ', $violations));
});
