<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

/**
 * Áreas de práctica de la web anterior. Solo crea las que faltan (por slug):
 * lo editado desde el panel nunca se pisa.
 */
class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/juricorp.json')), true, 512, JSON_THROW_ON_ERROR);

        // Primero las principales, después las que dependen de otra.
        $areas = collect($data['areas'])->sortBy(fn ($a) => $a['parent'] ? 1 : 0);

        foreach ($areas as $a) {
            $parentId = $a['parent'] ? Area::where('slug', $a['parent'])->value('id') : null;

            Area::firstOrCreate(['slug' => $a['slug']], [
                'title' => $a['title'],
                'parent_id' => $parentId,
                'grupo' => $a['grupo'] ?? null,
                'excerpt' => $a['excerpt'],
                'body' => $a['body'],
                'image' => $a['image'],
                'sort' => $a['sort'],
                'featured' => $a['featured'],
                'active' => true,
            ]);
        }
    }
}
