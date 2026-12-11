<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Crea el administrador inicial y el usuario común.
 */
class UserSeeder extends Seeder
{
    /**
    * Inserta las cuentas de usuario iniciales.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
            'name' => 'Tito',
                'email' => 'valetin.tito@davinci.du.ar',
            'email_verified_at' => now(),
                'password' => Hash::make('tito_valentin'),
            'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ejemplo',
                'email' => 'cliente@oldink.test',
                'email_verified_at' => now(),
                'password' => Hash::make('cliente123'),
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
