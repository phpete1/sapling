<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Integrations;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

abstract readonly class EsvIntegration
{
    protected function client(): PendingRequest
    {
        return Http::baseUrl(config()->string('esv.url'))
            ->withToken(config()->string('esv.key'), 'Token')
            ->timeout(config()->integer('esv.timeout'))
            ->retry(config()->integer('esv.retries'));
    }
}
