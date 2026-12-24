<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateQuestionTool;
use App\Mcp\Tools\DeleteQuestionTool;
use App\Mcp\Tools\GetQuestionTool;
use App\Mcp\Tools\ListQuestionsTool;
use App\Mcp\Tools\UpdateQuestionTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Question Server')]
#[Version('0.0.1')]
#[Instructions('Browse and edit check-questions attached to lessons or reading comprehension texts. Questions are identified by their id; their owner is identified by a lesson slug or a reading_comprehension_id. Multiple-choice questions carry options with one or more marked correct; free-text questions carry a single correct_answer.')]
class QuestionServer extends Server
{
    protected array $tools = [
        ListQuestionsTool::class,
        GetQuestionTool::class,
        CreateQuestionTool::class,
        UpdateQuestionTool::class,
        DeleteQuestionTool::class,
    ];
}
