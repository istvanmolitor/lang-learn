<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lesson\StoreLessonReviewRequest;
use App\Models\KnowledgeItemReview;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LessonReviewController extends Controller
{
    /**
     * Log how difficult the user found the given lesson.
     */
    public function store(StoreLessonReviewRequest $request, Lesson $lesson): JsonResponse
    {
        KnowledgeItemReview::query()->create([
            'knowledge_item_id' => $lesson->knowledge_item_id,
            'user_id' => Auth::id(),
            'difficulty' => $request->validated('difficulty'),
        ]);

        return response()->json(status: 201);
    }
}
