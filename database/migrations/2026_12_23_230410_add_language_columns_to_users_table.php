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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('language_id')->nullable()->after('password')
                ->constrained('languages')->nullOnDelete();
            $table->foreignId('learning_language_id')->nullable()->after('language_id')
                ->constrained('languages')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('language_id');
            $table->dropConstrainedForeignId('learning_language_id');
        });
    }
};
