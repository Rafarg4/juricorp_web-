<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

/** Entradas del blog de la web anterior. Solo se cargan si el blog está vacío. */
class PostSeeder extends Seeder
{
    public function run(): void
    {
        if (Post::query()->exists()) {
            return;
        }

        $data = json_decode(file_get_contents(database_path('seeders/data/juricorp.json')), true, 512, JSON_THROW_ON_ERROR);

        foreach ($data['posts'] as $p) {
            Post::create([
                'title' => $p['title'],
                'slug' => $p['slug'],
                'excerpt' => $p['excerpt'],
                'body' => $p['body'],
                'cover' => $p['cover'],
                'video' => $p['video'],
                'published_at' => $p['published_at'],
            ]);
        }
    }
}
