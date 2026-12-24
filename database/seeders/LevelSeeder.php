<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    /**
     * Seed the CEFR levels.
     */
    public function run(): void
    {
        $levels = [
            ['code' => 'A1', 'name' => 'Minimumszint'],
            ['code' => 'A2', 'name' => 'Alapszint'],
            ['code' => 'B1', 'name' => 'Küszöbszint'],
            ['code' => 'B2', 'name' => 'Középszint'],
            ['code' => 'C1', 'name' => 'Haladó szint'],
            ['code' => 'C2', 'name' => 'Mesterszint'],
        ];

        foreach ($levels as $level) {
            Level::query()->updateOrCreate(['code' => $level['code']], $level);
        }
    }
}
