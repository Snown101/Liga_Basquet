@extends('layouts.principal')
@section('title', 'Portal Público — Liga de Básquetbol')

@section('content')
<div class="actions" style="justify-content:space-between;align-items:center;margin-bottom:18px;">
    <h1 style="margin:0">Portal público de la liga</h1>
    <span class="badge badge-programado">Vista pública · Solo lectura</span>
</div>

<div class="grid">
    <div class="card"><div class="muted">Equipos</div><div class="metric">{{ $totalEquipos }}</div></div>
    <div class="card"><div class="muted">Jugadores</div><div class="metric">{{ $totalJugadores }}</div></div>
    <div class="card"><div class="muted">Partidos</div><div class="metric">{{ $totalPartidos }}</div></div>
    <div class="card"><div class="muted">Finalizados</div><div class="metric">{{ $totalFinalizados }}</div></div>
</div>

<div class="card" id="calendario">
    <h2>Próximos partidos</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Encuentro</th><th>Lugar</th><th>Estado</th></tr></thead>
        <tbody>
            @forelse ($proximos as $partido)
                <tr>
                    <td>{{ $partido->fecha_hora->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $partido->local->nombre }}</strong> vs <strong>{{ $partido->visitante->nombre }}</strong></td>
                    <td>{{ $partido->lugar ?: '-' }}</td>
                    <td><span class="badge badge-programado">Programado</span></td>
                </tr>
            @empty
                <tr><td colspan="4">No hay partidos programados por el momento.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card" id="posiciones">
    <h2>Tabla de posiciones</h2>
    <table>
        <thead><tr><th>#</th><th>Equipo</th><th>PJ</th><th>PG</th><th>PP</th><th>PF</th><th>PC</th><th>DIF</th><th>Efectividad</th></tr></thead>
        <tbody>
            @forelse ($tabla as $fila)
                <tr>
                    <td><strong>{{ $loop->iteration }}</strong></td>
                    <td><strong>{{ $fila['equipo']->nombre }}</strong></td>
                    <td>{{ $fila['pj'] }}</td>
                    <td>{{ $fila['pg'] }}</td>
                    <td>{{ $fila['pp'] }}</td>
                    <td>{{ $fila['pf'] }}</td>
                    <td>{{ $fila['pc'] }}</td>
                    <td>{{ $fila['dif'] > 0 ? '+' : '' }}{{ $fila['dif'] }}</td>
                    <td>{{ $fila['efectividad'] }}%</td>
                </tr>
            @empty
                <tr><td colspan="9">Aún no hay equipos registrados en la liga.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Últimos resultados</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Partido</th><th>Lugar</th><th>Marcador</th></tr></thead>
        <tbody>
            @forelse ($ultimosPartidos as $partido)
                <tr>
                    <td>{{ $partido->fecha_hora->format('d/m/Y') }}</td>
                    <td>{{ $partido->local->nombre }} vs {{ $partido->visitante->nombre }}</td>
                    <td>{{ $partido->lugar ?: '-' }}</td>
                    <td><strong>{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="4">Aún no existen partidos finalizados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
