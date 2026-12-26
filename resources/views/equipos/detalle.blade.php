
@extends('layouts.principal')

@section('title', $equipo->nombre)

@section('content')

{{-- Información general del equipo --}}
<div class="card">

    <div class="actions" style="justify-content:space-between; align-items:center;">

        <div>

            {{-- Identidad visual del equipo --}}
            <div class="team-label" style="margin-bottom:10px;">

                <span
                    class="team-badge"
                    style="
                        width:42px;
                        height:42px;
                        flex:0 0 42px;
                        font-size:.9rem;
                        background:{{ $equipo->colorMostrar() }};
                    ">
                    {{ $equipo->siglasMostrar() }}
                </span>

                <h1 style="margin:0">
                    {{ $equipo->nombre }}
                </h1>

            </div>

            {{-- Datos del equipo --}}
            <p>
                <strong>Ciudad:</strong>
                {{ $equipo->ciudad }}
                <br>

                <strong>Entrenador:</strong>
                {{ $equipo->entrenador ?: '-' }}
                <br>

                <strong>Color oficial:</strong>
                {{ $equipo->colorMostrar() }}
            </p>

        </div>

        <a class="btn" href="{{ route('equipos.edit', $equipo) }}">
            Editar equipo
        </a>

    </div>

</div>

{{-- Listado de jugadores --}}
<div class="card">

    <div class="actions" style="justify-content:space-between; align-items:center;">

        <h2>Jugadores</h2>

        <a
            class="btn btn-success"
            href="{{ route('equipos.jugadores.create', $equipo) }}">
            Agregar jugador
        </a>

    </div>

    <table>

        <thead>
            <tr>
                <th>#</th>
                <th>Jugador</th>
                <th>Posición</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($equipo->jugadores as $jugador)

                <tr>

                    <td>
                        {{ $jugador->dorsal ?? '-' }}
                    </td>

                    <td>
                        {{ $jugador->apellido }}, {{ $jugador->nombre }}
                    </td>

                    <td>
                        {{ $jugador->posicion ?: '-' }}
                    </td>

                    <td class="actions">

                        <a
                            class="btn"
                            href="{{ route('jugadores.edit', $jugador) }}">
                            Editar
                        </a>

                        <form
                            method="POST"
                            action="{{ route('jugadores.destroy', $jugador) }}"
                            onsubmit="return confirm('¿Eliminar jugador?')">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger"
                                type="submit">
                                Eliminar
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4">
                        Este equipo aún no tiene jugadores.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
