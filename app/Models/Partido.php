<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    use HasFactory;

    protected $fillable = ['equipo_id','fecha','hora','lugar','rival','tipo','estado'];

    public function equipo() {
        return $this->belongsTo(Equipo::class);
    }

    public function convocatorias() {
        return $this->hasMany(Convocatoria::class);
    }
}