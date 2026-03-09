<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Convocatoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'jugador_id','partido_id','confirmado','asistio','titular',
        'minutos_jugados','goles','asistencias','tarjetas_amarillas','tarjetas_rojas'
    ];

    public function jugador() {
        return $this->belongsTo(Jugador::class);
    }

    public function partido() {
        return $this->belongsTo(Partido::class);
    }
}