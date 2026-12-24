<?php

namespace Database\Seeders;

use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class DeckSeeder extends Seeder
{
    /**
     * Seed word card decks from the CSV files in resources/decks.
     *
     * Each file is named `{slug}.{front}-{back}.csv`, where `front` and
     * `back` are language codes, and contains a `front,back` header
     * followed by one word pair per row. Every existing user gets their
     * own copy of each deck and its cards.
     */
    public function run(): void
    {
        $decksPath = resource_path('decks');

        if (! File::isDirectory($decksPath)) {
            return;
        }

        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        foreach (File::files($decksPath) as $file) {
            if ($file->getExtension() !== 'csv') {
                continue;
            }

            $this->seedDeckFile($file->getPathname(), $users);
        }
    }

    /**
     * Seed a single CSV deck file for every given user.
     *
     * @param  Collection<int, User>  $users
     */
    private function seedDeckFile(string $path, Collection $users): void
    {
        $filename = basename($path);

        if (! preg_match('/^(?<slug>[a-z0-9-]+)\.(?<front>[a-z]{2})-(?<back>[a-z]{2})\.csv$/', $filename, $matches)) {
            throw new RuntimeException("Deck file [{$filename}] does not match the expected `{slug}.{front}-{back}.csv` naming.");
        }

        $frontLanguage = Language::query()->where('code', $matches['front'])->first();
        $backLanguage = Language::query()->where('code', $matches['back'])->first();

        if (! $frontLanguage || ! $backLanguage) {
            throw new RuntimeException("Deck file [{$filename}] references an unknown language code.");
        }

        $lines = preg_split('/\r\n|\r|\n/', trim(File::get($path))) ?: [];
        $rows = array_map('str_getcsv', $lines);
        array_shift($rows);

        $name = Str::headline($matches['slug']);

        foreach ($users as $user) {
            $deck = $user->decks()->firstOrCreate(
                ['name' => $name],
                ['front_language_id' => $frontLanguage->id, 'back_language_id' => $backLanguage->id],
            );

            foreach ($rows as $row) {
                if (count($row) < 2) {
                    continue;
                }

                [$front, $back] = $row;

                $card = $user->cards()->where('front', trim($front))->first();

                if (! $card) {
                    $card = $user->cards()->create([
                        'front' => trim($front),
                        'back' => trim($back),
                        'knowledge_item_id' => KnowledgeItem::query()->create()->id,
                    ]);
                }

                $deck->cards()->syncWithoutDetaching([$card->id]);
            }
        }
    }
}
