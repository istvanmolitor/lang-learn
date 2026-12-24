<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateLanguageTool;
use App\Mcp\Tools\DeleteLanguageTool;
use App\Mcp\Tools\GetLanguageTool;
use App\Mcp\Tools\ListLanguagesTool;
use App\Mcp\Tools\UpdateLanguageTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Language Server')]
#[Version('0.0.1')]
#[Instructions('Browse and edit the languages known to the app. Languages are identified by their ISO code.')]
class LanguageServer extends Server
{
    protected array $tools = [
        ListLanguagesTool::class,
        GetLanguageTool::class,
        CreateLanguageTool::class,
        UpdateLanguageTool::class,
        DeleteLanguageTool::class,
    ];
}
