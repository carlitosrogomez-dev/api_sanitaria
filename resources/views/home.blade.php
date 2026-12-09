@extends('layouts.app')

@section('title', 'Inicio - API Sanitaria')

@section('content')
    <div class="card">
        <h1>Panel Sanitario</h1>
        @if (session('token'))
            <p class="subtitle" style="margin-bottom: 10px;">
                Sesión activa para <strong>{{ session('name') }}</strong>. El token de acceso está guardado en la sesión permanente.
            </p>
            <div>
                <small style="color: var(--muted); font-weight: 600;">Token de sesión (Bearer):</small>
                <div class="token-box">{{ session('token') }}</div>
            </div>
        @else
            <p class="subtitle" style="margin-bottom: 0;">
                Inicia sesión o crea una cuenta desde la cabecera para obtener un token de API y gestionar los pacientes.
            </p>
        @endif
    </div>

    @if (session('token'))
        <div class="card">
            <h2>Registrar nuevo paciente</h2>

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pacientes.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input id="nombre" type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="apellidos">Apellidos</label>
                        <input id="apellidos" type="text" name="apellidos" class="form-control" value="{{ old('apellidos') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="dni">DNI</label>
                        <input id="dni" type="text" name="dni" class="form-control" value="{{ old('dni') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input id="telefono" type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
                    </div>
                    <div class="form-group">
                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                        <input id="fecha_nacimiento" type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}">
                    </div>
                    <div class="form-group">
                        <label for="grupo_sanguineo">Grupo sanguíneo</label>
                        <input id="grupo_sanguineo" type="text" name="grupo_sanguineo" class="form-control" placeholder="O+, A-..." value="{{ old('grupo_sanguineo') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="diagnostico">Diagnóstico / Observaciones</label>
                    <input id="diagnostico" type="text" name="diagnostico" class="form-control" value="{{ old('diagnostico') }}">
                </div>
                <button type="submit" class="btn btn-primary">Guardar paciente</button>
            </form>
        </div>
    @endif

    <div class="card">
        <h2>Listado de pacientes ({{ $pacientes->count() }})</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Grupo</th>
                        <th>Diagnóstico</th>
                        @if (session('token'))
                            <th>Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pacientes as $paciente)
                        <tr>
                            <td><strong>{{ $paciente->nombre }} {{ $paciente->apellidos }}</strong></td>
                            <td>{{ $paciente->dni }}</td>
                            <td>{{ $paciente->telefono ?? '—' }}</td>
                            <td>
                                @if ($paciente->grupo_sanguineo)
                                    <span class="badge">{{ $paciente->grupo_sanguineo }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $paciente->diagnostico ?? '—' }}</td>
                            @if (session('token'))
                                <td>
                                    <form action="{{ route('pacientes.destroy', $paciente) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ session('token') ? 6 : 5 }}" style="text-align: center; color: var(--muted);">
                                No hay pacientes registrados todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
