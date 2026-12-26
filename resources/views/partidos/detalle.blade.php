@extends('layouts.principal')
@section('title', 'Detalle del partido')
@section('content')

<div class="print-only" style="text-align:center;margin-bottom:14px;border-bottom:2px solid #000;padding-bottom:8px;">
    <strong style="font-size:16px;letter-spacing:.05em;">ACTA OFICIAL DEL PARTIDO — LIGA DE BÁSQUETBOL</strong>
</div>

<div class="card">
    <div class="actions" style="justify-content:space-between;align-items:flex-start;">
        <div>
            <h1 style="margin-bottom:12px;">
                <span class="team-label">
                    
                    {{ $partido->local->nombre }}
                </span>
                <span class="muted" style="margin:0 8px;font-size:.75em;">VS</span>
                <span class="team-label">
                    
                    {{ $partido->visitante->nombre }}
                </span>
            </h1>
            <p>
                <strong>Fecha:</strong> {{ $partido->fecha_hora->format('d/m/Y H:i') }}<br>
                <strong>Lugar:</strong> {{ $partido->lugar ?: '-' }}<br>
                <strong>Estado:</strong>
                <span class="badge {{ $partido->estado === 'finalizado' ? 'badge-finalizado' : 'badge-programado' }}">
                    {{ ucfirst($partido->estado) }}
                </span>
            </p>
            @if ($partido->estado === 'finalizado')
                <p class="metric">{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</p>
            @endif
        </div>
        <div class="actions no-print">
            <button type="button" class="btn btn-secondary" onclick="window.print()">Imprimir acta</button>
            <a class="btn" href="{{ route('partidos.edit', $partido) }}">Editar</a>
            <a class="btn btn-muted" href="{{ route('partidos.index') }}">Volver</a>
        </div>
    </div>
</div>

@if ($partido->estado === 'finalizado')
    @php
        $totalPtsLocal = 0; $totalRebLocal = 0; $totalAstLocal = 0;
        $totalPtsVisit = 0; $totalRebVisit = 0; $totalAstVisit = 0;
    @endphp
    <div class="card" style="border-top:4px solid var(--nba-blue);">
        <div class="actions" style="justify-content:space-between;align-items:center;margin-bottom:12px;">
            <h2 style="margin:0;border:0;padding:0;">Estadísticas por jugador (Box Score)</h2>
            <span class="badge badge-finalizado no-print">Disponible en estado Finalizado</span>
        </div>
        <form method="POST" action="{{ route('partidos.estadisticas.guardar', $partido) }}">
            @csrf
            <div class="grid-2">
                <div>
                    <h3 style="color:var(--nba-blue);margin-top:0;">Local: {{ $partido->local->nombre }}</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jugador</th>
                                <th>PTS</th>
                                <th>REB</th>
                                <th>AST</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($partido->local->jugadores as $jugador)
                                @php
                                    $est = $estadisticasPorJugador->get($jugador->id);
                                    $pts = old("estadisticas.{$jugador->id}.puntos", $est?->puntos ?? 0);
                                    $reb = old("estadisticas.{$jugador->id}.rebotes", $est?->rebotes ?? 0);
                                    $ast = old("estadisticas.{$jugador->id}.asistencias", $est?->asistencias ?? 0);
                                    $totalPtsLocal += (int) $pts;
                                    $totalRebLocal += (int) $reb;
                                    $totalAstLocal += (int) $ast;
                                @endphp
                                <tr>
                                    <td>{{ $jugador->dorsal ?? '-' }}</td>
                                    <td>
                                        <strong>{{ $jugador->nombre }} {{ $jugador->apellido }}</strong>
                                        @if ($jugador->posicion)
                                            <div class="muted" style="font-size:.82rem;">{{ $jugador->posicion }}</div>
                                        @endif
                                    </td>
                                    <td><input class="stat-input pts-local" type="number" min="0" max="300" name="estadisticas[{{ $jugador->id }}][puntos]" value="{{ $pts }}"></td>
                                    <td><input class="stat-input" type="number" min="0" max="100" name="estadisticas[{{ $jugador->id }}][rebotes]" value="{{ $reb }}"></td>
                                    <td><input class="stat-input" type="number" min="0" max="100" name="estadisticas[{{ $jugador->id }}][asistencias]" value="{{ $ast }}"></td>
                                </tr>
                            @empty
                                <tr><td colspan="5">Este equipo aún no tiene jugadores registrados.</td></tr>
                            @endforelse
                            @if ($partido->local->jugadores->isNotEmpty())
                                <tr style="background:#eff6ff;font-weight:700;">
                                    <td colspan="2">Total equipo (Marcador: {{ $partido->puntos_local }})</td>
                                    <td id="sum-local">{{ $totalPtsLocal }}</td>
                                    <td>{{ $totalRebLocal }}</td>
                                    <td>{{ $totalAstLocal }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div>
                    <h3 style="color:var(--nba-red);margin-top:0;">Visitante: {{ $partido->visitante->nombre }}</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jugador</th>
                                <th>PTS</th>
                                <th>REB</th>
                                <th>AST</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($partido->visitante->jugadores as $jugador)
                                @php
                                    $est = $estadisticasPorJugador->get($jugador->id);
                                    $pts = old("estadisticas.{$jugador->id}.puntos", $est?->puntos ?? 0);
                                    $reb = old("estadisticas.{$jugador->id}.rebotes", $est?->rebotes ?? 0);
                                    $ast = old("estadisticas.{$jugador->id}.asistencias", $est?->asistencias ?? 0);
                                    $totalPtsVisit += (int) $pts;
                                    $totalRebVisit += (int) $reb;
                                    $totalAstVisit += (int) $ast;
                                @endphp
                                <tr>
                                    <td>{{ $jugador->dorsal ?? '-' }}</td>
                                    <td>
                                        <strong>{{ $jugador->nombre }} {{ $jugador->apellido }}</strong>
                                        @if ($jugador->posicion)
                                            <div class="muted" style="font-size:.82rem;">{{ $jugador->posicion }}</div>
                                        @endif
                                    </td>
                                    <td><input class="stat-input pts-visitante" type="number" min="0" max="300" name="estadisticas[{{ $jugador->id }}][puntos]" value="{{ $pts }}"></td>
                                    <td><input class="stat-input" type="number" min="0" max="100" name="estadisticas[{{ $jugador->id }}][rebotes]" value="{{ $reb }}"></td>
                                    <td><input class="stat-input" type="number" min="0" max="100" name="estadisticas[{{ $jugador->id }}][asistencias]" value="{{ $ast }}"></td>
                                </tr>
                            @empty
                                <tr><td colspan="5">Este equipo aún no tiene jugadores registrados.</td></tr>
                            @endforelse
                            @if ($partido->visitante->jugadores->isNotEmpty())
                                <tr style="background:#fff1f2;font-weight:700;">
                                    <td colspan="2">Total equipo (Marcador: {{ $partido->puntos_visitante }})</td>
                                    <td id="sum-visitante">{{ $totalPtsVisit }}</td>
                                    <td>{{ $totalRebVisit }}</td>
                                    <td>{{ $totalAstVisit }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($partido->local->jugadores->isNotEmpty() || $partido->visitante->jugadores->isNotEmpty())
                <div class="actions no-print" style="justify-content:space-between;align-items:center;margin-top:18px;">
                    <span class="muted">Validación: valores enteros ≥ 0 y la suma de puntos no puede superar el marcador ({{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}).</span>
                    <button class="btn btn-secondary" type="submit">Guardar estadísticas</button>
                </div>
            @endif
        </form>
    </div>

    <script>
    (function () {
        function recalcular(selector, targetId) {
            const inputs = document.querySelectorAll(selector);
            const target = document.getElementById(targetId);
            if (!target) return;
            let total = 0;
            inputs.forEach(function (inp) {
                total += Math.max(0, parseInt(inp.value || '0', 10) || 0);
            });
            target.textContent = String(total);
        }
        document.querySelectorAll('.pts-local').forEach(function (el) {
            el.addEventListener('input', function () { recalcular('.pts-local', 'sum-local'); });
        });
        document.querySelectorAll('.pts-visitante').forEach(function (el) {
            el.addEventListener('input', function () { recalcular('.pts-visitante', 'sum-visitante'); });
        });
    })();
    </script>
@else
    <div class="alert alert-info no-print">
        Las estadísticas por jugador (Box Score) se habilitarán cuando el partido cambie a estado <strong>Finalizado</strong>.
    </div>
@endif

<div class="print-only" style="margin-top:36px;">
    <div style="display:flex;justify-content:space-around;gap:24px;text-align:center;">
        <div style="flex:1;border-top:1px solid #000;padding-top:6px;">Firma Árbitro Principal</div>
        <div style="flex:1;border-top:1px solid #000;padding-top:6px;">Firma Delegado {{ $partido->local->nombre }}</div>
        <div style="flex:1;border-top:1px solid #000;padding-top:6px;">Firma Delegado {{ $partido->visitante->nombre }}</div>
    </div>
</div>
@endsection
