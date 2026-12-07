<?php

declare(strict_types=1);

use Modules\VerseJournal\Http\Requests\ShowVerseRequest;

it('lets every visitor through', function (): void {
    expect(new ShowVerseRequest()->authorize())->toBeTrue();
});

it('has no input to validate', function (): void {
    expect(new ShowVerseRequest()->rules())->toBe([]);
});
