<?php

namespace App\Models;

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
 * @property string $slug
 * @property string $title
 * @property string $level
 * @property int $position
 * @property string $content
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['language_id', 'slug', 'title', 'level', 'position', 'content'])]
class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory;

    /**
     * The CEFR levels lessons can be written for, in ascending order.
     *
     * @var list<string>
     */
    public const LEVELS = ['A1', 'A2', 'B1', 'B2'];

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
