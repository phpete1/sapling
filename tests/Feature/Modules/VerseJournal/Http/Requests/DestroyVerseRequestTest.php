<?php

declare(strict_types=1);

use Modules\VerseJournal\Http\Requests\DestroyVerseRequest;

it('lets every visitor through', function (): void {
    expect(new DestroyVerseRequest()->authorize())->toBeTrue();
});

it('has no input to validate', function (): void {
    expect(new DestroyVerseRequest()->rules())->toBe([]);
});
