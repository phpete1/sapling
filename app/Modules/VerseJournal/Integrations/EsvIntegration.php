<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Integrations;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

abstract readonly class EsvIntegration
{
    /**
     * @throws RuntimeException when no ESV API key is set
     */
    protected function client(): PendingRequest
    {
        if (blank(config('esv.key'))) {
            throw new RuntimeException('The ESV API key is not set. Set ESV_KEY in .env.');
        }

        return Http::baseUrl(config()->string('esv.url'))
            ->withToken(config()->string('esv.key'), 'Token')
            ->timeout(config()->integer('esv.timeout'))
            ->retry(config()->integer('esv.retries'));
    }
}
