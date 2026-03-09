<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = ['jugador_id','entrenamiento_id','confirmado','asistio','fecha_confirmacion'];

    public function jugador() {
        return $this->belongsTo(Jugador::class);
    }

    public function entrenamiento() {
        return $this->belongsTo(Entrenamiento::class);
    }
}