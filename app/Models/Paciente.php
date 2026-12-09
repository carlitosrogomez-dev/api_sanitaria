<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = [
        'nombre',
        'apellidos',
        'dni',
        'telefono',
        'fecha_nacimiento',
        'grupo_sanguineo',
        'diagnostico',
    ];
}
