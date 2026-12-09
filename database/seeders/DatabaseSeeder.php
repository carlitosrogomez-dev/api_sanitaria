<?php

namespace Database\Seeders;

use App\Models\Paciente;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'doctora@sanitaria.es'],
            [
                'name' => 'Dra. Lucía Navarro',
                'password' => Hash::make('12345678'),
            ]
        );

        $pacientes = [
            [
                'nombre' => 'María',
                'apellidos' => 'García López',
                'dni' => '12345678A',
                'telefono' => '600112233',
                'fecha_nacimiento' => '1988-04-12',
                'grupo_sanguineo' => 'O+',
                'diagnostico' => 'Revisión general anual sin incidencias.',
            ],
            [
                'nombre' => 'Javier',
                'apellidos' => 'Martínez Ruiz',
                'dni' => '87654321B',
                'telefono' => '611445566',
                'fecha_nacimiento' => '1975-11-23',
                'grupo_sanguineo' => 'A-',
                'diagnostico' => 'Control de hipertensión arterial.',
            ],
            [
                'nombre' => 'Elena',
                'apellidos' => 'Sánchez Torres',
                'dni' => '45678912C',
                'telefono' => '622778899',
                'fecha_nacimiento' => '1995-07-08',
                'grupo_sanguineo' => 'B+',
                'diagnostico' => 'Seguimiento alergia estacional.',
            ],
        ];

        foreach ($pacientes as $paciente) {
            Paciente::firstOrCreate(['dni' => $paciente['dni']], $paciente);
        }
    }
}
