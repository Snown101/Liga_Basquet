<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EstadisticaPartido;
use App\Models\Partido;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ControladorPartido extends Controlador
{
    /**
     * Muestra los partidos con filtros.
     */
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'equipo_id' => ['nullable', 'integer', 'exists:equipos,id'],
            'estado' => ['nullable', Rule::in(['programado', 'finalizado'])],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ]);

        $consulta = Partido::with(['local', 'visitante']);

        if (!empty($filtros['equipo_id'])) {
            $equipoId = (int) $filtros['equipo_id'];

            $consulta->where(function ($query) use ($equipoId) {
                $query->where('equipo_local_id', $equipoId)
                    ->orWhere('equipo_visitante_id', $equipoId);
            });
        }

        if (!empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        if (!empty($filtros['fecha_desde'])) {
            $consulta->whereDate(
                'fecha_hora',
                '>=',
                $filtros['fecha_desde']
            );
        }

        if (!empty($filtros['fecha_hasta'])) {
            $consulta->whereDate(
                'fecha_hora',
                '<=',
                $filtros['fecha_hasta']
            );
        }

        return view('partidos.listado', [
            'partidos' => $consulta
                ->orderByDesc('fecha_hora')
                ->paginate(12)
                ->withQueryString(),

            'equipos' => Equipo::orderBy('nombre')->get(),
            'filtros' => $filtros,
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


    /**
     * Muestra el formulario para registrar un partido.
     */
    public function create(): View
    {
        return view('partidos.crear', [
            'equipos' => Equipo::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Registra un partido.
     */
    public function store(Request $request): RedirectResponse
    {
        $partido = Partido::create(
            $this->validarPartido($request)
        );

        return redirect()
            ->route('partidos.show', $partido)
            ->with('success', 'Partido registrado correctamente.');
    }

    /**
     * Muestra el detalle del partido y sus estadísticas.
     */
    public function show(Partido $partido): View
    {
        $partido->load([
            'local.jugadores' => fn ($query) => $query
                ->orderBy('dorsal')
                ->orderBy('apellido'),

            'visitante.jugadores' => fn ($query) => $query
                ->orderBy('dorsal')
                ->orderBy('apellido'),

            'estadisticas',
        ]);

        return view('partidos.detalle', [
            'partido' => $partido,
            'estadisticasPorJugador' => $partido->estadisticas
                ->keyBy('jugador_id'),
        ]);
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Partido $partido): View
    {
        return view('partidos.editar', [
            'partido' => $partido,
            'equipos' => Equipo::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Actualiza un partido.
     */
    public function update(
        Request $request,
        Partido $partido
    ): RedirectResponse {
        $partido->update(
            $this->validarPartido($request)
        );

        return redirect()
            ->route('partidos.show', $partido)
            ->with('success', 'Partido actualizado correctamente.');
    }

    /**
     * Elimina un partido.
     */
    public function destroy(Partido $partido): RedirectResponse
    {
        $partido->delete();

        return redirect()
            ->route('partidos.index')
            ->with('success', 'Partido eliminado correctamente.');
    }

    /**
     * Muestra el formulario para generar el calendario.
     */
    public function mostrarCalendario(): View
    {
        return view('partidos.calendario', [
            'equipos' => Equipo::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Genera automáticamente el calendario de partidos.
     */
    public function generarCalendario(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'fecha_inicio' => ['required', 'date'],
            'hora_base' => ['required', 'date_format:H:i'],
            'dias_entre_jornadas' => [
                'required',
                'integer',
                'min:1',
                'max:60',
            ],
            'lugar' => ['nullable', 'string', 'max:180'],
            'modalidad' => [
                'required',
                Rule::in(['solo_ida', 'ida_vuelta']),
            ],
        ]);

        $equipos = Equipo::orderBy('id')->get();

        if ($equipos->count() < 2) {
            throw ValidationException::withMessages([
                'equipos' => 'Se requieren al menos 2 equipos registrados para generar el calendario.',
            ]);
        }

        $jornadas = $this->construirJornadasRoundRobin(
            $equipos->pluck('id')->all(),
            $datos['modalidad'] === 'ida_vuelta'
        );

        $fechaBase = Carbon::parse(
            $datos['fecha_inicio'] . ' ' . $datos['hora_base']
        );

        $diasSalto = (int) $datos['dias_entre_jornadas'];
        $lugar = trim((string) ($datos['lugar'] ?? '')) ?: null;

        $totalCreados = 0;

        DB::transaction(function () use (
            $jornadas,
            $fechaBase,
            $diasSalto,
            $lugar,
            &$totalCreados
        ): void {
            foreach ($jornadas as $indiceJornada => $cruces) {
                $fechaJornada = $fechaBase->copy()
                    ->addDays($indiceJornada * $diasSalto);

                foreach ($cruces as $indicePartido => [$localId, $visitanteId]) {
                    Partido::create([
                        'fecha_hora' => $fechaJornada->copy()
                            ->addMinutes($indicePartido * 90),

                        'lugar' => $lugar,
                        'equipo_local_id' => $localId,
                        'equipo_visitante_id' => $visitanteId,
                        'estado' => 'programado',
                        'puntos_local' => null,
                        'puntos_visitante' => null,
                    ]);

                    $totalCreados++;
                }
            }
        });

        return redirect()
            ->route('partidos.index')
            ->with(
                'success',
                "Calendario generado correctamente: se crearon {$totalCreados} partidos programados."
            );
    }

    /**
     * Construye las jornadas mediante el sistema Round Robin.
     */
    private function construirJornadasRoundRobin(
        array $equipoIds,
        bool $idaYVuelta
    ): array {
        $lista = array_values($equipoIds);

        // Agrega un descanso cuando hay un número impar de equipos.
        if (count($lista) % 2 !== 0) {
            $lista[] = null;
        }

        $n = count($lista);
        $numJornadas = $n - 1;
        $mitad = intdiv($n, 2);

        $primeraRueda = [];

        for ($ronda = 0; $ronda < $numJornadas; $ronda++) {
            $cruces = [];

            for ($i = 0; $i < $mitad; $i++) {
                $a = $lista[$i];
                $b = $lista[$n - 1 - $i];

                if ($a === null || $b === null) {
                    continue;
                }

                $cruces[] = (
                    $i === 0 && $ronda % 2 === 1
                ) ? [$b, $a] : [$a, $b];
            }

            $primeraRueda[] = $cruces;

            // Rotación de equipos para la siguiente jornada.
            $ultimo = array_pop($lista);
            array_splice($lista, 1, 0, [$ultimo]);
        }

        if (!$idaYVuelta) {
            return $primeraRueda;
        }

        // Segunda rueda: invierte local y visitante.
        $segundaRueda = [];

        foreach ($primeraRueda as $cruces) {
            $vuelta = [];

            foreach ($cruces as [$local, $visitante]) {
                $vuelta[] = [$visitante, $local];
            }

            $segundaRueda[] = $vuelta;
        }

        return array_merge($primeraRueda, $segundaRueda);
    }

    /**
     * Guarda las estadísticas individuales de los jugadores.
     */
    public function guardarEstadisticas(
        Request $request,
        Partido $partido
    ): RedirectResponse {
        if ($partido->estado !== 'finalizado') {
            throw ValidationException::withMessages([
                'estadisticas' => 'Solo se pueden registrar estadísticas cuando el partido está finalizado.',
            ]);
        }

        $datos = $request->validate([
            'estadisticas' => ['required', 'array'],

            'estadisticas.*.puntos' => [
                'nullable',
                'integer',
                'min:0',
                'max:300',
            ],

            'estadisticas.*.rebotes' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'estadisticas.*.asistencias' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],
        ]);

        $partido->load([
            'local.jugadores',
            'visitante.jugadores',
        ]);

        $jugadoresLocalIds = $partido->local->jugadores
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $jugadoresVisitanteIds = $partido->visitante->jugadores
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $jugadoresValidos = array_merge(
            $jugadoresLocalIds,
            $jugadoresVisitanteIds
        );

        $sumaLocal = 0;
        $sumaVisitante = 0;
        $filasAGuardar = [];

        foreach ($datos['estadisticas'] as $jugadorId => $valores) {
            $jugadorId = (int) $jugadorId;

            if (!in_array($jugadorId, $jugadoresValidos, true)) {
                throw ValidationException::withMessages([
                    'estadisticas' => 'Uno de los jugadores enviados no pertenece a los equipos de este partido.',
                ]);
            }

            $puntos = (int) ($valores['puntos'] ?? 0);
            $rebotes = (int) ($valores['rebotes'] ?? 0);
            $asistencias = (int) ($valores['asistencias'] ?? 0);

            if (in_array($jugadorId, $jugadoresLocalIds, true)) {
                $sumaLocal += $puntos;
            } else {
                $sumaVisitante += $puntos;
            }

            $filasAGuardar[$jugadorId] = [
                'puntos' => $puntos,
                'rebotes' => $rebotes,
                'asistencias' => $asistencias,
            ];
        }

        // La suma individual no puede superar el marcador.
        $erroresSuma = [];

        if ($sumaLocal > (int) $partido->puntos_local) {
            $erroresSuma['estadisticas_local'] =
                "La suma de puntos de {$partido->local->nombre} ({$sumaLocal}) no puede superar su marcador ({$partido->puntos_local}).";
        }

        if ($sumaVisitante > (int) $partido->puntos_visitante) {
            $erroresSuma['estadisticas_visitante'] =
                "La suma de puntos de {$partido->visitante->nombre} ({$sumaVisitante}) no puede superar su marcador ({$partido->puntos_visitante}).";
        }

        if ($erroresSuma !== []) {
            throw ValidationException::withMessages($erroresSuma);
        }

        DB::transaction(function () use (
            $partido,
            $filasAGuardar
        ): void {
            foreach ($filasAGuardar as $jugadorId => $valores) {
                EstadisticaPartido::updateOrCreate(
                    [
                        'partido_id' => $partido->id,
                        'jugador_id' => $jugadorId,
                    ],
                    $valores
                );
            }
        });

        return redirect()
            ->route('partidos.show', $partido)
            ->with(
                'success',
                'Estadísticas por jugador guardadas correctamente.'
            );
    }

    /**
     * Valida los datos de creación y actualización de un partido.
     */
    private function validarPartido(Request $request): array
    {
        $datos = $request->validate([
            'fecha_hora' => ['required', 'date'],
            'lugar' => ['nullable', 'string', 'max:180'],

            'equipo_local_id' => [
                'required',
                'exists:equipos,id',
            ],

            'equipo_visitante_id' => [
                'required',
                'different:equipo_local_id',
                'exists:equipos,id',
            ],

            'estado' => [
                'required',
                Rule::in(['programado', 'finalizado']),
            ],

            'puntos_local' => [
                'nullable',
                'required_if:estado,finalizado',
                'integer',
                'min:0',
                'max:300',
            ],

            'puntos_visitante' => [
                'nullable',
                'required_if:estado,finalizado',
                'integer',
                'min:0',
                'max:300',
            ],
        ]);

        if ($datos['estado'] === 'programado') {
            $datos['puntos_local'] = null;
            $datos['puntos_visitante'] = null;

            return $datos;
        }

        if (
            (int) $datos['puntos_local']
            === (int) $datos['puntos_visitante']
        ) {
            throw ValidationException::withMessages([
                'puntos_visitante' => 'Un partido finalizado de básquetbol no puede quedar empatado.',
            ]);
        }

        return $datos;
    }
}