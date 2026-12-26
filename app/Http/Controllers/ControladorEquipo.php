<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ControladorEquipo extends Controlador
{
    public function index(): View
    {
        return view('equipos.listado', [
            'equipos' => Equipo::withCount('jugadores')->orderBy('nombre')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('equipos.crear');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validarEquipo($request);
        $equipo = Equipo::create($data);

        return redirect()->route('equipos.show', $equipo)->with('success', 'Equipo registrado.');
    }

    public function show(Equipo $equipo): View
    {
        $equipo->load(['jugadores' => fn ($q) => $q->orderBy('apellido')->orderBy('nombre')]);

        return view('equipos.detalle', compact('equipo'));
    }

    public function edit(Equipo $equipo): View
    {
        return view('equipos.editar', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo): RedirectResponse
    {
        $data = $this->validarEquipo($request, $equipo);
        $equipo->update($data);

        return redirect()->route('equipos.show', $equipo)->with('success', 'Equipo actualizado.');
    }

    public function destroy(Equipo $equipo): RedirectResponse
    {
        if ($equipo->partidosComoLocal()->exists() || $equipo->partidosComoVisitante()->exists()) {
            return back()->withErrors(['equipo' => 'No se puede eliminar un equipo que ya participa en partidos.']);
        }
        $equipo->delete();

        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado.');
    }

    private function validarEquipo(Request $request, ?Equipo $equipo = null): array
    {
        $uniqueRule = 'unique:equipos,nombre';
        if ($equipo !== null) {
            $uniqueRule .= ',' . $equipo->id;
        }

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:120', $uniqueRule],
            'siglas' => ['nullable', 'string', 'max:3', 'regex:/^[A-Za-z0-9]{1,3}$/'],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'ciudad' => ['required', 'string', 'max:120'],
            'entrenador' => ['nullable', 'string', 'max:120'],
        ], [
            'siglas.regex' => 'Las siglas solo pueden contener entre 1 y 3 letras o números.',
            'color.regex' => 'El color debe tener formato hexadecimal válido (por ejemplo #1D428A).',
        ]);

        $siglas = trim((string) ($data['siglas'] ?? ''));
        $data['siglas'] = $siglas !== '' ? strtoupper($siglas) : null;
        $data['color'] = ! empty($data['color']) ? strtoupper($data['color']) : '#1D428A';

        return $data;
    }
}
