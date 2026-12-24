<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ResolvesQuestionOwner;
use App\Models\Question;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Validator;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Lists the check-questions belonging to a lesson or reading comprehension text, identified by its owner (lesson slug or reading_comprehension_id).')]
class ListQuestionsTool extends Tool
{
    use ResolvesQuestionOwner;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = Validator::validate($request->all(), $this->questionOwnerRules());

        $knowledgeItemId = $this->resolveOwnerKnowledgeItemId($validated);

        $questions = Question::query()
            ->where('knowledge_item_id', $knowledgeItemId)
            ->with('options:id,question_id,text,is_correct')
            ->get()
            ->map(fn (Question $question) => [
                'id' => $question->id,
                'type' => $question->type,
                'question' => $question->question,
                'correct_answer' => $question->correct_answer,
                'options' => $question->options->map(fn ($option) => [
                    'text' => $option->text,
                    'is_correct' => $option->is_correct,
                ])->all(),
            ])
            ->all();

        return Response::structured(['questions' => $questions]);
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'lesson' => $schema->string()
                ->description('Slug of the lesson to list questions for. Mutually exclusive with reading_comprehension_id.'),
            'reading_comprehension_id' => $schema->integer()
                ->description('Id of the reading comprehension text to list questions for. Mutually exclusive with lesson.'),
        ];
    }
}
