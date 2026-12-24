<?php

namespace App\Models;

use App\Concerns\HasKnowledgeItem;
use Database\Factories\ReadingComprehensionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $language_id
 * @property int $knowledge_item_id
 * @property string $title
 * @property string $content
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['language_id', 'knowledge_item_id', 'title', 'content'])]
class ReadingComprehension extends Model
{
    /** @use HasFactory<ReadingComprehensionFactory> */
    use HasFactory, HasKnowledgeItem;

    /**
     * The language this text is written in.
     *
     * @return BelongsTo<Language, $this>
     */
    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }
}
