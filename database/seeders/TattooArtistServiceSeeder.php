<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\TattooArtist;
use Illuminate\Database\Seeder;

/**
 * Asocia los tatuadores con los servicios que ofrecen.
 */
class TattooArtistServiceSeeder extends Seeder
{
    /**
    * Crea las relaciones iniciales entre tatuadores y servicios.
     */
    public function run(): void
    {
        $serviceIds = Service::pluck('id', 'name');

        $tito = TattooArtist::where('name', 'Tito')->firstOrFail();
        $tito->services()->attach([
            $serviceIds['Consulta y diseño personalizado'],
            $serviceIds['Tatuaje pequeño (hasta 8 cm)'],
            $serviceIds['Tatuaje mediano (hasta 20 cm)'],
            $serviceIds['Diseños prediseñados del día'],
        ]);

        $luna = TattooArtist::where('name', 'Luna')->firstOrFail();
        $luna->services()->attach([
            $serviceIds['Consulta y diseño personalizado'],
            $serviceIds['Sesión de pieza grande (por sesión)'],
            $serviceIds['Cobertura de tatuaje'],
            $serviceIds['Retoque de tatuaje'],
        ]);

        $max = TattooArtist::where('name', 'Max')->firstOrFail();
        $max->services()->attach([
            $serviceIds['Consulta y diseño personalizado'],
            $serviceIds['Retoque de tatuaje'],
            $serviceIds['Tatuaje de letras o palabras'],
        ]);
    }
}
