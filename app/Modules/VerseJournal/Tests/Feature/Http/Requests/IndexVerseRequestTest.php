<?php

declare(strict_types=1);

use Modules\VerseJournal\Http\Requests\IndexVerseRequest;

it('lets every visitor through', function (): void {
    expect(new IndexVerseRequest()->authorize())->toBeTrue();
});

it('has no input to validate', function (): void {
    expect(new IndexVerseRequest()->rules())->toBe([]);
});
