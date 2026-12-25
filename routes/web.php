<?php

use App\Http\Controllers\ControladorAutenticacion;
use App\Http\Controllers\ControladorPanel;
use App\Http\Controllers\ControladorEquipo;
use App\Http\Controllers\ControladorEstadistica;
use App\Http\Controllers\ControladorJugador;
use App\Http\Controllers\ControladorPartido;
use App\Http\Controllers\ControladorPublico;
use Illuminate\Support\Facades\Route;

Route::get('/', [ControladorPublico::class, 'index'])
    ->name('publico.inicio');
Route::middleware('guest')->group(function () {
    Route::get('/login', [ControladorAutenticacion::class, 'showLogin'])->name('login');
    Route::post('/login', [ControladorAutenticacion::class, 'login'])->name('login.store');
    Route::get('/registro', [ControladorAutenticacion::class, 'showRegister'])->name('register');
    Route::post('/registro', [ControladorAutenticacion::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [ControladorAutenticacion::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ControladorPanel::class, 'index'])->name('dashboard');
    Route::resource('equipos', ControladorEquipo::class);

    Route::get('/equipos/{equipo}/jugadores/crear', [ControladorJugador::class, 'create'])->name('equipos.jugadores.create');
    Route::post('/equipos/{equipo}/jugadores', [ControladorJugador::class, 'store'])->name('equipos.jugadores.store');
    Route::get('/jugadores/{jugador}/editar', [ControladorJugador::class, 'edit'])->name('jugadores.edit');
    Route::put('/jugadores/{jugador}', [ControladorJugador::class, 'update'])->name('jugadores.update');
    Route::delete('/jugadores/{jugador}', [ControladorJugador::class, 'destroy'])->name('jugadores.destroy');
    
    Route::get('/partidos/calendario', [ControladorPartido::class, 'crearCalendario'])
    ->name('partidos.calendario.create');
    Route::post('/partidos/calendario', [ControladorPartido::class, 'previsualizarCalendario'])
        ->name('partidos.calendario.preview');
    Route::post('/partidos/calendario/generar', [ControladorPartido::class, 'generarCalendario'])
    ->name('partidos.calendario.generate');

    Route::resource('partidos', ControladorPartido::class);
    Route::get('/estadisticas', [ControladorEstadistica::class, 'index'])->name('estadisticas.index');
});