<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\VerseJournal\Data\UpdateVerseData;
use Modules\VerseJournal\Rulesets\UpdateVerseRuleset;

final class UpdateVerseRequest extends FormRequest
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
        return resolve(UpdateVerseRuleset::class)->handle();
    }

    public function toData(): UpdateVerseData
    {
        return UpdateVerseData::fromArray($this->validated());
    }
}
