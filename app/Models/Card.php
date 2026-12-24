<?php

namespace App\Models;

use App\Concerns\HasKnowledgeItem;
use Database\Factories\CardFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $knowledge_item_id
 * @property string $front
 * @property string $back
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['knowledge_item_id', 'front', 'back'])]
class Card extends Model
{
    /** @use HasFactory<CardFactory> */
    use HasFactory, HasKnowledgeItem;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsToMany<Deck, $this>
     */
    public function decks(): BelongsToMany
    {
        return $this->belongsToMany(Deck::class);
    }
}
