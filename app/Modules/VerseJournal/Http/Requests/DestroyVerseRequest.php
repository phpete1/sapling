<?php

declare(strict_types=1);

namespace Modules\VerseJournal\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class DestroyVerseRequest extends FormRequest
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
        return [];
    }
}
