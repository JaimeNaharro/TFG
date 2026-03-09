<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jugador;
use App\Models\Pago;
use App\Models\Temporada;

class JugadorController extends Controller
{
    public function index(Request $request)
    {
        $usuarioId = session('usuario_id'); 

        if (!$usuarioId) {
            return redirect()->route('login')->with('error', 'Sesión no iniciada.');
        }

        $jugador = Jugador::with(['usuario', 'equipo', 'pagos', 'estadisticas'])
                    ->where('usuario_id', $usuarioId)
                    ->first();

        if (!$jugador) {
            abort(403, 'No tienes perfil de jugador asignado.');
        }

        $pagos = $jugador->pagos; 
        $equipo = $jugador->equipo;
        $jugadores = collect();

        // --- LÓGICA DE ORDENACIÓN ---
        // Recibimos los parámetros de la URL (sort y direction)
        $sort = $request->get('sort', 'total_goles'); // Por defecto ordena por goles
        $direction = $request->get('direction', 'desc');

        // Validación básica para evitar inyecciones: solo permitimos estas columnas
        $allowedSorts = ['total_goles', 'total_asistencias', 'total_minutos', 'total_amarillas', 'total_rojas'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'total_goles';
        }

        if ($equipo) {
            $jugadores = $equipo->jugadores()
                ->with('usuario')
                ->withSum('estadisticas as total_goles', 'goles')
                ->withSum('estadisticas as total_asistencias', 'asistencias')
                ->withSum('estadisticas as total_minutos', 'minutos')
                ->withSum('estadisticas as total_amarillas', 'tarjetas_amarillas')
                ->withSum('estadisticas as total_rojas', 'tarjetas_rojas')
                ->orderBy($sort, $direction) // Aplicamos el orden dinámico
                ->get();
        }

        $statsTotales = [
            'goles' => $jugador->estadisticas->sum('goles'),
            'asistencias' => $jugador->estadisticas->sum('asistencias'),
            'amarillas' => $jugador->estadisticas->sum('tarjetas_amarillas'),
            'rojas' => $jugador->estadisticas->sum('tarjetas_rojas'),
            'minutos' => $jugador->estadisticas->sum('minutos'),
            'partidos' => $jugador->estadisticas->count(),
        ];

        return view('jugadores.index', compact('jugador', 'equipo', 'jugadores', 'pagos', 'statsTotales'));
    }
    public function show($id)
    {
        $jugador = Jugador::findOrFail($id);
        return view('jugadores.show', compact('jugador'));
    }
    public function store(Request $request)
    {
        // 1. Validamos los datos
        $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'fecha_nacimiento' => 'nullable|date',
            'posicion' => 'nullable|string',
            'dorsal' => 'nullable|integer',
            'equipo_id' => 'nullable|exists:equipos,id',
        ]);

        // 2. Creamos el jugador
        $jugador = Jugador::create([
            'usuario_id' => $request->usuario_id,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'posicion' => $request->posicion,
            'dorsal' => $request->dorsal,
            'equipo_id' => $request->equipo_id,
            'estado' => 'activo', 
        ]);

        // 3. Obtenemos la temporada actual
        $temporada = Temporada::where('anio_inicio', 2026)->first();

        // 4. GENERAMOS LA DEUDA AUTOMÁTICA
        if ($jugador) {
            Pago::create([
                'jugador_id' => $jugador->id,
                'temporada_id' => $temporada->id ?? 1, 
                'concepto' => 'Cuota Inicial',
                'importe' => 150.00, 
                'estado' => 'no_pagado', // CAMBIADO: 'no_pagado' con guion y minúscula para tu DB
                'fecha_pago' => null,
            ]);
        }

        return redirect()->route('admin.jugadores.index')
                        ->with('success', 'Jugador creado y deuda generada correctamente.');
    }
}