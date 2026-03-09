<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesion extends Model
{
    use HasFactory;

    protected $fillable = ['jugador_id','tipo','fecha_inicio','fecha_fin','observaciones','estado'];

    public function jugador() {
        return $this->belongsTo(Jugador::class);
    }
}