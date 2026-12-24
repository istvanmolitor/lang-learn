<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateLessonTool;
use App\Mcp\Tools\DeleteLessonTool;
use App\Mcp\Tools\GetLessonTool;
use App\Mcp\Tools\ListLessonsTool;
use App\Mcp\Tools\UpdateLessonTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Lesson Server')]
#[Version('0.0.1')]
#[Instructions('Browse and edit the language-lesson curriculum: Markdown-authored lessons grouped by language and CEFR level, with prerequisite relationships between them. Lessons are identified by their slug.')]
class LessonServer extends Server
{
    protected array $tools = [
        ListLessonsTool::class,
        GetLessonTool::class,
        CreateLessonTool::class,
        UpdateLessonTool::class,
        DeleteLessonTool::class,
    ];
}
