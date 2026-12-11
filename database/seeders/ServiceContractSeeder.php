<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceContract;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceContractSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'cliente@oldink.test')->firstOrFail();
        $service = Service::where('name', 'Tatuaje pequeño (hasta 8 cm)')->firstOrFail();

        ServiceContract::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'contracted_at' => now(),
            'status' => 'active',
        ]);
    }
}