<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Crea el catálogo inicial de servicios del estudio.
 */
class ServiceSeeder extends Seeder
{
    /**
    * Inserta los servicios de ejemplo.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
            'name' => "Consulta y diseño personalizado",
            'description' => "Sesión de asesoramiento individual donde pulimos tus ideas, elegimos el estilo ideal y creamos un boceto a medida antes de plasmarlo en tu piel.",
            'base_price' => 0.00,
            'estimated_duration' => "00:30:00",
            'style' => "Todos",
            'image' => null,
            'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Tatuaje pequeño (hasta 8 cm)",
                'description' => "Ideal para diseños minimalistas, símbolos, fechas o primeros tatuajes. Trazos precisos y delicados con la máxima atención al detalle.",
                'base_price' => 60000.00,
                'estimated_duration' => "01:30:00",
                'style' => "Todos",
                'image' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Tatuaje mediano (hasta 20 cm)",
                'description' => "Piezas con mayor nivel de detalle, sombreado o color. Perfecto para antebrazos, muslos o pantorrillas que buscan destacar.",
                'base_price' => 150000.00,
                'estimated_duration' => "03:30:00",
                'style' => "Todos",
                'image' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Sesión de pieza grande (por sesión)",
                'description' => "Sesión dedicada a proyectos de gran escala como espaldas, mangas completas o pechos. Avanzamos a paso firme respetando los tiempos de tu piel.",
                'base_price' => 250000.00,
                'estimated_duration' => "05:30:00",
                'style' => "Todos",
                'image' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Diseños prediseñados del día",
                'description' => "Diseños únicos, listos para tatuar y disponibles por tiempo limitado. Una opción rápida y directa con el estilo original del artista.",
                'base_price' => 40000.00,
                'estimated_duration' => "01:00:00",
                'style' => "Tradicional estadounidense",
                'image' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Cobertura de tatuaje",
                'description' => "Transformamos o cubrimos tatuajes antiguos o no deseados con una nueva pieza sólida, estratégica y visualmente impactante.",
                'base_price' => 180000.00,
                'estimated_duration' => "04:00:00",
                'style' => "Tradicional estadounidense, Tradicional, Neotradicional",
                'image' => null,
                'is_active' => false,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Retoque de tatuaje",
                'description' => "Mantenimiento y revitalización para devolverle el contraste, la nitidez y el brillo original a tus piezas ya cicatrizadas.",
                'base_price' => 25000.00,
                'estimated_duration' => "01:00:00",
                'style' => "Todos",
                'image' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => "Tatuaje de letras o palabras",
                'description' => "Diseño tipográfico personalizado de frases, nombres o palabras. Cuidado especial en la fluidez del trazo y la anatomía donde se ubica.",
                'base_price' => 55000.00,
                'estimated_duration' => "01:30:00",
                'style' => "Caligrafía, Tipografía",
                'image' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}