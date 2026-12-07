<?php

declare(strict_types=1);

use Modules\VerseJournal\Http\Requests\EditVerseRequest;

it('lets every visitor through', function (): void {
    expect(new EditVerseRequest()->authorize())->toBeTrue();
});

it('has no input to validate', function (): void {
    expect(new EditVerseRequest()->rules())->toBe([]);
});
