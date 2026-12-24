<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(LanguageSeeder::class);
        $this->call(LevelSeeder::class);
        $this->call(LessonSeeder::class);

        $hungarian = Language::query()->where('code', 'hu')->first();
        $english = Language::query()->where('code', 'en')->first();

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'language_id' => $english?->id,
            'learning_language_id' => $hungarian?->id,
        ]);

        User::factory()->create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'language_id' => $english?->id,
            'learning_language_id' => $hungarian?->id,
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'language_id' => $hungarian?->id,
            'is_admin' => true,
        ]);

        $this->call(DeckSeeder::class);
    }
}
