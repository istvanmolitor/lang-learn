<?php

namespace App\Concerns;

use App\Models\KnowledgeItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $knowledge_item_id
 *
 * @mixin Model
 */
trait HasKnowledgeItem
{
    /**
     * @return BelongsTo<KnowledgeItem, $this>
     */
    public function knowledgeItem(): BelongsTo
    {
        return $this->belongsTo(KnowledgeItem::class);
    }
}
