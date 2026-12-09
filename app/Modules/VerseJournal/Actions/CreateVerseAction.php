<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Actions;

use Illuminate\Support\Arr;
use Modules\VerseJournal\Data\CreateVerseData;
use Modules\VerseJournal\Integrations\FetchEsvPassageIntegration;
use Modules\VerseJournal\Models\Verse;

final readonly class CreateVerseAction
{
    public function __construct(private FetchEsvPassageIntegration $fetchEsvPassage) {}

    public function handle(CreateVerseData $data): void
    {
        $passage = $this->fetchEsvPassage->handle($data->book->reference($data->chapter, $data->verse));

        Verse::query()->create([...$data->toArray(), 'text' => mb_trim(Arr::string($passage, 'passages.0'))]);
    }
}
