<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrenador extends Model
{
    use HasFactory;

    // Indica el nombre exacto de la tabla
    protected $table = 'entrenadores';
    protected $fillable = [
        'usuario_id', 'licencia', 'categoria_asignada'
    ];

    // Relación con Usuario
    public function usuario() {
        return $this->belongsTo(Usuario::class);
    }

    public function equipos() {
        // Un entrenador "tiene muchos" equipos.
        return $this->hasMany(Equipo::class, 'entrenador_id');
    }
}