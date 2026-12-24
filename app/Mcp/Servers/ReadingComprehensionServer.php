<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateReadingComprehensionTool;
use App\Mcp\Tools\DeleteReadingComprehensionTool;
use App\Mcp\Tools\GetReadingComprehensionTool;
use App\Mcp\Tools\ListReadingComprehensionsTool;
use App\Mcp\Tools\UpdateReadingComprehensionTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Reading Comprehension Server')]
#[Version('0.0.1')]
#[Instructions('Browse and edit reading comprehension texts. Texts are identified by their id; use the Question Server to manage their check-questions by passing this id as reading_comprehension_id.')]
class ReadingComprehensionServer extends Server
{
    protected array $tools = [
        ListReadingComprehensionsTool::class,
        GetReadingComprehensionTool::class,
        CreateReadingComprehensionTool::class,
        UpdateReadingComprehensionTool::class,
        DeleteReadingComprehensionTool::class,
    ];
}
