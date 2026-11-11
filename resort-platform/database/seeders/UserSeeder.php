<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UserSeeder
 *
 * Crea los usuarios de prueba necesarios para verificar
 * el correcto funcionamiento de los middlewares del Resort.
 *
 * Usuarios creados:
 *  1. admin@resort.com   — Administrador, mayor de edad (35 años)
 *  2. adulto@resort.com  — Huésped normal, mayor de edad (25 años)
 *  3. menor@resort.com   — Huésped normal, menor de edad (16 años)
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Administrador mayor de edad ───────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@resort.com'],
            [
                'name'     => 'Carlos Dirección',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'age'      => 35,
            ]
        );

        // ── 2. Huésped normal mayor de edad ─────────────────────────────────
        User::updateOrCreate(
            ['email' => 'adulto@resort.com'],
            [
                'name'     => 'Ana Martínez',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'age'      => 25,
            ]
        );

        // ── 3. Huésped normal menor de edad ─────────────────────────────────
        User::updateOrCreate(
            ['email' => 'menor@resort.com'],
            [
                'name'     => 'Pablo Joven',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'age'      => 16,
            ]
        );

        $this->command->info('✅ Usuarios del Resort creados:');
        $this->command->table(
            ['Email', 'Contraseña', 'Rol', 'Edad'],
            [
                ['admin@resort.com',  'password', '🔑 Administrador', '35'],
                ['adulto@resort.com', 'password', '🛏️ Huésped adulto', '25'],
                ['menor@resort.com',  'password', '🛏️ Huésped menor',  '16'],
            ]
        );
    }
}
