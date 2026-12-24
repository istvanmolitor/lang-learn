<?php

namespace App\Http\Requests\ReadingComprehension;

use App\Concerns\ReadingComprehensionValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReadingComprehensionRequest extends FormRequest
{
    use ReadingComprehensionValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->readingComprehensionRules();
    }
}
