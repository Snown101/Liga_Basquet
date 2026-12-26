
@extends('layouts.principal')

@section('title', 'Estadísticas')

@section('content')

<div class="actions" style="justify-content:space-between;align-items:center;margin-bottom:18px;">
    <h1 style="margin:0">Resultados y estadísticas</h1>

    <a class="btn btn-success no-print" href="{{ route('estadisticas.csv') }}">
        Descargar CSV
    </a>
</div>

{{-- Tabla general de equipos --}}
<div class="card">
    <h2>Tabla general</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Equipo</th>
                <th>PJ</th>
                <th>PG</th>
                <th>PP</th>
                <th>PF</th>
                <th>PC</th>
                <th>DIF</th>
                <th>Efectividad</th>
                <th>Últimos 5</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tabla as $fila)
                <tr>
                    <td><strong>{{ $loop->iteration }}</strong></td>

                    <td>
                        <span class="team-label">
                            <strong>{{ $fila['equipo']->nombre }}</strong>
                        </span>
                    </td>

                    <td>{{ $fila['pj'] }}</td>
                    <td>{{ $fila['pg'] }}</td>
                    <td>{{ $fila['pp'] }}</td>
                    <td>{{ $fila['pf'] }}</td>
                    <td>{{ $fila['pc'] }}</td>

                    <td>
                        {{ $fila['dif'] > 0 ? '+' : '' }}{{ $fila['dif'] }}
                    </td>

                    <td>{{ $fila['efectividad'] }}%</td>

                    <td>
                        @if (count($fila['racha']) > 0)
                            <span class="racha-wrap">
                                @foreach ($fila['racha'] as $res)
                                    <span class="racha-badge {{ $res === 'G' ? 'racha-g' : 'racha-p' }}">
                                        {{ $res }}
                                    </span>
                                @endforeach
                            </span>
                        @else
                            <span class="muted">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="muted" style="margin:12px 0 0;font-size:.86rem;">
        <span class="racha-badge racha-g" style="width:18px;height:18px;font-size:.65rem;">G</span>
        = Ganado &nbsp;·&nbsp;

        <span class="racha-badge racha-p" style="width:18px;height:18px;font-size:.65rem;">P</span>
        = Perdido &nbsp;·&nbsp;

        Ordenados del más antiguo al más reciente.
    </p>
</div>

{{-- Líderes individuales --}}
<h2 style="border:0;margin-top:8px;">
    Líderes individuales de la liga
</h2>

<div class="grid">

    {{-- Máximo anotador --}}
    <div class="card">
        <div class="muted">Máximo anotador</div>

        @if ($liderPuntos)
            <div class="metric">{{ $liderPuntos['pts'] }} PTS</div>

            <div>
                <strong>
                    {{ $liderPuntos['jugador']->nombre }}
                    {{ $liderPuntos['jugador']->apellido }}
                </strong>
                — {{ $liderPuntos['equipo']->nombre }}
            </div>

            <div class="muted">
                {{ $liderPuntos['ppp'] }} PPP (Puntos por partido)
            </div>
        @else
            <div class="metric">—</div>
            <div class="muted">Sin estadísticas registradas</div>
        @endif
    </div>

    {{-- Líder en rebotes --}}
    <div class="card">
        <div class="muted">Líder en rebotes</div>

        @if ($liderRebotes)
            <div class="metric">{{ $liderRebotes['reb'] }} REB</div>

            <div>
                <strong>
                    {{ $liderRebotes['jugador']->nombre }}
                    {{ $liderRebotes['jugador']->apellido }}
                </strong>
                — {{ $liderRebotes['equipo']->nombre }}
            </div>

            <div class="muted">
                {{ $liderRebotes['rpp'] }} RPP (Rebotes por partido)
            </div>
        @else
            <div class="metric">—</div>
            <div class="muted">Sin estadísticas registradas</div>
        @endif
    </div>

    {{-- Líder en asistencias --}}
    <div class="card">
        <div class="muted">Líder en asistencias</div>

        @if ($liderAsistencias)
            <div class="metric">{{ $liderAsistencias['ast'] }} AST</div>

            <div>
                <strong>
                    {{ $liderAsistencias['jugador']->nombre }}
                    {{ $liderAsistencias['jugador']->apellido }}
                </strong>
                — {{ $liderAsistencias['equipo']->nombre }}
            </div>

            <div class="muted">
                {{ $liderAsistencias['app'] }} APP (Asistencias por partido)
            </div>
        @else
            <div class="metric">—</div>
            <div class="muted">Sin estadísticas registradas</div>
        @endif
    </div>

</div>

{{-- Ranking de goleadores --}}
<div class="card" style="border-top:4px solid var(--nba-blue);">
    <h2>Tabla de goleadores (Top 10)</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Jugador</th>
                <th>Equipo</th>
                <th>PJ</th>
                <th>PTS</th>
                <th>PPP</th>
                <th>REB</th>
                <th>AST</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($goleadores as $fila)
                <tr>
                    <td><strong>{{ $loop->iteration }}</strong></td>

                    <td>
                        <strong>
                            {{ $fila['jugador']->nombre }}
                            {{ $fila['jugador']->apellido }}
                        </strong>
                    </td>

                    <td>
                        <span class="team-label">
                            {{ $fila['equipo']->nombre }}
                        </span>
                    </td>

                    <td>{{ $fila['pj'] }}</td>
                    <td><strong>{{ $fila['pts'] }}</strong></td>
                    <td>{{ number_format($fila['ppp'], 1) }}</td>
                    <td>{{ $fila['reb'] }}</td>
                    <td>{{ $fila['ast'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        Aún no existen estadísticas individuales cargadas en partidos finalizados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Últimos resultados --}}
<div class="card">
    <h2>Últimos resultados</h2>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Partido</th>
                <th>Marcador</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($ultimosPartidos as $partido)
                <tr>
                    <td>
                        {{ $partido->fecha_hora->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $partido->local->nombre }}
                        vs
                        {{ $partido->visitante->nombre }}
                    </td>

                    <td>
                        <strong>
                            {{ $partido->puntos_local }}
                            -
                            {{ $partido->puntos_visitante }}
                        </strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        Aún no existen resultados finalizados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
