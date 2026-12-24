<?php

use App\Mcp\Servers\LessonServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::local('lessons', LessonServer::class);
