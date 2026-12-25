<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ControladorPartido extends Controlador
{
    public function index(): View
    {
        return view('partidos.listado', [
            'partidos' => Partido::with(['local', 'visitante'])
                ->orderByDesc('fecha_hora')
                ->paginate(12),
        ]);
    }
    public function crearCalendario(): View|RedirectResponse
    {
        $equipos = Equipo::orderBy('nombre')->get();

        if ($equipos->count() < 2) {
            return redirect()
                ->route('partidos.index')
                ->with('error', 'Se necesitan al menos dos equipos registrados para generar el calendario.');
        }

        return view('partidos.calendario', compact('equipos'));
    }

    
    
public function previsualizarCalendario(Request $request): View
{
    $datos = $request->validate([
        'fecha_inicio' => ['required', 'date'],
        'hora_base' => ['required', 'date_format:H:i'],
        'dias_entre_jornadas' => ['required', 'integer', 'min:1'],
        'sede' => ['required', 'string', 'max:180'],
        'modalidad' => ['required', Rule::in(['una_vuelta', 'ida_vuelta'])],
    ]);

    $equipos = Equipo::orderBy('nombre')->get();

    if ($equipos->count() < 2) {
        throw ValidationException::withMessages([
            'equipos' => 'Se necesitan al menos dos equipos registrados.',
        ]);
    }

    $equiposRotados = $equipos->all();

    if (count($equiposRotados) % 2 !== 0) {
        $equiposRotados[] = null;
    }

    $totalEquipos = count($equiposRotados);
    $totalJornadas = $totalEquipos - 1;
    $jornadasIda = [];

    for ($ronda = 0; $ronda < $totalJornadas; $ronda++) {
        $partidosJornada = [];

        for ($i = 0; $i < $totalEquipos / 2; $i++) {
            $equipoA = $equiposRotados[$i];
            $equipoB = $equiposRotados[$totalEquipos - 1 - $i];

            if ($equipoA === null || $equipoB === null) {
                continue;
            }

            if (($ronda + $i) % 2 === 0) {
                $local = $equipoA;
                $visitante = $equipoB;
            } else {
                $local = $equipoB;
                $visitante = $equipoA;
            }

            $partidosJornada[] = [
                'local' => $local,
                'visitante' => $visitante,
            ];
        }

        $jornadasIda[] = $partidosJornada;

        $ultimoEquipo = array_pop($equiposRotados);
        array_splice($equiposRotados, 1, 0, [$ultimoEquipo]);
    }

    $jornadasCompletas = $jornadasIda;

    if ($datos['modalidad'] === 'ida_vuelta') {
        foreach ($jornadasIda as $partidosJornada) {
            $partidosVuelta = [];

            foreach ($partidosJornada as $partido) {
                $partidosVuelta[] = [
                    'local' => $partido['visitante'],
                    'visitante' => $partido['local'],
                ];
            }

            $jornadasCompletas[] = $partidosVuelta;
        }
    }

    $fechaInicio = \Illuminate\Support\Carbon::parse($datos['fecha_inicio'])
        ->setTimeFromTimeString($datos['hora_base']);

    $jornadas = [];
    $enfrentamientos = [];

    foreach ($jornadasCompletas as $indice => $partidosJornada) {
        $fechaJornada = $fechaInicio->copy()->addDays(
            $indice * (int) $datos['dias_entre_jornadas']
        );

        $partidos = [];

        foreach ($partidosJornada as $indicePartido => $partido) {
            $fechaPartido = $fechaJornada->copy()
                ->addMinutes($indicePartido * 90);

            $enfrentamiento = [
                'local' => $partido['local'],
                'visitante' => $partido['visitante'],
                'jornada' => $indice + 1,
                'fecha_hora' => $fechaPartido,
            ];

            $partidos[] = $enfrentamiento;
            $enfrentamientos[] = $enfrentamiento;
        }

        $jornadas[] = [
            'numero' => $indice + 1,
            'fecha' => $fechaJornada,
            'partidos' => $partidos,
        ];
    }

    return view('partidos.calendario', [
        'equipos' => $equipos,
        'datos' => $datos,
        'jornadas' => $jornadas,
        'enfrentamientos' => $enfrentamientos,
    ]);
}

    public function generarCalendario(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'fecha_inicio' => ['required', 'date'],
            'hora_base' => ['required', 'date_format:H:i'],
            'dias_entre_jornadas' => ['required', 'integer', 'min:1'],
            'sede' => ['required', 'string', 'max:180'],
            'modalidad' => ['required', Rule::in(['una_vuelta', 'ida_vuelta'])],
        ]);

        $equipos = Equipo::orderBy('nombre')->get();

        if ($equipos->count() < 2) {
            return redirect()
                ->route('partidos.index')
                ->with('error', 'Se necesitan al menos dos equipos registrados.');
        }

        $equiposRotados = $equipos->all();

        if (count($equiposRotados) % 2 !== 0) {
            $equiposRotados[] = null;
        }

        $totalEquipos = count($equiposRotados);
        $totalJornadas = $totalEquipos - 1;
        $jornadasIda = [];

        for ($ronda = 0; $ronda < $totalJornadas; $ronda++) {
            $partidosJornada = [];

            for ($i = 0; $i < $totalEquipos / 2; $i++) {
                $equipoA = $equiposRotados[$i];
                $equipoB = $equiposRotados[$totalEquipos - 1 - $i];

                if ($equipoA === null || $equipoB === null) {
                    continue;
                }

                if (($ronda + $i) % 2 === 0) {
                    $local = $equipoA;
                    $visitante = $equipoB;
                } else {
                    $local = $equipoB;
                    $visitante = $equipoA;
                }

                $partidosJornada[] = [
                    'local' => $local,
                    'visitante' => $visitante,
                ];
            }

            $jornadasIda[] = $partidosJornada;

            $ultimoEquipo = array_pop($equiposRotados);
            array_splice($equiposRotados, 1, 0, [$ultimoEquipo]);
        }

        $jornadasCompletas = $jornadasIda;

        if ($datos['modalidad'] === 'ida_vuelta') {
            foreach ($jornadasIda as $partidosJornada) {
                $partidosVuelta = [];

                foreach ($partidosJornada as $partido) {
                    $partidosVuelta[] = [
                        'local' => $partido['visitante'],
                        'visitante' => $partido['local'],
                    ];
                }

                $jornadasCompletas[] = $partidosVuelta;
            }
        }

        $fechaInicio = \Illuminate\Support\Carbon::parse($datos['fecha_inicio'])
            ->setTimeFromTimeString($datos['hora_base']);

        DB::transaction(function () use ($jornadasCompletas, $fechaInicio, $datos) {
            foreach ($jornadasCompletas as $indice => $partidosJornada) {
                $fechaJornada = $fechaInicio->copy()->addDays(
                    $indice * (int) $datos['dias_entre_jornadas']
                );

                foreach ($partidosJornada as $indicePartido => $partido) {
                    $fechaPartido = $fechaJornada->copy()
                        ->addMinutes($indicePartido * 90);

                    Partido::create([
                        'fecha_hora' => $fechaPartido,
                        'lugar' => $datos['sede'],
                        'equipo_local_id' => $partido['local']->id,
                        'equipo_visitante_id' => $partido['visitante']->id,
                        'puntos_local' => null,
                        'puntos_visitante' => null,
                        'estado' => 'programado',
                    ]);
                }
            }
        });

        return redirect()
            ->route('partidos.index')
            ->with('success', 'Calendario generado correctamente.');
    }


    public function create(): View
    {
        return view('partidos.crear', [
            'equipos' => Equipo::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $partido = Partido::create($this->validarPartido($request));

        return redirect()
            ->route('partidos.show', $partido)
            ->with('success', 'Partido registrado correctamente.');
    }

    public function show(Partido $partido): View
    {
        $partido->load(['local', 'visitante']);

        return view('partidos.detalle', compact('partido'));
    }

    public function edit(Partido $partido): View
    {
        return view('partidos.editar', [
            'partido' => $partido,
            'equipos' => Equipo::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Partido $partido): RedirectResponse
    {
        $partido->update($this->validarPartido($request));

        return redirect()
            ->route('partidos.show', $partido)
            ->with('success', 'Partido actualizado correctamente.');
    }

    public function destroy(Partido $partido): RedirectResponse
    {
        $partido->delete();

        return redirect()
            ->route('partidos.index')
            ->with('success', 'Partido eliminado correctamente.');
    }

    private function validarPartido(Request $request): array
    {
        $datos = $request->validate([
            'fecha_hora' => ['required', 'date'],
            'lugar' => ['nullable', 'string', 'max:180'],
            'equipo_local_id' => ['required', 'exists:equipos,id'],
            'equipo_visitante_id' => ['required', 'different:equipo_local_id', 'exists:equipos,id'],
            'estado' => ['required', Rule::in(['programado', 'finalizado'])],
            'puntos_local' => ['nullable', 'required_if:estado,finalizado', 'integer', 'min:0', 'max:300'],
            'puntos_visitante' => ['nullable', 'required_if:estado,finalizado', 'integer', 'min:0', 'max:300'],
        ]);

        if ($datos['estado'] === 'programado') {
            $datos['puntos_local'] = null;
            $datos['puntos_visitante'] = null;

            return $datos;
        }

        if ((int) $datos['puntos_local'] === (int) $datos['puntos_visitante']) {
            throw ValidationException::withMessages([
                'puntos_visitante' => 'Un partido finalizado de básquetbol no puede quedar empatado.',
            ]);
        }

        return $datos;
    }
}