@extends('layouts.app')

@section('title', 'Iniciar sesión - API Sanitaria')

@section('content')
    <div class="auth-wrapper">
        <div class="card">
            <h1>Iniciar sesión</h1>
            <p class="subtitle">Accede al portal de API Sanitaria para obtener tu token de sesión.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="doctora@sanitaria.es"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Iniciar sesión
                </button>
            </form>

            <p class="subtitle" style="margin-top: 18px; margin-bottom: 0; text-align: center;">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="muted-link">Crear cuenta</a>
            </p>
        </div>

        <div class="card" style="padding: 16px 20px; font-size: 0.88rem; color: var(--muted);">
            <strong>Usuario de prueba (Seeder):</strong><br>
            Email: <code>doctora@sanitaria.es</code> &middot; Contraseña: <code>12345678</code>
        </div>
    </div>
@endsection
