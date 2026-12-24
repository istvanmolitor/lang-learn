<?php

namespace App\Models;

use Database\Factories\KnowledgeItemReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $knowledge_item_id
 * @property int $user_id
 * @property string $difficulty
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['knowledge_item_id', 'user_id', 'difficulty'])]
class KnowledgeItemReview extends Model
{
    /** @use HasFactory<KnowledgeItemReviewFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<KnowledgeItem, $this>
     */
    public function knowledgeItem(): BelongsTo
    {
        return $this->belongsTo(KnowledgeItem::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
