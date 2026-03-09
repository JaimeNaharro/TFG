<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partido;
class PartidoController extends Controller
{
    public function index(Request $request)
    {
        // Si no vienen en la URL, usa el mes/año actual
        $mes = (int) $request->query('mes', date('m'));
        $anio = (int) $request->query('anio', date('Y'));

        // Lógica para saltar de año si el mes es menor a 1 o mayor a 12
        if ($mes < 1) { $mes = 12; $anio--; }
        if ($mes > 12) { $mes = 1; $anio++; }

        // Consultar todos los partidos del mes
        $partidos = Partido::whereMonth('fecha', $mes)
            ->whereYear('fecha', $anio)
            ->get();

        // --- SIN AUTH: Traemos todos los equipos registrados ---
        $equipos = \App\Models\Equipo::all();

        return view('partidos.index', compact('partidos', 'mes', 'anio', 'equipos'));
    }
    public function show($id)
    {
        // Buscamos el partido con su equipo y las estadísticas de los jugadores
        $partido = Partido::with('equipo.jugadores.usuario')->findOrFail($id);
        
        // Obtenemos todas las estadísticas registradas para este partido
        $estadisticas = \App\Models\Estadistica::where('partido_id', $id)->get();

        return view('partidos.show', compact('partido', 'estadisticas'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'rival'     => 'required|string|max:255',
            'fecha'     => 'required|date',
            'hora'      => 'required',
            'lugar'     => 'required|string',
            'tipo'      => 'required|in:liga,copa,amistoso',
        ]);

        $partido = Partido::create([
            'equipo_id' => $request->equipo_id,
            'rival'     => $request->rival,
            'fecha'     => $request->fecha,
            'hora'      => $request->hora,
            'lugar'     => $request->lugar,
            'tipo'      => $request->tipo,
            'estado'    => 'programado', // Por defecto
        ]);

        return redirect()->route('entrenadores.show', $request->equipo_id)->with('success', 'Partido programado correctamente.');
    }
    // En PartidoController.php
    public function create($equipo_id)
    {
        // Buscamos el equipo para tener sus datos en la vista de creación
        $equipo = \App\Models\Equipo::findOrFail($equipo_id);
        return view('partidos.create', compact('equipo'));
    }

    public function registrarEvento(Request $request, $partidoId) // El $partidoId viene de la ruta
    {
        \App\Models\Estadistica::updateOrCreate(
            [
                // Campos para BUSCAR el registro existente
                'partido_id' => $partidoId, 
                'jugador_id' => $request->jugador_id
            ],
            [
                // Campos para ACTUALIZAR o CREAR
                'goles' => $request->goles,
                'asistencias' => $request->asistencias,
                'tarjetas_amarillas' => $request->tarjetas_amarillas,
                'tarjetas_rojas' => $request->tarjetas_rojas,
            ]
        );

        return back()->with('success', 'Estadísticas guardadas.');
    }
    public function registrarEventoMasivo(Request $request, $partidoId)
    {
        foreach ($request->estadisticas as $datos) {
            \App\Models\Estadistica::updateOrCreate(
                [
                    'partido_id' => $partidoId,
                    'jugador_id' => $datos['jugador_id']
                ],
                [
                    'minutos'    => $datos['minutos'] ?? 0, // <--- Guardamos los minutos
                    'goles'      => $datos['goles'] ?? 0,
                    'asistencias' => $datos['asistencias'] ?? 0,
                    'tarjetas_amarillas' => $datos['tarjetas_amarillas'] ?? 0,
                    'tarjetas_rojas'     => $datos['tarjetas_rojas'] ?? 0,
                ]
            );
        }

        return back()->with('success', 'Acta actualizada con minutos y estadísticas.');
    }
    // En EntrenamientoController.php o PartidoController.php
    // app/Http/Controllers/PartidoController.php

public function edit($id)
{
    $partido = Partido::findOrFail($id);
    return view('partidos.edit', compact('partido'));
}

public function update(Request $request, $id)
{
    $partido = Partido::findOrFail($id);
    $partido->update($request->all());
    
    return redirect()->route('entrenadores.show', $partido->equipo_id)
                     ->with('success', 'Partido actualizado.');
}

public function destroy($id)
{
    $partido = Partido::findOrFail($id);
    $partido->delete();
    
    return back()->with('success', 'Partido eliminado.');
}
}
