<?php

use App\Mcp\Servers\LevelServer;
use App\Mcp\Tools\CreateLevelTool;
use App\Mcp\Tools\DeleteLevelTool;
use App\Mcp\Tools\GetLevelTool;
use App\Mcp\Tools\ListLevelsTool;
use App\Mcp\Tools\UpdateLevelTool;
use App\Models\Level;

test('the level tools are registered', function () {
    LevelServer::tools()->assertRegistered([
        ListLevelsTool::class,
        GetLevelTool::class,
        CreateLevelTool::class,
        UpdateLevelTool::class,
        DeleteLevelTool::class,
    ]);
});

test('levels can be listed', function () {
    Level::factory()->create(['code' => 'A1']);
    Level::factory()->create(['code' => 'B1']);

    LevelServer::tool(ListLevelsTool::class, [])
        ->assertOk()
        ->assertStructuredContentCount(2, 'levels');
});

test('a level can be fetched by code', function () {
    Level::factory()->create(['code' => 'A1', 'name' => 'Beginner']);

    LevelServer::tool(GetLevelTool::class, ['code' => 'A1'])
        ->assertOk()
        ->assertStructuredContentPaths(['code' => 'A1', 'name' => 'Beginner']);
});

test('fetching an unknown level returns an error', function () {
    LevelServer::tool(GetLevelTool::class, ['code' => 'xx'])
        ->assertHasErrors(['xx'])
        ->assertSee('not found');
});

test('a level can be created', function () {
    LevelServer::tool(CreateLevelTool::class, [
        'code' => 'A1',
        'name' => 'Beginner',
    ])->assertOk();

    expect(Level::query()->where('code', 'A1')->exists())->toBeTrue();
});

test('creating a level with a duplicate code fails validation', function () {
    Level::factory()->create(['code' => 'A1']);

    LevelServer::tool(CreateLevelTool::class, [
        'code' => 'A1',
        'name' => 'Beginner',
    ])->assertHasErrors();
});

test('a level can be partially updated', function () {
    $level = Level::factory()->create(['code' => 'A1', 'name' => 'Old name']);

    LevelServer::tool(UpdateLevelTool::class, [
        'code' => 'A1',
        'name' => 'New name',
    ])->assertOk();

    expect($level->fresh()->name)->toBe('New name');
});

test('updating an unknown level returns an error', function () {
    LevelServer::tool(UpdateLevelTool::class, [
        'code' => 'xx',
        'name' => 'New name',
    ])->assertHasErrors(['xx'])->assertSee('not found');
});

test('a level can be deleted', function () {
    $level = Level::factory()->create(['code' => 'A1']);

    LevelServer::tool(DeleteLevelTool::class, ['code' => 'A1'])->assertOk();

    expect($level->fresh())->toBeNull();
});

test('deleting an unknown level returns an error', function () {
    LevelServer::tool(DeleteLevelTool::class, ['code' => 'xx'])
        ->assertHasErrors(['xx'])
        ->assertSee('not found');
});
