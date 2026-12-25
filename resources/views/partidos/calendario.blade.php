
@extends('layouts.principal')

@section('title', 'Generar calendario automático')

@section('content')

@php
    $cantidadEquipos = $equipos->count();
    $jornadasUnaVuelta = $cantidadEquipos % 2 === 0
        ? $cantidadEquipos - 1
        : $cantidadEquipos;

    $multiplicador = ($datos['modalidad'] ?? '') === 'ida_vuelta' ? 2 : 1;

    $totalPartidos = ($cantidadEquipos * ($cantidadEquipos - 1) / 2) * $multiplicador;
    $totalJornadas = $jornadasUnaVuelta * $multiplicador;
@endphp

<style>
    .calendario-titulo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .calendario-card {
        background: white;
        border: 1px solid #e0e3e8;
        border-top: 5px solid #244985;
        border-radius: 9px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,.07);
    }

    .calendario-card h2 {
        font-size: 23px;
        margin: 0 0 20px;
    }

    .calendario-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px 22px;
    }

    .calendario-campo {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .calendario-campo label {
        font-weight: 600;
    }

    .calendario-campo input,
    .calendario-campo select {
        width: 100%;
        min-height: 45px;
        box-sizing: border-box;
    }

    .calendario-resumen {
        display: inline-block;
        background: #edf5ff;
        border: 1px solid #b9d1eb;
        color: #24436b;
        padding: 13px;
        border-radius: 8px;
        margin-top: 18px;
    }

    .calendario-acciones {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 18px;
    }

    .calendario-vista-previa {
        margin-top: 25px;
        border-top: 5px solid #c51d3a;
    }

    .calendario-tabla {
        width: 100%;
        border-collapse: collapse;
    }

    .calendario-tabla thead {
        background: #101827;
        color: white;
        border-bottom: 4px solid #c51d3a;
    }

    .calendario-tabla th,
    .calendario-tabla td {
        padding: 13px;
        text-align: left;
        border-bottom: 1px solid #e1e1e1;
    }

    .calendario-estado {
        display: inline-block;
        background: #dceeff;
        color: #24436b;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    @media (max-width: 800px) {
        .calendario-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .calendario-grid {
            grid-template-columns: 1fr;
        }

        .calendario-titulo {
            align-items: flex-start;
            gap: 12px;
            flex-direction: column;
        }
    }
</style>

<div class="calendario-titulo">
    <h1 style="margin:0">Generar calendario automático</h1>

    <a class="btn btn-secondary" href="{{ route('partidos.index') }}">
        Volver
    </a>
</div>

<div class="calendario-card">
    <h2>Configuración del fixture (todos contra todos)</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('partidos.calendario.preview') }}">
        @csrf

        <div class="calendario-grid">

            <div class="calendario-campo">
                <label for="fecha_inicio">Fecha de inicio</label>
                <input
                    type="date"
                    id="fecha_inicio"
                    name="fecha_inicio"
                    value="{{ old('fecha_inicio', $datos['fecha_inicio'] ?? '') }}"
                    required
                >
            </div>

            <div class="calendario-campo">
                <label for="hora_base">Hora base</label>
                <input
                    type="time"
                    id="hora_base"
                    name="hora_base"
                    value="{{ old('hora_base', $datos['hora_base'] ?? '19:00') }}"
                    required
                >
            </div>

            <div class="calendario-campo">
                <label for="dias_entre_jornadas">Días entre jornadas</label>
                <input
                    type="number"
                    id="dias_entre_jornadas"
                    name="dias_entre_jornadas"
                    min="1"
                    value="{{ old('dias_entre_jornadas', $datos['dias_entre_jornadas'] ?? 7) }}"
                    required
                >
            </div>

            <div class="calendario-campo">
                <label for="sede">Sede por defecto</label>
                <input
                    type="text"
                    id="sede"
                    name="sede"
                    maxlength="180"
                    value="{{ old('sede', $datos['sede'] ?? '') }}"
                    placeholder="Ejemplo: Coliseo Cerrado"
                    required
                >
            </div>

            <div class="calendario-campo">
                <label for="modalidad">Modalidad</label>
                <select id="modalidad" name="modalidad" required>
                    <option value="una_vuelta"
                        {{ old('modalidad', $datos['modalidad'] ?? 'una_vuelta') === 'una_vuelta' ? 'selected' : '' }}>
                        Solo ida (1 rueda)
                    </option>

                    <option value="ida_vuelta"
                        {{ old('modalidad', $datos['modalidad'] ?? '') === 'ida_vuelta' ? 'selected' : '' }}>
                        Ida y vuelta (2 ruedas)
                    </option>
                </select>
            </div>

        </div>

        <div class="calendario-acciones">
            <button type="submit" class="btn">
                Previsualizar calendario
            </button>
        </div>
    </form>

    @if (isset($enfrentamientos))
        <div class="calendario-resumen">
            {{ $cantidadEquipos }} equipos registrados:
            se generarán {{ count($enfrentamientos) }} partidos programados
            ({{ count($jornadas) }} jornadas).
        </div>
    @endif
</div>

@if (isset($jornadas))
    <div class="calendario-card calendario-vista-previa">
        <h2>Vista previa de encuentros a crear</h2>

        <div style="overflow-x:auto">
            <table class="calendario-tabla">
                <thead>
                    <tr>
                        <th>Jornada</th>
                        <th>Fecha y hora</th>
                        <th>Local</th>
                        <th>Visitante</th>
                        <th>Sede</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($enfrentamientos as $partido)
                        <tr>
                            <td>Jornada {{ $partido['jornada'] }}</td>
                            <td>{{ $partido['fecha_hora']->format('d/m/Y H:i') }}</td>
                            <td>{{ $partido['local']->nombre }}</td>
                            <td>{{ $partido['visitante']->nombre }}</td>
                            <td>{{ $datos['sede'] }}</td>
                            <td><span class="calendario-estado">Programado</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form method="POST"
              action="{{ route('partidos.calendario.generate') }}"
              style="margin-top:20px;text-align:right">
            @csrf

            <input type="hidden" name="fecha_inicio" value="{{ $datos['fecha_inicio'] }}">
            <input type="hidden" name="hora_base" value="{{ $datos['hora_base'] }}">
            <input type="hidden" name="dias_entre_jornadas" value="{{ $datos['dias_entre_jornadas'] }}">
            <input type="hidden" name="sede" value="{{ $datos['sede'] }}">
            <input type="hidden" name="modalidad" value="{{ $datos['modalidad'] }}">

            <button type="submit" class="btn"
                onclick="return confirm('¿Estás seguro de generar y guardar todos estos partidos?')">
                Generar calendario
            </button>
        </form>
    </div>
@endif

@endsection