<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\Entrenamiento;

class EntrenamientoController extends Controller
{
    // Muestra el formulario para crear un nuevo entrenamiento
    public function create($equipo_id)
    {
        $equipo = Equipo::findOrFail($equipo_id);
        return view('entrenamientos.create', compact('equipo'));
    }

    // Guarda el entrenamiento en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'dia_semana' => 'required|string',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'lugar' => 'required|string',
        ]);

        Entrenamiento::create($request->all());

        return redirect()->route('entrenadores.show', $request->equipo_id)
                         ->with('success', 'Entrenamiento añadido correctamente.');
    }
    // En EntrenamientoController.php o PartidoController.php
    // app/Http/Controllers/EntrenamientoController.php

    public function edit($id)
    {
        $entrenamiento = Entrenamiento::findOrFail($id);
        $equipo = $entrenamiento->equipo; // Para volver atrás
        return view('entrenamientos.edit', compact('entrenamiento', 'equipo'));
    }

    public function update(Request $request, $id)
    {
        $entrenamiento = Entrenamiento::findOrFail($id);
        $entrenamiento->update($request->all());
        
        return redirect()->route('entrenadores.show', $entrenamiento->equipo_id)
                        ->with('success', 'Entrenamiento actualizado.');
    }

    public function destroy($id)
    {
        $entrenamiento = Entrenamiento::findOrFail($id);
        $entrenamiento->delete();
        
        return back()->with('success', 'Entrenamiento eliminado.');
    }
}