<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = ['jugador_id','temporada_id','concepto','importe','estado','fecha_pago'];

    public function jugador() {
        return $this->belongsTo(Jugador::class);
    }

    public function temporada() {
        return $this->belongsTo(Temporada::class);
    }
}