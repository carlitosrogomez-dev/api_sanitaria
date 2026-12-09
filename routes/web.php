<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacienteWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PacienteWebController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/pacientes', [PacienteWebController::class, 'store'])->name('pacientes.store');
Route::delete('/pacientes/{paciente}', [PacienteWebController::class, 'destroy'])->name('pacientes.destroy');
