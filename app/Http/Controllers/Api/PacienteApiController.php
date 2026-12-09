<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PacienteApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Paciente::latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'dni' => ['required', 'string', 'max:20', 'unique:pacientes,dni'],
            'telefono' => ['nullable', 'string', 'max:25'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'grupo_sanguineo' => ['nullable', 'string', 'max:5'],
            'diagnostico' => ['nullable', 'string'],
        ]);

        $paciente = Paciente::create($validated);

        return response()->json($paciente, 201);
    }

    public function show(Paciente $paciente): JsonResponse
    {
        return response()->json($paciente);
    }

    public function update(Request $request, Paciente $paciente): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'apellidos' => ['sometimes', 'required', 'string', 'max:255'],
            'dni' => ['sometimes', 'required', 'string', 'max:20', 'unique:pacientes,dni,'.$paciente->id],
            'telefono' => ['nullable', 'string', 'max:25'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'grupo_sanguineo' => ['nullable', 'string', 'max:5'],
            'diagnostico' => ['nullable', 'string'],
        ]);

        $paciente->update($validated);

        return response()->json($paciente);
    }

    public function destroy(Paciente $paciente): JsonResponse
    {
        $paciente->delete();

        return response()->json([
            'message' => 'Paciente eliminado correctamente.',
        ]);
    }
}
