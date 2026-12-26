
<?php

use App\Http\Controllers\ControladorAutenticacion;
use App\Http\Controllers\ControladorPanel;
use App\Http\Controllers\ControladorEquipo;
use App\Http\Controllers\ControladorEstadistica;
use App\Http\Controllers\ControladorJugador;
use App\Http\Controllers\ControladorPartido;
use App\Http\Controllers\ControladorPublico;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal público
|--------------------------------------------------------------------------
*/

// Página principal accesible para todos los visitantes.
Route::get('/', [ControladorPublico::class, 'index'])
    ->name('inicio.publico');

/*
|--------------------------------------------------------------------------
| Rutas para usuarios no autenticados
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Inicio de sesión.
    Route::get('/login', [ControladorAutenticacion::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [ControladorAutenticacion::class, 'login'])
        ->name('login.store');

    // Registro.
    Route::get('/registro', [ControladorAutenticacion::class, 'showRegister'])
        ->name('register');

    Route::post('/registro', [ControladorAutenticacion::class, 'register'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Rutas para usuarios autenticados
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Autenticación y panel de administración.
    Route::post('/logout', [ControladorAutenticacion::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [ControladorPanel::class, 'index'])
        ->name('dashboard');

    // Gestión de equipos.
    Route::resource('equipos', ControladorEquipo::class);

    // Gestión de jugadores.
    Route::get('/equipos/{equipo}/jugadores/crear', [ControladorJugador::class, 'create'])
        ->name('equipos.jugadores.create');

    Route::post('/equipos/{equipo}/jugadores', [ControladorJugador::class, 'store'])
        ->name('equipos.jugadores.store');

    Route::get('/jugadores/{jugador}/editar', [ControladorJugador::class, 'edit'])
        ->name('jugadores.edit');

    Route::put('/jugadores/{jugador}', [ControladorJugador::class, 'update'])
        ->name('jugadores.update');

    Route::delete('/jugadores/{jugador}', [ControladorJugador::class, 'destroy'])
        ->name('jugadores.destroy');

    // Calendario de partidos.
    Route::get('/partidos/calendario', [ControladorPartido::class, 'mostrarCalendario'])
        ->name('partidos.calendario');

    Route::post('/partidos/calendario', [ControladorPartido::class, 'generarCalendario'])
        ->name('partidos.calendario.generar');

    // Gestión de partidos.
    Route::resource('partidos', ControladorPartido::class);

    // Estadísticas individuales (Box Score).
    Route::post('/partidos/{partido}/estadisticas', [ControladorPartido::class, 'guardarEstadisticas'])
        ->name('partidos.estadisticas.guardar');

    // Estadísticas generales.
    Route::get('/estadisticas', [ControladorEstadistica::class, 'index'])
        ->name('estadisticas.index');

    // Exportación de estadísticas en CSV.
    Route::get('/estadisticas/exportar-csv', [ControladorEstadistica::class, 'exportarCsv'])
        ->name('estadisticas.csv');
});
