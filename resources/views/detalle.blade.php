@extends('layouts.principal')
@section('title', 'Detalle del partido')
@section('content')
<div class="card">
    <h1>{{ $partido->local->nombre }} vs {{ $partido->visitante->nombre }}</h1>
    <p><strong>Fecha:</strong> {{ $partido->fecha_hora->format('d/m/Y H:i') }}<br>
    <strong>Lugar:</strong> {{ $partido->lugar ?: '-' }}<br>
    <strong>Estado:</strong> {{ ucfirst($partido->estado) }}</p>
    @if($partido->estado === 'finalizado')<p class="metric">{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</p>@endif
    <div class="actions no-print">
        <button class="btn" onclick="window.print()">Imprimir acta</button>
        <a class="btn" href="{{ route('partidos.edit', $partido) }}">Editar</a>
        <a class="btn btn-secondary" href="{{ route('partidos.index') }}">Volver</a>
    </div>
</div>
<div class="print-only">
    <h1>Acta oficial — Liga de Básquetbol</h1>
    <p><strong>Fecha:</strong> {{ $partido->fecha_hora->format('d/m/Y H:i') }}</p>
    <p><strong>Sede:</strong> {{ $partido->lugar ?: 'No especificada' }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($partido->estado) }}</p>
    <h2>{{ $partido->local->nombre }} vs {{ $partido->visitante->nombre }}</h2>
    <h2 class="score-print">{{ $partido->estado === 'finalizado' ? $partido->puntos_local.' - '.$partido->puntos_visitante : 'Pendiente' }}</h2>
    <h3>Estadísticas por jugador</h3>
    <p>Las estadísticas individuales no están registradas para este partido.</p>
    <div class="signatures"><div>Firma del árbitro</div><div>Firma del delegado local</div><div>Firma del delegado visitante</div></div>
</div>
<style>
.print-only{display:none}
@media print {
    @page { size:A4; margin:18mm }
    body, body::before { background:#fff!important; color:#000!important }
    body > nav, .no-print, main.container .card, body > footer { display:none!important }
    main.container { width:100%; margin:0; padding:0 }
    .print-only { display:block!important; font-family:Arial,sans-serif; color:#000; }
    .print-only h1,.print-only h2,.print-only h3 { color:#000; border-color:#000; }
    .score-print { font-size:30pt; text-align:center; }
    .signatures { display:flex; gap:25px; margin-top:90px; }
    .signatures div { flex:1; border-top:1px solid #000; padding-top:8px; text-align:center; }
}
</style>
@endsection
