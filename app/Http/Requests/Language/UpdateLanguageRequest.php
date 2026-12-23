<?php

namespace App\Http\Requests\Language;

use App\Concerns\LanguageValidationRules;
use App\Models\Language;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read Language $language
 */
class UpdateLanguageRequest extends FormRequest
{
    use LanguageValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Language $language */
        $language = $this->route('language');

        return $this->languageRules($language->id);
    }
}
