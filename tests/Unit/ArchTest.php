<?php

declare(strict_types=1);

use Illuminate\Contracts\Validation\ValidationRule;

arch()->preset()->php();
arch()->preset()->strict();
arch()->preset()->security();
arch()->preset()->laravel();

arch('rule classes implement ValidationRule')
    ->expect(['App\Rules\\', 'Modules\*\Rules\\'])
    ->toImplement(ValidationRule::class);
