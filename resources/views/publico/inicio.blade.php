
@extends('layouts.principal')

@section('title', 'Portal público - Liga de Básquetbol')

@section('content')

<style>
    .public-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .public-header h1 {
        margin-bottom: 0;
        font-size: 1.8rem;
    }

    .readonly {
        padding: 7px 15px;
        border: 1px solid #1d428a;
        background: #eaf0ff;
        color: #1d428a;
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .public-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 18px;
    }

    .public-grid .card {
        margin-bottom: 0;
    }

    .public-grid .full {
        grid-column: 1 / -1;
    }

    .results-list {
        display: grid;
        gap: 9px;
    }

    .result-item {
        padding: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        text-align: center;
    }

    .result-score {
        margin: 5px 0;
        color: #1d428a;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .public-table {
        width: 100%;
        font-size: .88rem;
    }

    .public-table th,
    .public-table td {
        padding: 9px 8px;
    }

    .position {
        color: #1d428a;
        font-weight: 700;
    }

    @media (max-width: 760px) {
        .public-grid {
            grid-template-columns: 1fr;
        }

        .public-grid .full {
            grid-column: auto;
        }

        .public-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="public-header">
    <h1>Portal público de la liga</h1>
    <span class="readonly">Vista pública · Solo lectura</span>
</div>

{{-- ESTADÍSTICAS GENERALES --}}
<div class="grid">

    <div class="card">
        <div class="muted">Equipos</div>
        <div class="metric">{{ $cantidadEquipos }}</div>
    </div>

    <div class="card">
        <div class="muted">Jugadores</div>
        <div class="metric">{{ $cantidadJugadores }}</div>
    </div>

    <div class="card">
        <div class="muted">Partidos</div>
        <div class="metric">{{ $cantidadPartidos }}</div>
    </div>

    <div class="card">
        <div class="muted">Finalizados</div>
        <div class="metric">{{ $cantidadFinalizados }}</div>
    </div>

</div>

<div class="public-grid" style="margin-top: 20px;">

    {{-- PRÓXIMOS PARTIDOS --}}
    <section class="card full" id="calendario">
        <h2>Próximos partidos</h2>

        <table class="public-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Encuentro</th>
                    <th>Lugar</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($proximos as $partido)
                    <tr>
                        <td>
                            {{ $partido->fecha_hora->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $partido->local->nombre }}
                            vs.
                            {{ $partido->visitante->nombre }}
                        </td>

                        <td>{{ $partido->lugar ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">
                            No hay próximos partidos programados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- TABLA DE POSICIONES --}}
    <section class="card" id="posiciones">
    <h2>Tabla de posiciones</h2>

        <table class="public-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Equipo</th>
                    <th>PJ</th>
                    <th>PG</th>
                    <th>PP</th>
                    <th>DIF</th>
                    <th>%</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tabla as $indice => $fila)
                    <tr>
                        <td class="position">{{ $indice + 1 }}</td>

                        <td>{{ $fila['equipo']->nombre }}</td>

                        <td>{{ $fila['pj'] }}</td>

                        <td>{{ $fila['pg'] }}</td>

                        <td>{{ $fila['pp'] }}</td>

                        <td>{{ $fila['dif'] > 0 ? '+' : '' }}{{ $fila['dif'] }}</td>

                        <td>{{ number_format($fila['efectividad'], 1) }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            Todavía no hay equipos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- ÚLTIMOS RESULTADOS --}}
    <section class="card">
        <h2>Últimos resultados</h2>

        <div class="results-list">

            @forelse ($ultimosPartidos as $partido)

                <div class="result-item">

                    <small class="muted">
                        {{ $partido->fecha_hora->format('d/m/Y') }}
                        · {{ $partido->lugar ?: 'Lugar no registrado' }}
                    </small>

                    <div class="result-score">
                        {{ $partido->puntos_local }}
                        -
                        {{ $partido->puntos_visitante }}
                    </div>

                    <strong>
                        {{ $partido->local->nombre }}
                        vs.
                        {{ $partido->visitante->nombre }}
                    </strong>

                </div>

            @empty

                <p class="muted">
                    Todavía no hay resultados disponibles.
                </p>

            @endforelse

        </div>
    </section>

</div>

@endsection