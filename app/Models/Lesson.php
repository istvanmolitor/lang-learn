<?php

namespace App\Models;

use App\Concerns\HasKnowledgeItem;
use Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $language_id
 * @property int $knowledge_item_id
 * @property int|null $level_id
 * @property string $slug
 * @property string $title
 * @property int $position
 * @property string $content
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['language_id', 'knowledge_item_id', 'level_id', 'slug', 'title', 'position', 'content'])]
class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory, HasKnowledgeItem;

    /**
     * The language this lesson teaches.
     *
     * @return BelongsTo<Language, $this>
     */
    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    /**
     * The CEFR level of this lesson.
     *
     * @return BelongsTo<Level, $this>
     */
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    /**
     * The lessons that must be completed before this one.
     *
     * @return BelongsToMany<Lesson, $this>
     */
    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            Lesson::class,
            'lesson_prerequisites',
            'lesson_id',
            'prerequisite_id',
        );
    }

    /**
     * The lessons that require this one as a prerequisite.
     *
     * @return BelongsToMany<Lesson, $this>
     */
    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(
            Lesson::class,
            'lesson_prerequisites',
            'prerequisite_id',
            'lesson_id',
        );
    }
}
