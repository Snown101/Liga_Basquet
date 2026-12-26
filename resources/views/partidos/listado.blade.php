
@extends('layouts.principal')

@section('title', 'Partidos')

@section('content')

{{-- ENCABEZADO --}}
<div class="actions" style="justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h1 style="margin:0">Partidos</h1>

    <div class="actions">
        <a class="btn btn-secondary" href="{{ route('partidos.calendario') }}">
            Generar calendario
        </a>

        <a class="btn" href="{{ route('partidos.create') }}">
            Nuevo partido
        </a>
    </div>
</div>

{{-- FILTROS DE PARTIDOS --}}
<div class="card" style="border-top:4px solid var(--nba-blue);">

    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
        <h2 style="margin:0;border:0;padding:0;">
            Filtrar partidos
        </h2>

        <span class="badge badge-programado">
            Búsqueda avanzada
        </span>
    </div>

    <form method="GET" action="{{ route('partidos.index') }}">

        <div class="grid" style="align-items:end;">

            {{-- FILTRO POR EQUIPO --}}
            <div class="field" style="margin-bottom:0;">
                <label for="equipo_id">Equipo</label>

                <select name="equipo_id" id="equipo_id">
                    <option value="">Todos los equipos</option>

                    @foreach ($equipos as $equipo)
                        <option
                            value="{{ $equipo->id }}"
                            @selected((string) ($filtros['equipo_id'] ?? '') === (string) $equipo->id)
                        >
                            {{ $equipo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- FILTRO POR ESTADO --}}
            <div class="field" style="margin-bottom:0;">
                <label for="estado">Estado</label>

                <select name="estado" id="estado">
                    <option value="">Todos los estados</option>

                    <option
                        value="programado"
                        @selected(($filtros['estado'] ?? '') === 'programado')
                    >
                        Programado
                    </option>

                    <option
                        value="finalizado"
                        @selected(($filtros['estado'] ?? '') === 'finalizado')
                    >
                        Finalizado
                    </option>
                </select>
            </div>

            {{-- FECHA INICIAL --}}
            <div class="field" style="margin-bottom:0;">
                <label for="fecha_desde">Fecha desde</label>

                <input
                    type="date"
                    name="fecha_desde"
                    id="fecha_desde"
                    value="{{ $filtros['fecha_desde'] ?? '' }}"
                >
            </div>

            {{-- FECHA FINAL --}}
            <div class="field" style="margin-bottom:0;">
                <label for="fecha_hasta">Fecha hasta</label>

                <input
                    type="date"
                    name="fecha_hasta"
                    id="fecha_hasta"
                    value="{{ $filtros['fecha_hasta'] ?? '' }}"
                    min="{{ $filtros['fecha_desde'] ?? '' }}"
                >
            </div>

        </div>

        {{-- BOTONES --}}
        <div class="actions" style="margin-top:18px;">
            <button type="submit" class="btn btn-secondary">
                Filtrar partidos
            </button>

            <a href="{{ route('partidos.index') }}" class="btn btn-muted">
                Limpiar filtros
            </a>
        </div>

    </form>
</div>

{{-- RESULTADOS --}}
<div class="card">

    <div class="actions" style="justify-content:space-between;margin-bottom:16px;">
        <h2 style="margin:0;border:0;padding:0;">
            Listado de partidos
        </h2>

        <span class="muted">
            {{ $partidos->total() }} partido(s) encontrado(s)
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Encuentro</th>
                <th>Lugar</th>
                <th>Estado</th>
                <th>Marcador</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($partidos as $partido)
                <tr>

                    <td>
                        {{ $partido->fecha_hora->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        <div class="team-label">
                            <strong>{{ $partido->local->nombre }}</strong>
                        </div>

                        <span class="muted" style="margin:0 5px;">
                            vs
                        </span>

                        <div class="team-label">
                            <strong>{{ $partido->visitante->nombre }}</strong>
                        </div>
                    </td>

                    <td>
                        {{ $partido->lugar ?: '-' }}
                    </td>

                    <td>
                        <span class="badge {{ $partido->estado === 'finalizado' ? 'badge-finalizado' : 'badge-programado' }}">
                            {{ ucfirst($partido->estado) }}
                        </span>
                    </td>

                    <td>
                        @if ($partido->estado === 'finalizado')
                            <strong>
                                {{ $partido->puntos_local }} -
                                {{ $partido->puntos_visitante }}
                            </strong>
                        @else
                            <span class="muted">Pendiente</span>
                        @endif
                    </td>

                    <td>
                        <div class="actions">

                            <a
                                class="btn btn-secondary"
                                href="{{ route('partidos.show', $partido) }}"
                            >
                                Ver
                            </a>

                            <a
                                class="btn"
                                href="{{ route('partidos.edit', $partido) }}"
                            >
                                Editar
                            </a>

                            <form
                                method="POST"
                                action="{{ route('partidos.destroy', $partido) }}"
                                onsubmit="return confirm('¿Estás seguro de eliminar este partido?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger" type="submit">
                                    Eliminar
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:30px;">
                        <strong>No se encontraron partidos.</strong>

                        <p class="muted" style="margin:8px 0 0;">
                            Prueba modificando los filtros de búsqueda.
                        </p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PAGINACIÓN --}}
    <div style="margin-top:18px;">
        {{ $partidos->withQueryString()->links() }}
    </div>

</div>

@endsection
