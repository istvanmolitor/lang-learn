<?php

namespace App\Http\Controllers;

use App\Http\Requests\Card\StoreCardReviewRequest;
use App\Models\Card;
use App\Models\KnowledgeItemReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CardReviewController extends Controller
{
    /**
     * Log how difficult the user found the given card.
     */
    public function store(StoreCardReviewRequest $request, Card $card): JsonResponse
    {
        Gate::authorize('view', $card);

        KnowledgeItemReview::query()->create([
            'knowledge_item_id' => $card->knowledge_item_id,
            'user_id' => Auth::id(),
            'difficulty' => $request->validated('difficulty'),
        ]);

        return response()->json(status: 201);
    }
}
