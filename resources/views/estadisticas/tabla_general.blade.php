
@extends('layouts.principal')
@section('title', 'Estadísticas')

@section('content')

<style>
    .ultimos5-titulo {
        background-color: #172033;
        color: white;
        text-align: center;
    }

    .racha {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 4px;
    }

    .racha-indicador {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 9px;
        font-weight: bold;
    }

    .racha-ganado {
        background-color: #22a66a;
    }

    .racha-perdido {
        background-color: #dc3545;
    }

    .racha-leyenda {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 12px;
        font-size: 11px;
    }
</style>

<h1>Resultados y estadísticas</h1>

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
                <th class="ultimos5-titulo">ÚLTIMOS 5</th>
            </tr>
        </thead>

        <tbody>
            @forelse($tabla as $fila)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $fila['equipo']->nombre }}</td>
                    <td>{{ $fila['pj'] }}</td>
                    <td>{{ $fila['pg'] }}</td>
                    <td>{{ $fila['pp'] }}</td>
                    <td>{{ $fila['pf'] }}</td>
                    <td>{{ $fila['pc'] }}</td>
                    <td>{{ $fila['dif'] > 0 ? '+' : '' }}{{ $fila['dif'] }}</td>
                    <td>{{ $fila['efectividad'] }}%</td>
                    <td>
                        <div class="racha">
                            @forelse($fila['racha'] as $resultado)
                                <span class="racha-indicador {{ $resultado === 'G' ? 'racha-ganado' : 'racha-perdido' }}">
                                    {{ $resultado }}
                                </span>
                            @empty
                                —
                            @endforelse
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="racha-leyenda">
        <span><span class="racha-indicador racha-ganado">G</span> - Ganado</span>
        <span><span class="racha-indicador racha-perdido">P</span> - Perdido</span>
        <span>Ordenados del más antiguo al más reciente</span>
    </div>
</div>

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
            @forelse($ultimosPartidos as $partido)
                <tr>
                    <td>{{ $partido->fecha_hora->format('d/m/Y') }}</td>
                    <td>{{ $partido->local->nombre }} vs {{ $partido->visitante->nombre }}</td>
                    <td><strong>{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Aún no existen resultados finalizados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
