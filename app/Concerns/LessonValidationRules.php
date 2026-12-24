<?php

namespace App\Concerns;

use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait LessonValidationRules
{
    /**
     * Get the validation rules used to validate lessons.
     *
     * @return array<string, ValidationRule|array<int, ValidationRule|array<mixed>|string>|string>
     */
    protected function lessonRules(?int $lessonId = null): array
    {
        return [
            'language_id' => ['required', 'integer', Rule::exists(Language::class, 'id')],
            'slug' => [
                'required',
                'string',
                'max:255',
                $lessonId === null
                    ? Rule::unique(Lesson::class)
                    : Rule::unique(Lesson::class)->ignore($lessonId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'level_id' => ['required', 'integer', Rule::exists(Level::class, 'id')],
            'position' => ['nullable', 'integer', 'min:0'],
            'content' => ['required', 'string'],
            'prerequisite_ids' => ['array'],
            'prerequisite_ids.*' => [
                'integer',
                Rule::exists(Lesson::class, 'id'),
                Rule::notIn([$lessonId]),
            ],
        ];
    }
}
