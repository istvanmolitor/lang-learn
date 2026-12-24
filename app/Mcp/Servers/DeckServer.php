<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateDeckTool;
use App\Mcp\Tools\DeleteDeckTool;
use App\Mcp\Tools\GetDeckTool;
use App\Mcp\Tools\ListDecksTool;
use App\Mcp\Tools\UpdateDeckTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Deck Server')]
#[Version('0.0.1')]
#[Instructions("Browse and edit a user's flashcard decks. Every tool requires a user_id, and all lookups are scoped to that user; decks are identified by their id.")]
class DeckServer extends Server
{
    protected array $tools = [
        ListDecksTool::class,
        GetDeckTool::class,
        CreateDeckTool::class,
        UpdateDeckTool::class,
        DeleteDeckTool::class,
    ];
}
