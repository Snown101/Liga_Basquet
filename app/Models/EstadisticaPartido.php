<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstadisticaPartido extends Model
{
    use HasFactory;

    protected $table = 'estadisticas_partido';

    protected $fillable = [
        'partido_id',
        'jugador_id',
        'puntos',
        'rebotes',
        'asistencias',
    ];

    protected function casts(): array
    {
        return [
            'puntos' => 'integer',
            'rebotes' => 'integer',
            'asistencias' => 'integer',
        ];
    }

    public function partido(): BelongsTo
    {
        return $this->belongsTo(Partido::class);
    }

    public function jugador(): BelongsTo
    {
        return $this->belongsTo(Jugador::class);
    }
}
