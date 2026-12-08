<?php

declare(strict_types=1);

use Modules\VerseJournal\Http\Requests\CreateVerseRequest;

it('lets every visitor through', function (): void {
    expect(new CreateVerseRequest()->authorize())->toBeTrue();
});

it('has no input to validate', function (): void {
    expect(new CreateVerseRequest()->rules())->toBe([]);
});
