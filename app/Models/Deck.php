<?php

namespace App\Models;

use Database\Factories\DeckFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property int|null $front_language_id
 * @property int|null $back_language_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'front_language_id', 'back_language_id'])]
class Deck extends Model
{
    /** @use HasFactory<DeckFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsToMany<Card, $this>
     */
    public function cards(): BelongsToMany
    {
        return $this->belongsToMany(Card::class);
    }

    /**
     * The language the front of each card in this deck is written in.
     *
     * @return BelongsTo<Language, $this>
     */
    public function frontLanguage(): BelongsTo
    {
        return $this->belongsTo(Language::class, 'front_language_id');
    }

    /**
     * The language the back of each card in this deck is written in.
     *
     * @return BelongsTo<Language, $this>
     */
    public function backLanguage(): BelongsTo
    {
        return $this->belongsTo(Language::class, 'back_language_id');
    }
}
