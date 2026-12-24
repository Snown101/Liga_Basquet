@extends('layouts.principal')
@section('title', 'Estadísticas')
@section('content')
<h1>Resultados y estadísticas</h1>
<div class="actions no-print" style="margin-bottom:18px">
    <a class="btn" href="{{ route('estadisticas.exportar') }}">Descargar CSV</a>
</div>

<h2>Líderes individuales</h2>
<div class="grid">
    @foreach(['pts'=>'Máximo Anotador','reb'=>'Líder en Rebotes','ast'=>'Líder en Asistencias'] as $tipo=>$titulo)
        @php $lider = $lideres[$tipo]; $valor = $tipo === 'pts' ? 'puntos' : ($tipo === 'reb' ? 'rebotes' : 'asistencias'); @endphp
        <div class="card">
            <h3>{{ $titulo }}</h3>
            @if($lider)
                <strong>{{ $lider->jugador }}</strong><br>{{ $lider->equipo }}
                <p class="metric">{{ number_format($lider->$valor / max(1, $lider->pj), 2) }}</p>
                <small>Promedio por partido ({{ strtoupper($tipo) }})</small>
            @else
                <p>Aún no hay estadísticas individuales cargadas.</p>
            @endif
        </div>
    @endforeach
</div>

<div class="card">
<h2>Tabla de Goleadores (Top 10)</h2>
<table><thead><tr><th>#</th><th>Jugador</th><th>Equipo</th><th>PJ</th><th>PTS</th><th>PPP</th><th>REB</th><th>AST</th></tr></thead><tbody>
@forelse($ranking as $jugador)
<tr><td>{{ $loop->iteration }}</td><td>{{ $jugador->jugador }}</td><td>{{ $jugador->equipo }}</td><td>{{ $jugador->pj }}</td><td>{{ $jugador->puntos }}</td><td>{{ number_format($jugador->ppp, 2) }}</td><td>{{ $jugador->rebotes }}</td><td>{{ $jugador->asistencias }}</td></tr>
@empty<tr><td colspan="8">Aún no existen estadísticas individuales cargadas.</td></tr>@endforelse
</tbody></table>
</div>

<div class="card">
<h2>Tabla general</h2>
<table><thead><tr><th>#</th><th>Equipo</th><th>PJ</th><th>PG</th><th>PP</th><th>PF</th><th>PC</th><th>DIF</th><th>Efectividad</th></tr></thead><tbody>
@forelse($tabla as $fila)
<tr><td>{{ $loop->iteration }}</td><td>{{ $fila['equipo']->nombre }}</td><td>{{ $fila['pj'] }}</td><td>{{ $fila['pg'] }}</td><td>{{ $fila['pp'] }}</td><td>{{ $fila['pf'] }}</td><td>{{ $fila['pc'] }}</td><td>{{ $fila['dif'] > 0 ? '+' : '' }}{{ $fila['dif'] }}</td><td>{{ $fila['efectividad'] }}%</td></tr>
@empty<tr><td colspan="9">No hay equipos registrados.</td></tr>@endforelse
</tbody></table></div>
<div class="card">
<h2>Últimos resultados</h2><table><thead><tr><th>Fecha</th><th>Partido</th><th>Marcador</th></tr></thead><tbody>
@forelse($ultimosPartidos as $partido)
<tr><td>{{ $partido->fecha_hora->format('d/m/Y') }}</td><td>{{ $partido->local->nombre }} vs {{ $partido->visitante->nombre }}</td><td><strong>{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</strong></td></tr>
@empty<tr><td colspan="3">Aún no existen resultados finalizados.</td></tr>@endforelse
</tbody></table></div>
@endsection
