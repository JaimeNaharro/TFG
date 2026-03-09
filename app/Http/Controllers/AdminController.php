<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jugador;
use App\Models\Pago;
use App\Models\Equipo;
use App\Models\Temporada;
use App\Models\Usuario; // <--- IMPORTANTE: Añadir esto
use Illuminate\Support\Facades\Hash; // <--- IMPORTANTE: Añadir esto
use Barryvdh\DomPDF\Facade\Pdf; // Importación correcta
use DateTime;

class AdminController extends Controller
{
    public function index() {
        return view('admin.index');
    }
    public function equipos()
    {
        // Usamos 'with' para traer al entrenador y su nombre de usuario
        $equipos = Equipo::with(['temporada', 'entrenador.usuario'])->get();
        
        return view('admin.equipos', compact('equipos'));
    }
    // 1. Este método sirve para MOSTRAR la página con el formulario
    public function asignarGeneral()
    {
        // Obtenemos todos los equipos para el desplegable <select>
        $equipos = Equipo::all();

        // Obtenemos solo los jugadores que no tienen equipo asignado (equipo_id es null)
        $jugadoresLibres = Jugador::with('usuario')
            ->whereNull('equipo_id')
            ->get();

        // Retornamos la vista que creamos antes
        return view('admin.asignar_general', compact('equipos', 'jugadoresLibres'));
    }

    // 2. Este método sirve para PROCESAR el formulario cuando el admin hace clic en "Finalizar"
    public function guardarAsignacionMultiple(Request $request)
    {
        // Validamos que se haya seleccionado un equipo y al menos un jugador
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'jugadores' => 'required|array',
            'jugadores.*' => 'exists:jugadores,id'
        ]);

        // Buscamos a los jugadores seleccionados y les actualizamos el equipo_id
        Jugador::whereIn('id', $request->jugadores)
            ->update(['equipo_id' => $request->equipo_id]);

        // Redirigimos a la lista de equipos con un mensaje de éxito
        return redirect()->route('admin.equipos')->with('success', 'Los jugadores han sido asignados correctamente.');
    }
    //EDADES
    protected $edadesMinimas = [
        'Chupetín'    => 4,
        'Prebenjamín' => 6,
        'Benjamín'    => 8,
        'Alevín'      => 10,
        'Infantil'    => 12,
        'Cadete'      => 14,
        'Juvenil'     => 16,
        'Senior'      => 18,
    ];
    public function mostrarAsignacion($id)
    {
        $equipoActual = Equipo::findOrFail($id);
        $categoria = $equipoActual->categoria;
        
        // Obtenemos el mínimo de edad para esta categoría
        $min = $this->edadesMinimas[$categoria] ?? 0;
        
        // Calculamos el máximo lógico
        $max = 99; 
        if ($categoria == 'Juvenil') {
            $max = 19; 
        } elseif ($categoria != 'Senior' && isset($this->edadesMinimas[$categoria])) {
            $max = $min + 2; 
        }

        $hoy = new DateTime();

        $jugadoresLibres = Jugador::with('usuario')
            ->whereNull('equipo_id')
            ->get()
            ->filter(function($jugador) use ($min, $max, $hoy) {
                if (!$jugador->fecha_nacimiento) return false;

                $nacimiento = new DateTime($jugador->fecha_nacimiento);
                $edad = $hoy->diff($nacimiento)->y;

                // Solo devolvemos los que entran en el rango de la categoría
                return ($edad >= $min && $edad < $max);
            });

        return view('admin.equipos_asignar', compact('equipoActual', 'jugadoresLibres'));
    }

    public function guardarAsignacion(Request $request, $id)
    {
        // Validamos que 'jugadores' exista y sea un array
        $request->validate([
            'jugadores' => 'required|array|min:1',
        ], [
            'jugadores.required' => 'Debes seleccionar al menos un jugador para asignar.'
        ]);

        $equipo = Equipo::findOrFail($id);
        $min = $this->edadesMinimas[$equipo->categoria] ?? 0;
        $hoy = new DateTime();

        // Ahora el foreach es seguro porque la validación anterior detiene el proceso si es null
        foreach ($request->jugadores as $jugadorId) {
            $jugador = Jugador::findOrFail($jugadorId);
            $edad = $hoy->diff(new DateTime($jugador->fecha_nacimiento))->y;

            if ($edad < $min) {
                return back()->withErrors("El jugador {$jugador->usuario->name} es demasiado joven para esta categoría.");
            }

            $jugador->equipo_id = $id;
            $jugador->save();
        }

        return redirect()->route('admin.equipos')->with('success', 'Jugadores asignados correctamente.');
    }
    public function jugadores(Request $request) {
        $sort = $request->input('sort', 'name'); 
        $direction = $request->input('direction', 'asc');

        // Usamos join para que el ordenamiento ocurra en la base de datos
        $query = Jugador::with(['usuario', 'equipo'])
            ->join('usuarios', 'jugadores.usuario_id', '=', 'usuarios.id')
            ->select('jugadores.*'); 

        if ($sort == 'nombre') {
            $query->orderBy('usuarios.name', $direction);
        } 
        elseif ($sort == 'equipo') {
            $query->leftJoin('equipos', 'jugadores.equipo_id', '=', 'equipos.id')
                ->orderBy('equipos.nombre', $direction);
        }
        else {
            $query->orderBy($sort, $direction);
        }

        $jugadores = $query->get();

        return view('admin.jugadores', compact('jugadores'));
    }

    public function createJugador()
    {
        return view('admin.jugadores_create');
    }

    /**
     * GUARDA el nuevo jugador en la base de datos
     */
    public function storeJugador(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:usuarios,email',
            'password' => 'required|min:6',
            'fecha_nacimiento' => 'required|date', 
        ]);

        $usuario = Usuario::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'rol'      => 'jugador'
        ]);

        Jugador::create([
            'usuario_id'       => $usuario->id,
            'posicion'         => null,
            'dorsal'           => null,
            'fecha_nacimiento' => $request->fecha_nacimiento, 
            'estado'           => 'activo'
        ]);

        return redirect()->route('admin.jugadores')->with('success', 'Jugador creado correctamente.');
    }

    public function editJugador($id)
    {
        $jugador = Jugador::findOrFail($id);
        return view('admin.jugadores_edit', compact('jugador'));
    }

    public function updateJugador(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date', 
        ]);

        $jugador = Jugador::findOrFail($id);
        $usuario = $jugador->usuario;

        $usuario->name = $request->name;
        $usuario->save();

        $jugador->fecha_nacimiento = $request->fecha_nacimiento; 
        $jugador->save();

        return redirect()->route('admin.jugadores')->with('success', 'Datos actualizados.');
    }

    /**
     * ELIMINA al jugador y su cuenta de usuario
     */
    public function destroyJugador($id)
    {
        $jugador = Jugador::findOrFail($id);
        $usuario = $jugador->usuario;

        $jugador->delete();
        if ($usuario) {
            $usuario->delete();
        }

        return redirect()->route('admin.jugadores')->with('success', 'Jugador eliminado correctamente.');
    }

    public function gestionarJugadores($id)
    {
        $equipo = Equipo::with('jugadores.usuario')->findOrFail($id);
        return view('admin.equipos_gestionar_jugadores', compact('equipo'));
    }

    public function quitarJugador($id)
    {
        $jugador = Jugador::findOrFail($id);
        
        // Simplemente ponemos el equipo_id a null
        $jugador->equipo_id = null;
        $jugador->save();

        return back()->with('success', 'Jugador quitado del equipo correctamente.');
    }

    //EQUIPO
    public function crearEquipo() {
        $temporadas = Temporada::all();
        $entrenadores = \App\Models\Entrenador::with('usuario')->get(); // <--- Añadir esto
        return view('admin.equipos_create', compact('temporadas', 'entrenadores'));
    }

    public function guardarEquipo(Request $request) 
    {
        $request->validate([
            'nombre' => 'required',
            'categoria' => 'required',
            'temporada_id' => 'required',
            'entrenador_id' => 'nullable|exists:entrenadores,id'
        ]);

        // Usamos create() que recogerá todos los campos del form incluyendo entrenador_id
        Equipo::create($request->all());

        return redirect()->route('admin.equipos')->with('success', 'Equipo creado con éxito.');
    }

    public function editarEquipo($id)
    {
        $equipo = Equipo::findOrFail($id);
        $temporadas = Temporada::all();
        // Obtenemos todos los entrenadores para el desplegable
        $entrenadores = \App\Models\Entrenador::with('usuario')->get(); 

        return view('admin.equipos_edit', compact('equipo', 'temporadas', 'entrenadores'));
    }

    public function actualizarEquipo(Request $request, $id)
    {
        $equipo = Equipo::findOrFail($id);
        
        // Si lo haces manualmente, debe estar esta línea:
        $equipo->nombre = $request->nombre;
        $equipo->categoria = $request->categoria;
        $equipo->temporada_id = $request->temporada_id;
        $equipo->entrenador_id = $request->entrenador_id; // <--- ¡Esta!
        
        $equipo->save();

        return redirect()->route('admin.equipos')->with('success', 'Equipo actualizado');
    }
    public function eliminarEquipo($id) {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();
        return redirect()->route('admin.equipos')->with('success', 'Equipo eliminado.');
    }
    
    public function reiniciarTemporada()
    {
        Jugador::query()->update(['equipo_id' => null]);

        return redirect()->route('admin.equipos')
            ->with('success', 'Se han liberado todos los jugadores.');
    }
    public function reporteFinal()
    {
        $equipos = Equipo::with(['jugadores.usuario', 'temporada'])->get();
        return view('admin.reporte_final', compact('equipos'));
    }
    public function descargarPDF()
    {
        $equipos = Equipo::with(['jugadores.usuario', 'temporada'])->get();
        $pdf = Pdf::loadView('admin.reporte_final', compact('equipos'));

        return $pdf->download('reporte-temporada.pdf');
    } 

    //PAGOS
    public function pagos(Request $request)
    {
        $query = Pago::with(['jugador.usuario', 'temporada', 'jugador.equipo']);

        // Filtro por nombre
        if ($request->filled('buscar')) {
            $nombre = $request->buscar;
            $query->whereHas('jugador.usuario', function($q) use ($nombre) {
                $q->where('name', 'LIKE', "%{$nombre}%");
            });
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $pagos = $query->orderBy('created_at', 'desc')->get();

        return view('admin.pagos', compact('pagos'));
    }
    public function marcarPagado($id)
    {
        $pago = Pago::findOrFail($id);
        $pago->estado = 'pagado'; 
        $pago->fecha_pago = now();
        $pago->save();
        return back()->with('success', '¡Estado actualizado a pagado!');
    }
    public function añadirCargoExtra(Request $request, $jugadorId)
    {
        $request->validate([
            'concepto' => 'required|string|max:255',
            'importe' => 'required|numeric|min:0',
        ]);

        $pagoExistente = Pago::where('jugador_id', $jugadorId)->first();

        Pago::create([
            'jugador_id' => $jugadorId,
            'temporada_id' => $pagoExistente->temporada_id ?? 1,
            'concepto' => $request->concepto,
            'importe' => $request->importe,
            'estado' => 'no_pagado',
            'fecha_pago' => null
        ]);

        return back()->with('success', 'Cargo añadido correctamente.');
    }
    public function pagarTodo($jugadorId)
    {
        Pago::where('jugador_id', $jugadorId)
            ->where('estado', 'no_pagado')
            ->update([
                'estado' => 'pagado',
                'fecha_pago' => now() 
            ]);

        return back()->with('success', 'Se han marcado todos los pendientes como pagados.');
    }
    public function abonarParcial(Request $request, $jugadorId)
    {
        $request->validate(['cantidad' => 'required|numeric|min:0.01']);
        $abono = $request->cantidad;

        $pagosPendientes = Pago::where('jugador_id', $jugadorId)
            ->where('estado', 'no_pagado')
            ->orderBy('created_at', 'asc')
            ->get();

        foreach ($pagosPendientes as $pago) {
            if ($abono <= 0) break;

            if ($abono >= $pago->importe) {
                $abono -= $pago->importe;
                $pago->estado = 'pagado';
                $pago->fecha_pago = now();
                $pago->save(); 
            } else {
                $pago->importe = $pago->importe - $abono;
                $pago->save();

                Pago::create([
                    'jugador_id' => $jugadorId,
                    'temporada_id' => $pago->temporada_id,
                    'concepto' => $pago->concepto . ' (Abono parcial)',
                    'importe' => $abono,
                    'estado' => 'pagado',
                    'fecha_pago' => now()
                ]);
                $abono = 0;
            }
        }
        return back()->with('success', 'Abono procesado correctamente.');
    }

    public function generarPagoGlobal(Request $request)
    {
        $request->validate([
            'concepto' => 'required|string|max:255',
            'importe' => 'required|numeric|min:0',
        ]);

        // 1. Buscamos la temporada más reciente (la actual)
        $temporada = Temporada::orderBy('anio_inicio', 'desc')->first();

        if (!$temporada) {
            return redirect()->back()->with('error', 'Error: No existe ninguna temporada configurada en el sistema.');
        }

        // 2. Obtenemos todos los jugadores registrados
        $jugadores = Jugador::all();

        if ($jugadores->isEmpty()) {
            return redirect()->back()->with('error', 'No hay jugadores a los que aplicar el cobro.');
        }

        // 3. Insertamos los registros en bloque para mayor eficiencia
        foreach ($jugadores as $jugador) {
            Pago::create([
                'jugador_id'   => $jugador->id,
                'temporada_id' => $temporada->id, // Asignamos la temporada actual detectada
                'concepto'     => $request->concepto,
                'importe'      => $request->importe,
                'estado'       => 'no_pagado',
                'fecha'        => now(),
            ]);
        }

        return redirect()->back()->with('success', "¡Éxito! Se ha generado un cargo de {$request->importe}€ a los {$jugadores->count()} jugadores para la temporada {$temporada->anio_inicio}-{$temporada->anio_fin}.");
    }

    
    public function obtenerHistorial($jugadorId)
    {
        // Buscamos todos los pagos del jugador, ordenados por los más recientes
        $pagos = Pago::where('jugador_id', $jugadorId)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json($pagos);
    }
    //ENTRENADORES
    public function entrenadores() {
        $entrenadores = \App\Models\Entrenador::with('usuario')->get();
        return view('admin.entrenadores', compact('entrenadores'));
    }

    public function createEntrenador() {
        return view('admin.entrenadores_create');
    }

    public function storeEntrenador(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:usuarios,email',
            'password' => 'required|min:6',
            'licencia' => 'nullable|string'
        ]);

        $usuario = Usuario::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'rol'      => 'entrenador'
        ]);

        \App\Models\Entrenador::create([
            'usuario_id' => $usuario->id,
            'licencia'   => $request->licencia
        ]);

        return redirect()->route('admin.entrenadores')->with('success', 'Entrenador creado correctamente.');
    }

    public function editEntrenador($id) {
        $entrenador = \App\Models\Entrenador::findOrFail($id);
        return view('admin.entrenadores_edit', compact('entrenador'));
    }

    public function updateEntrenador(Request $request, $id) {
        $entrenador = \App\Models\Entrenador::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'licencia' => 'nullable|string'
        ]);

        $entrenador->usuario->update(['name' => $request->name]);
        $entrenador->update(['licencia' => $request->licencia]);

        return redirect()->route('admin.entrenadores')->with('success', 'Datos del entrenador actualizados.');
    }

    public function destroyEntrenador($id) {
        $entrenador = \App\Models\Entrenador::findOrFail($id);
        $usuario = $entrenador->usuario;
        $entrenador->delete();
        $usuario->delete();

        return redirect()->route('admin.entrenadores')->with('success', 'Entrenador eliminado.');
    }
}