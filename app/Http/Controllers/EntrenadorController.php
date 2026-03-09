<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Entrenador;
use App\Models\Equipo;
use App\Models\Partido;

class EntrenadorController extends Controller
{
    // Mostrar lista de equipos asignados
    public function index()
    {
        // Obtener el ID de usuario desde la sesión
        $usuarioId = session('usuario_id');

        if (!$usuarioId) {
            abort(403, 'No estás logueado.');
        }

        // Buscar el perfil de entrenador
        $entrenador = Entrenador::where('usuario_id', $usuarioId)->first();
        if (!$entrenador) {
            abort(403, 'No tienes perfil de entrenador asignado.');
        }

        // Obtener equipos asignados
        $equipos = $entrenador->equipos;

        return view('entrenadores.index', compact('equipos'));
    }

    // Mostrar un equipo concreto
    public function show(Equipo $equipo)
{
    // 1. Validaciones de usuario y permisos
    $usuarioId = session('usuario_id');
    $entrenador = Entrenador::where('usuario_id', $usuarioId)->first();
    
    if (!$entrenador || !$entrenador->equipos->contains($equipo)) {
        abort(403, 'No puedes acceder a este equipo.');
    }

    // 2. Cargamos las relaciones necesarias
    $equipo->load('entrenamientos');

    // 3. Cargamos los jugadores con sus estadísticas
    $jugadores = $equipo->jugadores()
        ->with('usuario')
        ->withSum('estadisticas as total_goles', 'goles')
        ->withSum('estadisticas as total_asistencias', 'asistencias')
        ->get();

    // 4. ELIMINA EL dd($equipo) y añade el return view al final
    return view('entrenadores.show', compact('equipo', 'jugadores'));
}

    // Mostrar convocatorias de un partido
    public function convocatorias(Partido $partido)
    {
        $usuarioId = session('usuario_id');
        if (!$usuarioId) abort(403, 'No estás logueado.');

        $entrenador = Entrenador::where('usuario_id', $usuarioId)->first();
        $equipo = $partido->equipo;

        if (!$entrenador || !$entrenador->equipos->contains($equipo)) {
            abort(403, 'No puedes acceder a estas convocatorias.');
        }

        $convocatorias = $partido->convocatorias;

        return view('entrenadores.convocatorias', compact('partido','convocatorias'));
    }
    public function updateJugador(Request $request, $id)
    {
        $jugador = \App\Models\Jugador::findOrFail($id);

        try {
            $jugador->update([
                'posicion' => $request->posicion,
                'dorsal' => $request->dorsal,
            ]);
            
            return back()->with('success', 'Jugador actualizado.');
            
        } catch (\Illuminate\Database\QueryException $e) {
            // El código 23000 es el estándar de violación de integridad (unicidad)
            if ($e->getCode() == 23000) {
                return back()->withErrors(['dorsal' => 'Ese dorsal ya está ocupado en este equipo.']);
            }
            throw $e;
        }
    }
    public function registrarEvento(Request $request, $partidoId)
    {
        // Buscamos o creamos el registro de estadística para este jugador en este partido
        \App\Models\Estadistica::updateOrCreate(
            [
                'partido_id' => $partidoId,
                'jugador_id' => $request->jugador_id
            ],
            [
                'goles' => $request->goles,
                'asistencias' => $request->asistencias,
                // ... otros campos
            ]
        );

        return back()->with('success', 'Estadísticas actualizadas.');
    }
}