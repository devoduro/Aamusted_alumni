<?php

namespace Database\Seeders;

use App\Models\Story;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Loads alumni/university news (with pictures) collected from usted.edu.gh.
 * Images live in storage/app/public/stories (run `php artisan storage:link`).
 */
class AlumniNewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = json_decode(file_get_contents(database_path('seeders/data/alumni_news.json')), true) ?: [];

        foreach ($items as $n) {
            if (mb_strlen($n['body']) < 150) {
                continue; // image-only notices add nothing as a story
            }
            $existing = Story::where('title', $n['title'])->first();
            Story::updateOrCreate(
                ['id' => $existing?->id],
                [
                    'title' => $n['title'],
                    'slug' => $existing?->slug ?? Story::uniqueSlug($n['title']),
                    'excerpt' => $n['excerpt'] ?: null,
                    'body' => $n['body'],
                    'image_path' => $n['image'],
                    'is_published' => true,
                    'published_at' => Carbon::parse($n['date']),
                ]
            );
        }
    }
}
