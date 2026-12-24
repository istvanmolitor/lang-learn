<?php

namespace App\Http\Controllers;

use App\Http\Requests\Question\StoreTestSubmissionRequest;
use App\Models\KnowledgeItem;
use App\Models\Question;
use Illuminate\Http\JsonResponse;

class QuestionTestController extends Controller
{
    /**
     * Grade the given answers against a knowledge item's questions.
     */
    public function store(StoreTestSubmissionRequest $request, KnowledgeItem $knowledgeItem): JsonResponse
    {
        $questions = $knowledgeItem->questions()->with('options')->get()->keyBy('id');

        /** @var array<int, array{question_id: int, option_id?: int|null, answer?: string|null}> $answers */
        $answers = $request->validated('answers');

        $results = collect($answers)
            ->map(function (array $answer) use ($questions): array {
                /** @var Question $question */
                $question = $questions->get($answer['question_id']);
                $correctOption = $question->options->firstWhere('is_correct', true);

                return [
                    'question_id' => $question->id,
                    'correct' => $this->isCorrect($question, $answer),
                    'correct_answer' => $question->correct_answer,
                    'correct_option_id' => $correctOption?->id,
                ];
            })
            ->values();

        return response()->json([
            'results' => $results,
            'score' => $results->where('correct', true)->count(),
            'total' => $results->count(),
        ]);
    }

    /**
     * Determine whether the given answer is correct for the question.
     *
     * @param  array{question_id: int, option_id?: int|null, answer?: string|null}  $answer
     */
    private function isCorrect(Question $question, array $answer): bool
    {
        return match ($question->type) {
            Question::TYPE_MULTIPLE_CHOICE => $this->isSelectedOptionCorrect($question, $answer['option_id'] ?? null),
            Question::TYPE_FREE_TEXT => $question->matchesAnswer($answer['answer'] ?? ''),
            default => false,
        };
    }

    /**
     * Determine whether the selected option for a multiple-choice question is correct.
     */
    private function isSelectedOptionCorrect(Question $question, ?int $optionId): bool
    {
        $option = $question->options->firstWhere('id', $optionId);

        return $option !== null && $option->is_correct;
    }
}
