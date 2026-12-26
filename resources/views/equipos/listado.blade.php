
@extends('layouts.principal')

@section('title', 'Equipos')

@section('content')

{{-- Encabezado y botón de registro --}}
<div class="actions" style="justify-content:space-between; align-items:center; margin-bottom:16px;">

    <h1 style="margin:0">Equipos</h1>

    <a class="btn" href="{{ route('equipos.create') }}">
        Nuevo equipo
    </a>

</div>

{{-- Tabla de equipos --}}
<div class="card">

    <table>

        <thead>
            <tr>
                <th>Nombre</th>
                <th>Ciudad</th>
                <th>Jugadores</th>
                <th>Entrenador</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($equipos as $equipo)

                <tr>

                    {{-- Nombre e identidad visual --}}
                    <td>
                        <span class="team-label">

                            <span
                                class="team-badge"
                                style="background:{{ $equipo->colorMostrar() }}">
                                {{ $equipo->siglasMostrar() }}
                            </span>

                            <strong>{{ $equipo->nombre }}</strong>

                        </span>
                    </td>

                    <td>
                        {{ $equipo->ciudad }}
                    </td>

                    <td>
                        {{ $equipo->jugadores_count }}
                    </td>

                    <td>
                        {{ $equipo->entrenador ?: '-' }}
                    </td>

                    {{-- Acciones --}}
                    <td class="actions">

                        <a
                            class="btn btn-secondary"
                            href="{{ route('equipos.show', $equipo) }}">
                            Ver
                        </a>

                        <a
                            class="btn"
                            href="{{ route('equipos.edit', $equipo) }}">
                            Editar
                        </a>

                        <form
                            method="POST"
                            action="{{ route('equipos.destroy', $equipo) }}"
                            onsubmit="return confirm('¿Eliminar este equipo?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger" type="submit">
                                Eliminar
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5">
                        No hay equipos registrados.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Paginación --}}
    <div style="margin-top:15px">
        {{ $equipos->links() }}
    </div>

</div>

@endsection
