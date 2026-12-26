<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jugador extends Model
{
    use HasFactory;

    protected $table = 'jugadores';

    protected $fillable = [
        'equipo_id',
        'nombre',
        'apellido',
        'dorsal',
        'posicion',
    ];

    /**
     * Equipo al que pertenece el jugador.
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }

    /**
     * Estadísticas individuales registradas para el jugador.
     */
    public function estadisticas(): HasMany
    {
        return $this->hasMany(EstadisticaPartido::class);
    }
}
