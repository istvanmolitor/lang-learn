<?php

namespace Database\Seeders;

use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Yaml\Yaml;

class LessonSeeder extends Seeder
{
    /**
     * Seed lessons from the markdown files in resources/lessons.
     *
     * Each language has its own subdirectory (named after the language
     * code), containing one markdown file per lesson with YAML front matter
     * describing the lesson's slug, title, level, position and
     * prerequisites (referenced by slug).
     */
    public function run(): void
    {
        $lessonsPath = resource_path('lessons');

        if (! File::isDirectory($lessonsPath)) {
            return;
        }

        foreach (File::directories($lessonsPath) as $languageDirectory) {
            $language = Language::query()->where('code', basename($languageDirectory))->first();

            if (! $language) {
                continue;
            }

            $this->seedLanguageLessons($language, $languageDirectory);
        }
    }

    /**
     * Seed every markdown lesson file found for the given language.
     */
    private function seedLanguageLessons(Language $language, string $directory): void
    {
        $lessons = [];

        foreach (File::files($directory) as $file) {
            if ($file->getExtension() !== 'md') {
                continue;
            }

            [$frontMatter, $content] = $this->parseLessonFile($file->getPathname());

            $level = Level::query()->where('code', $frontMatter['level'])->first();

            if (! $level) {
                throw new RuntimeException("Lesson file [{$file->getPathname()}] declares unknown level [{$frontMatter['level']}].");
            }

            $attributes = [
                'language_id' => $language->id,
                'level_id' => $level->id,
                'title' => $frontMatter['title'],
                'position' => $frontMatter['position'] ?? 0,
                'content' => $content,
            ];

            $lesson = Lesson::query()->where('slug', $frontMatter['slug'])->first();

            if ($lesson) {
                $lesson->update($attributes);
            } else {
                $lesson = Lesson::query()->create([
                    ...$attributes,
                    'slug' => $frontMatter['slug'],
                    'knowledge_item_id' => KnowledgeItem::query()->create()->id,
                ]);
            }

            $lessons[] = ['lesson' => $lesson, 'prerequisites' => $frontMatter['prerequisites'] ?? []];
        }

        foreach ($lessons as $entry) {
            $prerequisiteIds = Lesson::query()
                ->where('language_id', $language->id)
                ->whereIn('slug', $entry['prerequisites'])
                ->pluck('id');

            $entry['lesson']->prerequisites()->sync($prerequisiteIds);
        }
    }

    /**
     * Split a lesson markdown file into its YAML front matter and body content.
     *
     * @return array{0: array<string, mixed>, 1: string}
     */
    private function parseLessonFile(string $path): array
    {
        $raw = File::get($path);

        if (! preg_match('/^---\n(.*?)\n---\n(.*)$/s', $raw, $matches)) {
            throw new RuntimeException("Lesson file [{$path}] is missing YAML front matter.");
        }

        $frontMatter = Yaml::parse($matches[1]);

        return [$frontMatter, trim($matches[2])];
    }
}
