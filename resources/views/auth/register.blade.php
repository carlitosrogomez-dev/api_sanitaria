@extends('layouts.app')

@section('title', 'Crear cuenta - API Sanitaria')

@section('content')
    <div class="auth-wrapper">
        <div class="card">
            <h1>Crear cuenta</h1>
            <p class="subtitle">Registra un nuevo usuario sanitario y genera su token de acceso.</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nombre completo</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Dr. Carlos Gómez"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="carlos@sanitaria.es"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Mínimo 8 caracteres"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Repite la contraseña"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Crear cuenta
                </button>
            </form>

            <p class="subtitle" style="margin-top: 18px; margin-bottom: 0; text-align: center;">
                ¿Ya tienes cuenta?
                <a href="{{ route('login') }}" class="muted-link">Iniciar sesión</a>
            </p>
        </div>
    </div>
@endsection
