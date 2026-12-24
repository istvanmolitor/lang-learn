<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->backfill('lessons');
        $this->backfill('cards');

        foreach (['lessons', 'cards'] as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropForeign(['knowledge_item_id']);
            });

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->foreignId('knowledge_item_id')->nullable(false)->change();
            });

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->foreign('knowledge_item_id')->references('id')->on('knowledge_items')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['lessons', 'cards'] as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropForeign(['knowledge_item_id']);
            });

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->foreignId('knowledge_item_id')->nullable()->change();
            });

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->foreign('knowledge_item_id')->references('id')->on('knowledge_items')->nullOnDelete();
            });
        }
    }

    /**
     * Create and assign a knowledge item to every row that doesn't have one yet.
     */
    private function backfill(string $table): void
    {
        $ids = DB::table($table)->whereNull('knowledge_item_id')->pluck('id');

        foreach ($ids as $id) {
            $knowledgeItemId = DB::table('knowledge_items')->insertGetId([]);

            DB::table($table)->where('id', $id)->update(['knowledge_item_id' => $knowledgeItemId]);
        }
    }
};
