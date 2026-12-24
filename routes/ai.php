<?php

use App\Mcp\Servers\CardServer;
use App\Mcp\Servers\DeckServer;
use App\Mcp\Servers\LanguageServer;
use App\Mcp\Servers\LessonServer;
use App\Mcp\Servers\LevelServer;
use App\Mcp\Servers\QuestionServer;
use App\Mcp\Servers\ReadingComprehensionServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::local('lessons', LessonServer::class);
Mcp::local('languages', LanguageServer::class);
Mcp::local('levels', LevelServer::class);
Mcp::local('reading-comprehensions', ReadingComprehensionServer::class);
Mcp::local('questions', QuestionServer::class);
Mcp::local('decks', DeckServer::class);
Mcp::local('cards', CardServer::class);
