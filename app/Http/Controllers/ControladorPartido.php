<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ControladorPartido extends Controlador
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'equipo_id' => ['nullable', 'integer', 'exists:equipos,id'],
            'estado' => ['nullable', Rule::in(['programado', 'finalizado'])],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date'],
        ]);

        $consulta = Partido::with(['local', 'visitante']);

        if (! empty($filtros['equipo_id'])) {
            $equipoId = (int) $filtros['equipo_id'];
            $consulta->where(function ($q) use ($equipoId): void {
                $q->where('equipo_local_id', $equipoId)
                    ->orWhere('equipo_visitante_id', $equipoId);
            });
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        if (! empty($filtros['fecha_desde'])) {
            $consulta->whereDate('fecha_hora', '>=', $filtros['fecha_desde']);
        }

        if (! empty($filtros['fecha_hasta'])) {
            $consulta->whereDate('fecha_hora', '<=', $filtros['fecha_hasta']);
        }

        return view('partidos.listado', [
            'partidos' => $consulta->orderByDesc('fecha_hora')->paginate(12)->withQueryString(),
            'equipos' => Equipo::orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }

    public function create(): View
    {
        return view('partidos.crear', ['equipos' => Equipo::orderBy('nombre')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $partido = Partido::create($this->validarPartido($request));

        return redirect()->route('partidos.show', $partido)->with('success', 'Partido registrado correctamente.');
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

        return redirect()->route('partidos.show', $partido)->with('success', 'Partido actualizado correctamente.');
    }

    public function destroy(Partido $partido): RedirectResponse
    {
        $partido->delete();

        return redirect()->route('partidos.index')->with('success', 'Partido eliminado correctamente.');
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
