@extends('layouts.principal')
@section('title', 'Generar calendario automático')
@section('content')
<div class="actions" style="justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1 style="margin:0">Generar calendario automático</h1>
    <a class="btn btn-muted" href="{{ route('partidos.index') }}">Volver a partidos</a>
</div>

@if ($equipos->count() < 2)
    <div class="alert alert-error">
        Necesitas al menos <strong>2 equipos registrados</strong> para generar un calendario automático (actualmente hay {{ $equipos->count() }}).
    </div>
@else
    @php
        $n = $equipos->count();
        $partidosUnaRueda = intdiv($n * ($n - 1), 2);
        $jornadasUnaRueda = $n % 2 === 0 ? $n - 1 : $n;
    @endphp
    <div class="card" style="border-top:4px solid var(--nba-blue);">
        <h2>Configuración del fixture (todos contra todos)</h2>
        <form method="POST" action="{{ route('partidos.calendario.generar') }}">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="fecha_inicio">Fecha de inicio</label>
                    <input id="fecha_inicio" type="date" name="fecha_inicio" value="{{ old('fecha_inicio', now()->addDay()->format('Y-m-d')) }}" required>
                </div>
                <div class="field">
                    <label for="hora_base">Hora base</label>
                    <input id="hora_base" type="time" name="hora_base" value="{{ old('hora_base', '19:00') }}" required>
                </div>
                <div class="field">
                    <label for="dias_entre_jornadas">Días entre jornadas</label>
                    <input id="dias_entre_jornadas" type="number" min="1" max="60" name="dias_entre_jornadas" value="{{ old('dias_entre_jornadas', 7) }}" required>
                </div>
            </div>
            <div class="grid">
                <div class="field">
                    <label for="lugar">Sede por defecto</label>
                    <input id="lugar" name="lugar" placeholder="Ej. Coliseo Cerrado" value="{{ old('lugar', 'Coliseo Cerrado') }}">
                </div>
                <div class="field">
                    <label for="modalidad">Modalidad</label>
                    <select id="modalidad" name="modalidad" required>
                        <option value="solo_ida" @selected(old('modalidad', 'solo_ida') === 'solo_ida')>Solo ida (1 rueda)</option>
                        <option value="ida_vuelta" @selected(old('modalidad') === 'ida_vuelta')>Ida y vuelta (2 ruedas)</option>
                    </select>
                </div>
            </div>
            <div class="actions" style="justify-content:space-between;align-items:center;">
                <div id="resumen-fixture" class="alert alert-info" style="margin-bottom:0;padding:10px 14px;">
                    {{ $n }} equipos registrados: se generarán {{ $partidosUnaRueda }} partidos programados ({{ $jornadasUnaRueda }} jornadas).
                </div>
                <button class="btn btn-secondary" type="submit">Generar calendario</button>
            </div>
        </form>
    </div>

    <div class="card" style="border-top:4px solid var(--nba-red);">
        <h2>Vista previa de encuentros a crear</h2>
        <table>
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
            <tbody id="preview-fixture-body"></tbody>
        </table>
    </div>

    @php
        $equiposParaJs = $equipos->map(fn ($e) => ['id' => $e->id, 'nombre' => $e->nombre])->values()->all();
    @endphp
    <script>
    (function () {
        const equipos = @json($equiposParaJs);
        const fechaEl = document.getElementById('fecha_inicio');
        const horaEl = document.getElementById('hora_base');
        const diasEl = document.getElementById('dias_entre_jornadas');
        const lugarEl = document.getElementById('lugar');
        const modEl = document.getElementById('modalidad');
        const tbody = document.getElementById('preview-fixture-body');
        const resumen = document.getElementById('resumen-fixture');

        function generarRondas(listaBase, idaVuelta) {
            const lista = listaBase.slice();
            if (lista.length % 2 !== 0) lista.push(null);
            const n = lista.length;
            const rondas = [];
            for (let r = 0; r < n - 1; r++) {
                const cruces = [];
                for (let i = 0; i < n / 2; i++) {
                    const a = lista[i];
                    const b = lista[n - 1 - i];
                    if (!a || !b) continue;
                    cruces.push(i === 0 && r % 2 === 1 ? [b, a] : [a, b]);
                }
                rondas.push(cruces);
                const ultimo = lista.pop();
                lista.splice(1, 0, ultimo);
            }
            if (!idaVuelta) return rondas;
            return rondas.concat(rondas.map(function (c) {
                return c.map(function (p) { return [p[1], p[0]]; });
            }));
        }

        function formatearFecha(d) {
            const pad = function (v) { return String(v).padStart(2, '0'); };
            return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear() + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
        }

        function renderPreview() {
            const idaVuelta = modEl.value === 'ida_vuelta';
            const rondas = generarRondas(equipos, idaVuelta);
            const diasSalto = Math.max(1, parseInt(diasEl.value || '7', 10) || 7);
            const sede = (lugarEl.value || '').trim() || '-';
            const partesFecha = (fechaEl.value || '').split('-').map(Number);
            const partesHora = (horaEl.value || '19:00').split(':').map(Number);

            tbody.innerHTML = '';
            let totalPartidos = 0;

            rondas.forEach(function (cruces, idxJ) {
                cruces.forEach(function (par, idxP) {
                    totalPartidos++;
                    const dt = new Date(partesFecha[0], (partesFecha[1] || 1) - 1, (partesFecha[2] || 1) + (idxJ * diasSalto), partesHora[0] || 19, (partesHora[1] || 0) + (idxP * 90));
                    const tr = document.createElement('tr');
                    tr.innerHTML = '<td>Jornada ' + (idxJ + 1) + '</td>' +
                        '<td>' + formatearFecha(dt) + '</td>' +
                        '<td><strong>' + par[0].nombre + '</strong></td>' +
                        '<td><strong>' + par[1].nombre + '</strong></td>' +
                        '<td>' + sede + '</td>' +
                        '<td><span class="badge badge-programado">Programado</span></td>';
                    tbody.appendChild(tr);
                });
            });

            resumen.textContent = equipos.length + ' equipos registrados: se generarán ' + totalPartidos + ' partidos programados (' + rondas.length + ' jornadas).';
        }

        [fechaEl, horaEl, diasEl, lugarEl, modEl].forEach(function (el) {
            el.addEventListener('change', renderPreview);
            el.addEventListener('input', renderPreview);
        });
        renderPreview();
    })();
    </script>
@endif
@endsection
