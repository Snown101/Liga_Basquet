<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EstadisticaPartido;
use App\Models\Partido;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ControladorEstadistica extends Controlador
{
    /**
     * Mostrar la tabla general de estadísticas.
     */
    public function index(): View
    {
        $equipos = Equipo::orderBy('nombre')->get();

        $partidosFinalizados = Partido::with(['local', 'visitante'])
            ->where('estado', 'finalizado')
            ->orderByDesc('fecha_hora')
            ->get();

        // Estadísticas generales de los equipos.
        $tabla = $this->construirTabla(
            $equipos,
            $partidosFinalizados
        );

        // Estadísticas individuales de los jugadores.
        $rankingJugadores = $this->construirRankingJugadores();

        // Líder en puntos.
        $liderPuntos = $rankingJugadores->first();

        // Líder en rebotes.
        $liderRebotes = $rankingJugadores
            ->sort(
                fn (array $a, array $b): int =>
                    [$b['reb'], $b['rpp']] <=> [$a['reb'], $a['rpp']]
            )
            ->first();

        // Líder en asistencias.
        $liderAsistencias = $rankingJugadores
            ->sort(
                fn (array $a, array $b): int =>
                    [$b['ast'], $b['app']] <=> [$a['ast'], $a['app']]
            )
            ->first();

        return view('estadisticas.tabla_general', [
            'tabla' => $tabla,
            'ultimosPartidos' => $partidosFinalizados->take(10),

            // Ranking de los diez mejores jugadores.
            'goleadores' => $rankingJugadores->take(10),

            // Líderes individuales.
            'liderPuntos' => $liderPuntos,
            'liderRebotes' => $liderRebotes,
            'liderAsistencias' => $liderAsistencias,
        ]);
    }

    /**
     * Exportar la clasificación general a formato CSV.
     */
    public function exportarCsv(): StreamedResponse
    {
        $equipos = Equipo::orderBy('nombre')->get();

        $partidosFinalizados = Partido::where('estado', 'finalizado')
            ->orderByDesc('fecha_hora')
            ->get();

        $tabla = $this->construirTabla(
            $equipos,
            $partidosFinalizados
        );

        return response()->streamDownload(function () use ($tabla): void {
            $salida = fopen('php://output', 'w');

            if ($salida === false) {
                return;
            }

            // BOM UTF-8 para compatibilidad con Excel.
            fwrite($salida, "\xEF\xBB\xBF");

            // Encabezados del archivo CSV.
            fputcsv($salida, [
                'Posición',
                'Equipo',
                'PJ',
                'PG',
                'PP',
                'PF',
                'PC',
                'DIF',
                'Efectividad',
            ]);

            foreach ($tabla as $indice => $fila) {
                $dif = ($fila['dif'] > 0 ? '+' : '') . $fila['dif'];

                fputcsv($salida, [
                    $indice + 1,
                    $fila['equipo']->nombre,
                    $fila['pj'],
                    $fila['pg'],
                    $fila['pp'],
                    $fila['pf'],
                    $fila['pc'],
                    $dif,
                    $fila['efectividad'] . '%',
                ]);
            }

            fclose($salida);

        }, 'posiciones_liga.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Construir la clasificación general de los equipos.
     */
    private function construirTabla(
        Collection $equipos,
        Collection $partidos
    ): Collection {
        return $equipos->map(function (Equipo $equipo) use ($partidos): array {

            // Obtener los partidos finalizados del equipo.
            $jugados = $partidos->filter(
                fn (Partido $partido): bool =>
                    $partido->equipo_local_id === $equipo->id ||
                    $partido->equipo_visitante_id === $equipo->id
            );

            $ganados = 0;
            $perdidos = 0;
            $puntosFavor = 0;
            $puntosContra = 0;

            foreach ($jugados as $partido) {
                $esLocal = $partido->equipo_local_id === $equipo->id;

                $pf = (int) (
                    $esLocal
                        ? $partido->puntos_local
                        : $partido->puntos_visitante
                );

                $pc = (int) (
                    $esLocal
                        ? $partido->puntos_visitante
                        : $partido->puntos_local
                );

                $puntosFavor += $pf;
                $puntosContra += $pc;

                if ($pf > $pc) {
                    $ganados++;
                } else {
                    $perdidos++;
                }
            }

            // Calcular la racha de los últimos cinco partidos.
            $racha = $jugados
                ->sortByDesc('fecha_hora')
                ->take(5)
                ->reverse()
                ->map(function (Partido $partido) use ($equipo): string {
                    $esLocal = $partido->equipo_local_id === $equipo->id;

                    $pf = (int) (
                        $esLocal
                            ? $partido->puntos_local
                            : $partido->puntos_visitante
                    );

                    $pc = (int) (
                        $esLocal
                            ? $partido->puntos_visitante
                            : $partido->puntos_local
                    );

                    return $pf > $pc ? 'G' : 'P';
                })
                ->values()
                ->all();

            $cantidadJugados = $jugados->count();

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

            // Ordenar por victorias, diferencia de puntos y puntos a favor.
            return [
                $b['pg'],
                $b['dif'],
                $b['pf'],
            ] <=> [
                $a['pg'],
                $a['dif'],
                $a['pf'],
            ];

        })->values();
    }

    /**
     * Construir el ranking individual de jugadores.
     */
    private function construirRankingJugadores(): Collection
    {
        // Evitar errores si el modelo o la tabla todavía no existen.
        if (
            ! class_exists(EstadisticaPartido::class) ||
            ! Schema::hasTable('estadisticas_partido')
        ) {
            return collect();
        }

        // Obtener estadísticas de partidos finalizados.
        $registros = EstadisticaPartido::with(['jugador.equipo'])
            ->whereHas(
                'partido',
                fn ($q) => $q->where('estado', 'finalizado')
            )
            ->get()
            ->filter(
                fn (EstadisticaPartido $item): bool =>
                    $item->jugador !== null &&
                    $item->jugador->equipo !== null
            );

        // Agrupar estadísticas por jugador.
        return $registros
            ->groupBy('jugador_id')
            ->map(function (Collection $items): array {

                /** @var EstadisticaPartido $primero */
                $primero = $items->first();

                $pj = $items->count();

                $pts = (int) $items->sum('puntos');
                $reb = (int) $items->sum('rebotes');
                $ast = (int) $items->sum('asistencias');

                return [
                    'jugador' => $primero->jugador,
                    'equipo' => $primero->jugador->equipo,

                    'pj' => $pj,

                    'pts' => $pts,
                    'ppp' => $pj > 0
                        ? round($pts / $pj, 1)
                        : 0.0,

                    'reb' => $reb,
                    'rpp' => $pj > 0
                        ? round($reb / $pj, 1)
                        : 0.0,

                    'ast' => $ast,
                    'app' => $pj > 0
                        ? round($ast / $pj, 1)
                        : 0.0,
                ];
            })
            ->sort(function (array $a, array $b): int {

                // Ordenar por puntos totales, promedio, rebotes y asistencias.
                return [
                    $b['pts'],
                    $b['ppp'],
                    $b['reb'],
                    $b['ast'],
                ] <=> [
                    $a['pts'],
                    $a['ppp'],
                    $a['reb'],
                    $a['ast'],
                ];

            })
            ->values();
    }
}
