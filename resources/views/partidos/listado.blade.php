@extends('layouts.principal')
@section('title', 'Partidos')
@section('content')
<div class="actions" style="justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1 style="margin:0">Partidos</h1>
    <a class="btn" href="{{ route('partidos.create') }}">Nuevo partido</a>
</div>

<div class="card" style="border-top:4px solid var(--nba-blue);">
    <form method="GET" action="{{ route('partidos.index') }}">
        <div class="grid" style="align-items:end;">
            <div class="field" style="margin-bottom:0;">
                <label for="filtro-equipo">Equipo</label>
                <select id="filtro-equipo" name="equipo_id">
                    <option value="">Todos los equipos</option>
                    @foreach ($equipos as $equipo)
                        <option value="{{ $equipo->id }}" @selected((string) ($filtros['equipo_id'] ?? '') === (string) $equipo->id)>{{ $equipo->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="margin-bottom:0;">
                <label for="filtro-estado">Estado</label>
                <select id="filtro-estado" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="programado" @selected(($filtros['estado'] ?? '') === 'programado')>Programado</option>
                    <option value="finalizado" @selected(($filtros['estado'] ?? '') === 'finalizado')>Finalizado</option>
                </select>
            </div>
            <div class="field" style="margin-bottom:0;">
                <label for="filtro-desde">Desde</label>
                <input id="filtro-desde" type="date" name="fecha_desde" value="{{ $filtros['fecha_desde'] ?? '' }}">
            </div>
            <div class="field" style="margin-bottom:0;">
                <label for="filtro-hasta">Hasta</label>
                <input id="filtro-hasta" type="date" name="fecha_hasta" value="{{ $filtros['fecha_hasta'] ?? '' }}">
            </div>
            <div class="actions" style="padding-bottom:2px;">
                <button class="btn btn-secondary" type="submit">Filtrar</button>
                <a class="btn" style="background:#64748b;border-color:#64748b;" href="{{ route('partidos.index') }}">Limpiar</a>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <table>
        <thead><tr><th>Fecha</th><th>Encuentro</th><th>Lugar</th><th>Estado</th><th>Marcador</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($partidos as $partido)
                <tr>
                    <td>{{ $partido->fecha_hora->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $partido->local->nombre }}</strong> vs <strong>{{ $partido->visitante->nombre }}</strong></td>
                    <td>{{ $partido->lugar ?: '-' }}</td>
                    <td><span class="badge {{ $partido->estado === 'finalizado' ? 'badge-finalizado' : 'badge-programado' }}">{{ ucfirst($partido->estado) }}</span></td>
                    <td>@if($partido->estado === 'finalizado')<strong>{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</strong>@else - @endif</td>
                    <td class="actions">
                        <a class="btn btn-secondary" href="{{ route('partidos.show', $partido) }}">Ver</a>
                        <a class="btn" href="{{ route('partidos.edit', $partido) }}">Editar</a>
                        <form method="POST" action="{{ route('partidos.destroy', $partido) }}" onsubmit="return confirm('¿Eliminar partido?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Eliminar</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No se encontraron partidos con los criterios seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:15px">{{ $partidos->links() }}</div>
</div>
@endsection
