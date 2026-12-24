<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateCardTool;
use App\Mcp\Tools\DeleteCardTool;
use App\Mcp\Tools\GetCardTool;
use App\Mcp\Tools\ListCardsTool;
use App\Mcp\Tools\UpdateCardTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Card Server')]
#[Version('0.0.1')]
#[Instructions("Browse and edit a user's flashcards. Every tool requires a user_id, and all lookups are scoped to that user; cards are identified by their id.")]
class CardServer extends Server
{
    protected array $tools = [
        ListCardsTool::class,
        GetCardTool::class,
        CreateCardTool::class,
        UpdateCardTool::class,
        DeleteCardTool::class,
    ];
}
