<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Partido;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ControladorPublico extends Controlador
{
    public function index(): View
    {
        $equipos = Equipo::orderBy('nombre')->get();

        $partidosFinalizados = Partido::with(['local', 'visitante'])
            ->where('estado', 'finalizado')
            ->orderByDesc('fecha_hora')
            ->get();

        return view('publico.inicio', [
            'cantidadEquipos' => $equipos->count(),
            'cantidadJugadores' => Jugador::count(),
            'cantidadPartidos' => Partido::count(),
            'cantidadFinalizados' => $partidosFinalizados->count(),

            'proximos' => Partido::with(['local', 'visitante'])
                ->where('estado', 'programado')
                ->where('fecha_hora', '>=', now())
                ->orderBy('fecha_hora')
                ->limit(3)
                ->get(),

            'tabla' => $this->construirTabla(
                $equipos,
                $partidosFinalizados
            ),

            'ultimosPartidos' => $partidosFinalizados->take(4),
        ]);
    }

    private function construirTabla(
        Collection $equipos,
        Collection $partidos
    ): Collection {
        return $equipos->map(function (Equipo $equipo) use ($partidos): array {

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

            $cantidadJugados = $jugados->count();

            return [
                'equipo' => $equipo,
                'pj' => $cantidadJugados,
                'pg' => $ganados,
                'pp' => $perdidos,
                'dif' => $puntosFavor - $puntosContra,

                'efectividad' => $cantidadJugados > 0
                    ? round(($ganados / $cantidadJugados) * 100, 1)
                    : 0,
            ];

        })->sort(
            fn (array $a, array $b): int =>
                [$b['pg'], $b['dif']] <=> [$a['pg'], $a['dif']]
        )->values();
    }
}