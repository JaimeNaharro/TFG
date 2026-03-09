<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Temporada extends Model
{
    use HasFactory;

    protected $fillable = ['anio_inicio','anio_fin','activa'];

    public function equipos() {
        return $this->hasMany(Equipo::class);
    }

    public function estadisticas() {
        return $this->hasMany(Estadistica::class);
    }

    public function pagos() {
        return $this->hasMany(Pago::class);
    }
}