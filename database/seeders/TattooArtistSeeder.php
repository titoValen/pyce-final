<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Crea los perfiles iniciales de tatuadores.
 */
class TattooArtistSeeder extends Seeder
{
    /**
    * Inserta los tatuadores de ejemplo.
     */
    public function run(): void
    {
        DB::table('tattoo_artists')->insert([
            [
            'name' => "Tito",
            'specialty' => "Tradicional estadounidense",
                'bio' => "Apasionado del tatuaje tradicional estadounidense, Tito se destaca por sus líneas sólidas, sombras intensas y paletas de color clásicas. Es ideal para piezas pequeñas y medianas, además de los diseños prediseñados del día.",
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Luna",
                'specialty' => "Neotradicional",
                'bio' => "Con un enfoque en la fluidez orgánica, texturas detalladas y paletas de color contemporáneas, Luna da vida a proyectos de gran formato. Su precisión técnica la convierte en la experta de la casa para piezas grandes, retoques finos y coberturas complejas.",
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Max",
                'specialty' => "Tatuajes tipográficos y en negro",
                'bio' => "Max se especializa en el contraste y la tipografía sobre la piel. Combina tatuajes en negro con letras personalizadas y realiza caligrafías a medida, además de retoques para revitalizar o restaurar tatuajes.",
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}