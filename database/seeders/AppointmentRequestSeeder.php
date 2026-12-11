<?php

namespace Database\Seeders;

use App\Models\AppointmentRequest;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

/**
 * Crea solicitudes de turno de ejemplo asociadas a servicios existentes.
 */
class AppointmentRequestSeeder extends Seeder
{
    /**
    * Siembra solicitudes de ejemplo asociadas a servicios por nombre.
     */
    public function run(): void
    {
        $services = Service::pluck('id', 'name');
        $consultationId = $services->get('Consulta y diseño personalizado');
        $smallTattooId = $services->get('Tatuaje pequeño (hasta 8 cm)');
        $mediumTattooId = $services->get('Tatuaje mediano (hasta 20 cm)');

        if (! $consultationId || ! $smallTattooId || ! $mediumTattooId) {
            throw new RuntimeException('Run ServiceSeeder before AppointmentRequestSeeder.');
        }

        $requests = [
            ['name' => 'Camila Ríos', 'service_id' => $consultationId, 'status' => AppointmentRequest::PENDING],
            ['name' => 'Mateo Silva', 'service_id' => $smallTattooId, 'status' => AppointmentRequest::CONFIRMED],
            ['name' => 'Lucía Torres', 'service_id' => $mediumTattooId, 'status' => AppointmentRequest::CANCELLED],
            ['name' => 'Tomás Vega', 'service_id' => $smallTattooId, 'status' => AppointmentRequest::PENDING],
            ['name' => 'Sofía Castro', 'service_id' => $consultationId, 'status' => AppointmentRequest::CONFIRMED],
            ['name' => 'Nicolás Paz', 'service_id' => $mediumTattooId, 'status' => AppointmentRequest::PENDING],
        ];

        foreach ($requests as $index => $request) {
            AppointmentRequest::create([
                ...$request,
                'email' => 'cliente' . ($index + 1) . '@example.com',
                'phone' => '11-5555-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'requested_for' => Carbon::now()->addDays($index + 2)->setTime(11 + $index, 0),
                'message' => 'Solicitud de ejemplo para ' . strtolower($request['name']) . '.',
            ]);
        }
    }
}
