<?php

namespace App\Models;

use App\Concerns\HasKnowledgeItem;
use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $knowledge_item_id
 * @property string $type
 * @property string $question
 * @property string|null $correct_answer
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['knowledge_item_id', 'type', 'question', 'correct_answer'])]
class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory, HasKnowledgeItem;

    public const TYPE_MULTIPLE_CHOICE = 'multiple_choice';

    public const TYPE_FREE_TEXT = 'free_text';

    /**
     * @return HasMany<QuestionOption, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class);
    }

    /**
     * Determine whether a free-text answer matches the stored correct answer.
     *
     * Trimmed, case-insensitive comparison — intentionally loose since this
     * is a language-learning app, not an exact-grading tool.
     */
    public function matchesAnswer(string $answer): bool
    {
        return $this->correct_answer !== null
            && Str::lower(trim($answer)) === Str::lower(trim($this->correct_answer));
    }
}
