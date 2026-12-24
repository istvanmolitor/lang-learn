<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateLevelTool;
use App\Mcp\Tools\DeleteLevelTool;
use App\Mcp\Tools\GetLevelTool;
use App\Mcp\Tools\ListLevelsTool;
use App\Mcp\Tools\UpdateLevelTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Level Server')]
#[Version('0.0.1')]
#[Instructions('Browse and edit the CEFR levels used to grade lessons. Levels are identified by their code (e.g. "A1").')]
class LevelServer extends Server
{
    protected array $tools = [
        ListLevelsTool::class,
        GetLevelTool::class,
        CreateLevelTool::class,
        UpdateLevelTool::class,
        DeleteLevelTool::class,
    ];
}
