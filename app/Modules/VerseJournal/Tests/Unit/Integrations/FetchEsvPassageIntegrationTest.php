<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Modules\VerseJournal\Integrations\FetchEsvPassageIntegration;

beforeEach(function (): void {
    config(['esv.url' => 'https://api.esv.org/v3', 'esv.key' => 'secret', 'esv.retries' => 1]);
});

it('returns the raw response data', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response([
        'canonical' => 'John 3:16',
        'passages' => ["For God so loved the world\n\n"],
    ])]);

    $passage = resolve(FetchEsvPassageIntegration::class)->handle('John 3:16');

    expect($passage)->toBe([
        'canonical' => 'John 3:16',
        'passages' => ["For God so loved the world\n\n"],
    ]);
});

it('asks for the bare text of the passage with the API token', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['passages' => ['For God so loved the world']])]);

    resolve(FetchEsvPassageIntegration::class)->handle('John 3:16');

    Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Token secret')
        && str_starts_with($request->url(), 'https://api.esv.org/v3/passage/text/')
        && $request->data() === [
            'q' => 'John 3:16',
            'include-passage-references' => 'false',
            'include-verse-numbers' => 'false',
            'include-first-verse-numbers' => 'false',
            'include-footnotes' => 'false',
            'include-headings' => 'false',
            'include-short-copyright' => 'false',
        ]);
});

it('throws when the API responds with an error', function (): void {
    Http::fake(['api.esv.org/v3/passage/text/*' => Http::response(['detail' => 'Invalid token.'], 401)]);

    resolve(FetchEsvPassageIntegration::class)->handle('John 3:16');
})->throws(RequestException::class);

it('throws without calling the API when no API key is set', function (?string $key): void {
    config(['esv.key' => $key]);
    Http::fake();

    expect(fn () => resolve(FetchEsvPassageIntegration::class)->handle('John 3:16'))
        ->toThrow(RuntimeException::class, 'The ESV API key is not set. Set ESV_KEY in .env.');

    Http::assertNothingSent();
})->with([
    'empty key' => [''],
    'unset key' => [null],
]);
