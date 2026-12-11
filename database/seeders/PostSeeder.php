<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Crea las publicaciones iniciales y sus categorías.
 */
class PostSeeder extends Seeder
{
    /**
    * Inserta publicaciones de ejemplo relacionadas con categorías existentes.
     */
    public function run(): void
    {
        $author = User::where('role', 'admin')->firstOrFail();
        $categoryIds = Category::pluck('id', 'name');

        $post = Post::create([
            'title' => 'Cuidados después de un tatuaje',
            'slug' => 'cuidados-despues-de-un-tatuaje',
            'excerpt' => 'Aprende cómo cuidar tu tatuaje para asegurar una curación adecuada y mantener los colores vibrantes.',
            'content' => 'Después de hacerte un tatuaje, es crucial seguir ciertos cuidados para asegurar que la piel sane correctamente y que el diseño se mantenga en buen estado.',
            'is_published' => true,
            'user_id' => $author->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $post->categories()->attach([$categoryIds['Cuidados']]);

        $post = Post::create([
            'title' => 'Tendencias de tatuajes en 2026',
            'slug' => 'tendencias-de-tatuajes-en-2026',
            'excerpt' => 'Descubre las últimas tendencias en el mundo del tatuaje para este año.',
            'content' => 'El mundo del tatuaje está en constante evolución. En 2026, vemos un aumento en la popularidad de los tatuajes minimalistas, los diseños geométricos y los tatuajes inspirados en la naturaleza. Además, los colores pastel y los tatuajes de acuarela están ganando terreno entre los entusiastas del arte corporal.',
            'is_published' => true,
            'user_id' => $author->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $post->categories()->attach([
            $categoryIds['Estilos'],
            $categoryIds['Novedades del estudio'],
        ]);
    }
}
