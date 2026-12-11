<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Crea las categorías iniciales del blog.
 */
class CategorySeeder extends Seeder
{
    /**
    * Inserta las categorías disponibles.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
            'name' => "Cuidados",
                'slug' => "cuidados",
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Estilos",
                'slug' => "estilos",
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Mitos y verdades",
                'slug' => "mitos-y-verdades",
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Novedades del estudio",
                'slug' => "novedades-del-estudio",
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Diseños prediseñados",
                'slug' => "disenos-predisenados",
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Historia",
                'slug' => "historia",
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
