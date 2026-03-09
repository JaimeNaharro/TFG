<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jugador;
use App\Models\Asistencia;

class AsistenciaController extends Controller
{
    
    public function confirmar(Request $request, Jugador $jugador)
    {
        // El checkbox enviado por formulario solo llega si está marcado. 
        // Si no está marcado, el valor es null. Usamos 'filled' o 'boolean'.
        // Convertimos a booleano: el checkbox marcado llega como "on", si no, no llega.
        $estaConfirmado = $request->has('confirmado');

        $equipo = $jugador->equipos->first();

        if (!$equipo) {
            return back()->withErrors('El jugador no tiene equipo');
        }

        $entrenamiento = $equipo->entrenamientos()->latest()->first();

        if (!$entrenamiento) {
            return back()->withErrors('No hay entrenamientos programados');
        }

        Asistencia::updateOrCreate(
            [
                'jugador_id' => $jugador->id,
                'entrenamiento_id' => $entrenamiento->id
            ],
            [
                'confirmado' => $estaConfirmado
            ]
        );

        return back()->with('success', 'Disponibilidad actualizada');
    }
}