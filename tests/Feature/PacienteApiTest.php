<?php

namespace Tests\Feature;

use App\Models\Paciente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PacienteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_and_crud_pacientes_with_sanctum_token(): void
    {
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['user', 'token']);

        $token = $loginResponse->json('token');

        $createResponse = $this->withToken($token)->postJson('/api/pacientes', [
            'nombre' => 'Ana',
            'apellidos' => 'Pérez Díaz',
            'dni' => '99887766Z',
            'telefono' => '600998877',
            'grupo_sanguineo' => 'AB+',
            'diagnostico' => 'Chequeo rutinario',
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonFragment(['dni' => '99887766Z']);

        $listResponse = $this->withToken($token)->getJson('/api/pacientes');
        $listResponse->assertStatus(200)
            ->assertJsonCount(1);

        $paciente = Paciente::first();

        $deleteResponse = $this->withToken($token)->deleteJson("/api/pacientes/{$paciente->id}");
        $deleteResponse->assertStatus(200);
        $this->assertDatabaseCount('pacientes', 0);
    }

    public function test_api_pacientes_requires_authentication(): void
    {
        $this->getJson('/api/pacientes')->assertStatus(401);
    }
}
