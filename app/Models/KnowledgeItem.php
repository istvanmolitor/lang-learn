<?php

namespace App\Models;

use Database\Factories\KnowledgeItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 */
class KnowledgeItem extends Model
{
    /** @use HasFactory<KnowledgeItemFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * @return HasMany<Card, $this>
     */
    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }

    /**
     * @return HasMany<Lesson, $this>
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * @return HasMany<ReadingComprehension, $this>
     */
    public function readingComprehensions(): HasMany
    {
        return $this->hasMany(ReadingComprehension::class);
    }

    /**
     * @return HasMany<Question, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    /**
     * @return HasMany<KnowledgeItemReview, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(KnowledgeItemReview::class);
    }
}
