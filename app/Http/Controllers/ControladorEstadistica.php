<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EstadisticaPartido;
use App\Models\Partido;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ControladorEstadistica extends Controlador
{
    public function index(): View
    {
        $equipos = Equipo::orderBy('nombre')->get();
        $partidosFinalizados = Partido::with(['local', 'visitante'])
            ->where('estado', 'finalizado')->orderByDesc('fecha_hora')->get();

        $tabla = $this->construirTabla($equipos, $partidosFinalizados);
        $ranking = $this->rankingJugadores();
        $lideres = [
            'pts' => $ranking->sortByDesc('puntos')->first(),
            'reb' => $ranking->sortByDesc('rebotes')->first(),
            'ast' => $ranking->sortByDesc('asistencias')->first(),
        ];

        return view('estadisticas.tabla_general', [
            'tabla' => $tabla,
            'ultimosPartidos' => $partidosFinalizados->take(10),
            'ranking' => $ranking->take(10)->values(),
            'lideres' => $lideres,
        ]);
    }

    public function exportar(): Response
    {
        $equipos = Equipo::orderBy('nombre')->get();
        $partidos = Partido::where('estado', 'finalizado')->get();
        $tabla = $this->construirTabla($equipos, $partidos);

        $csv = fopen('php://temp', 'r+');
        // UTF-8 con BOM para compatibilidad con Excel.
        fwrite($csv, "\\xEF\\xBB\\xBF");
        fputcsv($csv, ['Pos', 'Equipo', 'PJ', 'PG', 'PP', 'PF', 'PC', 'DIF', 'Efectividad']);

        foreach ($tabla as $i => $fila) {
            fputcsv($csv, [$i + 1, $fila['equipo']->nombre, $fila['pj'], $fila['pg'], $fila['pp'],
                $fila['pf'], $fila['pc'], $fila['dif'], $fila['efectividad'] . '%']);
        }
        rewind($csv);
        $contenido = stream_get_contents($csv);
        fclose($csv);

        return response($contenido, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="posiciones_liga.csv"',
        ]);
    }

    private function rankingJugadores(): Collection
    {
        return EstadisticaPartido::query()
            ->join('partidos', 'estadisticas_partido.partido_id', '=', 'partidos.id')
            ->join('jugadores', 'estadisticas_partido.jugador_id', '=', 'jugadores.id')
            ->join('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
            ->where('partidos.estado', 'finalizado')
            ->selectRaw('jugadores.id as jugador_id, jugadores.nombre, jugadores.apellido, equipos.nombre as equipo')
            ->selectRaw('COUNT(DISTINCT partidos.id) as pj')
            ->selectRaw('SUM(estadisticas_partido.puntos) as puntos, SUM(estadisticas_partido.rebotes) as rebotes, SUM(estadisticas_partido.asistencias) as asistencias')
            ->groupBy('jugadores.id', 'jugadores.nombre', 'jugadores.apellido', 'equipos.nombre')
            ->get()
            ->map(function ($fila) {
                $fila->ppp = $fila->pj > 0 ? round($fila->puntos / $fila->pj, 2) : 0;
                $fila->jugador = trim($fila->nombre . ' ' . $fila->apellido);
                $fila->prom_reb = $fila->pj > 0 ? round($fila->rebotes / $fila->pj, 2) : 0;
                $fila->prom_ast = $fila->pj > 0 ? round($fila->asistencias / $fila->pj, 2) : 0;
                return $fila;
            })
            ->sort(function ($a, $b) {
                return [$b->puntos, $b->ppp] <=> [$a->puntos, $a->ppp];
            })->values();
    }

            $racha = $jugados
            ->take(5)
            ->reverse()
            ->map(function (Partido $partido) use ($equipo): string {
                $esLocal = $partido->equipo_local_id === $equipo->id;

                $pf = (int) ($esLocal ? $partido->puntos_local : $partido->puntos_visitante);
                $pc = (int) ($esLocal ? $partido->puntos_visitante : $partido->puntos_local);

                return $pf > $pc ? 'G' : 'P';
            })
            ->values();

            return [
            'equipo' => $equipo,
            'pj' => $cantidadJugados,
            'pg' => $ganados,
            'pp' => $perdidos,
            'pf' => $puntosFavor,
            'pc' => $puntosContra,
            'dif' => $puntosFavor - $puntosContra,
            'efectividad' => $cantidadJugados > 0
                ? round(($ganados / $cantidadJugados) * 100, 1)
                : 0,
            'racha' => $racha,
        ];
        })->sort(function (array $a, array $b): int {
            return [$b['pg'], $b['dif'], $b['pf']] <=> [$a['pg'], $a['dif'], $a['pf']];
        })->values();
    }
}