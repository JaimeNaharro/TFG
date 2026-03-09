<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrenamiento extends Model
{
    use HasFactory;
    // En el modelo Entrenamiento.php
    public const DIAS = [
        'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'
    ];
    protected $fillable = ['equipo_id', 'dia_semana', 'hora_inicio', 'hora_fin', 'lugar'];

    public function equipo() {
        return $this->belongsTo(Equipo::class);
    }

    public function asistencias() {
        return $this->hasMany(Asistencia::class);
    }
}