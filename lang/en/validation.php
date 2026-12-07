<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Validation Language Lines
|--------------------------------------------------------------------------
|
| Overrides for Laravel's built-in validation lines. Anything not set here
| falls back to the framework's own lang/en/validation.php.
|
| Rule::enum() only reads the global "enum" line. It never looks at
| "custom.{attribute}.enum", so the override has to live here. With the
| attribute "book" this reads "That book doesn't exist."
|
*/

return [

    'enum' => "That :attribute doesn't exist.",

];
