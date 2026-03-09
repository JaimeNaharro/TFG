<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estadistica extends Model
{
    use HasFactory;

    protected $fillable = [
    'jugador_id',
    'partido_id', // <--- Asegúrate de que esta línea esté aquí
    'goles',
    'asistencias',
    'tarjetas_amarillas',
    'tarjetas_rojas',
    'minutos',
    'titular'
];

    public function jugador() {
        return $this->belongsTo(Jugador::class);
    }

    public function temporada() {
        return $this->belongsTo(Temporada::class);
    }
}