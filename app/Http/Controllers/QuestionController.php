<?php

namespace App\Http\Controllers;

use App\Http\Requests\Question\StoreQuestionRequest;
use App\Http\Requests\Question\UpdateQuestionRequest;
use App\Models\KnowledgeItem;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class QuestionController extends Controller
{
    /**
     * Store a newly created question for a knowledge item.
     */
    public function store(StoreQuestionRequest $request, KnowledgeItem $knowledgeItem): RedirectResponse
    {
        Gate::authorize('create', Question::class);

        DB::transaction(function () use ($request, $knowledgeItem): void {
            $question = $knowledgeItem->questions()->create([
                ...$request->safe()->except('options'),
            ]);

            $this->syncOptions($question, $request->safe()->array('options'));
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Question added.')]);

        return back();
    }

    /**
     * Update the specified question.
     */
    public function update(UpdateQuestionRequest $request, Question $question): RedirectResponse
    {
        Gate::authorize('update', $question);

        DB::transaction(function () use ($request, $question): void {
            $question->update($request->safe()->except('options'));

            $question->options()->delete();

            $this->syncOptions($question, $request->safe()->array('options'));
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Question updated.')]);

        return back();
    }

    /**
     * Remove the specified question.
     */
    public function destroy(Question $question): RedirectResponse
    {
        Gate::authorize('delete', $question);

        $question->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Question deleted.')]);

        return back();
    }

    /**
     * Replace a question's options with the given set, for multiple-choice questions.
     *
     * @param  array<int, array{text: string, is_correct?: bool}>  $options
     */
    private function syncOptions(Question $question, array $options): void
    {
        if ($question->type !== Question::TYPE_MULTIPLE_CHOICE) {
            return;
        }

        foreach ($options as $option) {
            $question->options()->create([
                'text' => $option['text'],
                'is_correct' => (bool) ($option['is_correct'] ?? false),
            ]);
        }
    }
}
