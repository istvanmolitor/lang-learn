<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('decks', function (Blueprint $table) {
            $table->foreignId('front_language_id')->nullable()->after('name')
                ->constrained('languages')->nullOnDelete();
            $table->foreignId('back_language_id')->nullable()->after('front_language_id')
                ->constrained('languages')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('decks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('front_language_id');
            $table->dropConstrainedForeignId('back_language_id');
        });
    }
};
