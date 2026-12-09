<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PacienteWebController extends Controller
{
    public function index(): View
    {
        $pacientes = Paciente::latest()->get();

        return view('home', compact('pacientes'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! session('token')) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'dni' => ['required', 'string', 'max:20', 'unique:pacientes,dni'],
            'telefono' => ['nullable', 'string', 'max:25'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'grupo_sanguineo' => ['nullable', 'string', 'max:5'],
            'diagnostico' => ['nullable', 'string'],
        ]);

        Paciente::create($validated);

        return redirect()->route('home')->with('success', 'Paciente registrado correctamente.');
    }

    public function destroy(Paciente $paciente): RedirectResponse
    {
        if (! session('token')) {
            return redirect()->route('login');
        }

        $paciente->delete();

        return redirect()->route('home')->with('success', 'Paciente eliminado correctamente.');
    }
}
