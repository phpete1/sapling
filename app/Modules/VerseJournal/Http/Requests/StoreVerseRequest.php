<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\VerseJournal\Data\CreateVerseData;
use Modules\VerseJournal\Rulesets\CreateVerseRuleset;

final class StoreVerseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return resolve(CreateVerseRuleset::class)->handle();
    }

    public function toData(): CreateVerseData
    {
        return CreateVerseData::fromArray($this->validated());
    }
}
