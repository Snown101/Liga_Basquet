<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    protected $fillable = ['nombre', 'siglas', 'color', 'ciudad', 'entrenador'];

    public function jugadores(): HasMany
    {
        return $this->hasMany(Jugador::class);
    }

    public function partidosComoLocal(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_local_id');
    }

    public function partidosComoVisitante(): HasMany
    {
        return $this->hasMany(Partido::class, 'equipo_visitante_id');
    }

    public function siglasMostrar(): string
    {
        $siglas = trim((string) ($this->siglas ?? ''));
        if ($siglas !== '') {
            return mb_strtoupper(mb_substr($siglas, 0, 3));
        }

        $limpio = preg_replace('/[^\p{L}\p{N}]/u', '', (string) $this->nombre) ?? '';

        return mb_strtoupper(mb_substr($limpio !== '' ? $limpio : 'EQP', 0, 3));
    }

    public function colorMostrar(): string
    {
        $color = trim((string) ($this->color ?? ''));

        return preg_match('/^#[0-9A-Fa-f]{6}$/', $color) === 1 ? strtoupper($color) : '#1D428A';
    }
}
