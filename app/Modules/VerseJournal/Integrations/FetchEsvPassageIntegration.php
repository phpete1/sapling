<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Integrations;

final readonly class FetchEsvPassageIntegration extends EsvIntegration
{
    /**
     * Fetch the plain text of a passage, without references, verse numbers,
     * footnotes, headings or the short "(ESV)" copyright. The views and
     * commands show the ESV mark and the full notice themselves.
     *
     * @return array<array-key, mixed>
     */
    public function handle(string $reference): array
    {
        /** @var array<array-key, mixed> */
        return $this->client()
            ->get('passage/text/', [
                'q' => $reference,
                'include-passage-references' => 'false',
                'include-verse-numbers' => 'false',
                'include-first-verse-numbers' => 'false',
                'include-footnotes' => 'false',
                'include-headings' => 'false',
                'include-short-copyright' => 'false',
            ])
            ->throw()
            ->json();
    }
}
