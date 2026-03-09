<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'categoria', 'temporada_id', 'entrenador_id'];

    public function temporada() {
        return $this->belongsTo(Temporada::class);
    }

    public function jugadores()
    {
        return $this->hasMany(Jugador::class, 'equipo_id');
    }

    // app/Models/Equipo.php

    public function entrenador() {
        return $this->belongsTo(Entrenador::class, 'entrenador_id');
    }

    public function entrenamientos() {
        return $this->hasMany(Entrenamiento::class);
    }

    public function partidos() {
        return $this->hasMany(Partido::class);
    }
}