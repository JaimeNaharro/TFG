<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jugador extends Model
{
    use HasFactory;

    protected $table = 'jugadores';
    protected $fillable = [
        'usuario_id', 'equipo_id', 'fecha_nacimiento', 'posicion', 'dorsal', 'estado'
    ];

    public function pagos()
    {
        // Un jugador tiene muchos pagos
        return $this->hasMany(Pago::class, 'jugador_id');
    }
    // Relación con Usuario
    public function usuario() {
        return $this->belongsTo(Usuario::class);
    }

    // Relación con equipos (muchos a muchos)
    public function equipo() {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    // Relación con asistencias
    public function asistencias() {
        return $this->hasMany(Asistencia::class);
    }

    // Relación con convocatorias
    public function convocatorias() {
        return $this->hasMany(Convocatoria::class);
    }

    public function estadisticas()
    {
        return $this->hasMany(Estadistica::class, 'jugador_id');
    }
}