<?php

namespace App\Http\Requests\Lesson;

use App\Concerns\LessonValidationRules;
use App\Models\Lesson;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read Lesson $lesson
 */
class UpdateLessonRequest extends FormRequest
{
    use LessonValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Lesson $lesson */
        $lesson = $this->route('lesson');

        return $this->lessonRules($lesson->id);
    }
}
