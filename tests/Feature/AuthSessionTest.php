<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible_and_header_shows_auth_buttons_when_no_token(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Iniciar sesión');
        $response->assertSee('Crear cuenta');
        $response->assertDontSee('Hola,');
        $response->assertDontSee('Cerrar sesión');
    }

    public function test_user_can_login_with_valid_credentials_and_token_and_name_are_stored_in_session(): void
    {
        $user = User::create([
            'name' => 'Dra. Lucía Navarro',
            'email' => 'doctora@sanitaria.es',
            'password' => Hash::make('12345678'),
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'doctora@sanitaria.es',
            'password' => '12345678',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('token');
        $response->assertSessionHas('name', 'Dra. Lucía Navarro');

        $token = session('token');
        $this->assertNotEmpty($token);
        $this->assertCount(1, $user->tokens);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Hola, Dra. Lucía Navarro');
        $homeResponse->assertSee('Cerrar sesión');
        $homeResponse->assertDontSee('Iniciar sesión');
        $homeResponse->assertDontSee('Crear cuenta');
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::create([
            'name' => 'Dra. Lucía Navarro',
            'email' => 'doctora@sanitaria.es',
            'password' => Hash::make('12345678'),
        ]);

        $response = $this->from(route('login'))->post(route('login.post'), [
            'email' => 'doctora@sanitaria.es',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $response->assertSessionMissing('token');
        $response->assertSessionMissing('name');
    }

    public function test_user_can_register_and_store_token_and_name_in_session(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Carlos Gómez',
            'email' => 'carlos@sanitaria.es',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('token');
        $response->assertSessionHas('name', 'Carlos Gómez');
        $this->assertDatabaseHas('users', [
            'email' => 'carlos@sanitaria.es',
            'name' => 'Carlos Gómez',
        ]);
    }

    public function test_logout_invalidates_session_and_redirects_to_login(): void
    {
        $user = User::create([
            'name' => 'Dra. Lucía Navarro',
            'email' => 'doctora@sanitaria.es',
            'password' => Hash::make('12345678'),
        ]);

        $this->post(route('login.post'), [
            'email' => 'doctora@sanitaria.es',
            'password' => '12345678',
        ]);

        $oldCsrfToken = session('_token');
        $this->assertNotEmpty(session('token'));

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionMissing('token');
        $response->assertSessionMissing('name');
        $this->assertNotEquals($oldCsrfToken, session('_token'));
        $this->assertCount(0, $user->fresh()->tokens);

        $loginPage = $this->get(route('login'));
        $loginPage->assertSee('Iniciar sesión');
        $loginPage->assertSee('Crear cuenta');
        $loginPage->assertDontSee('Hola, Dra. Lucía Navarro');
    }
}
