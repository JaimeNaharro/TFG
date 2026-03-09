<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios'; // Nombre de la tabla

    protected $fillable = [
        'name', 'email', 'password', 'role', 'active'
    ];

    protected $hidden = ['password', 'remember_token'];

    // Relación con Jugador
    public function jugador() {
        return $this->hasOne(Jugador::class, 'usuario_id');
    }

    // Relación con Entrenador
    public function entrenador() {
        return $this->hasOne(Entrenador::class, 'usuario_id');
    }
}