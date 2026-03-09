<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use App\Models\Jugador;
use App\Models\Entrenador;
use App\Models\Equipo;
use App\Models\Temporada;
use App\Models\Entrenamiento;
use App\Models\Partido;
use App\Models\Asistencia;
use App\Models\Convocatoria;
use Illuminate\Support\Facades\Hash;

class ClubSeeder extends Seeder
{
    public function run()
    {
        // 0️⃣ Crear Usuario Administrador
        Usuario::create([
            'name' => 'Admin del Club',
            'email' => 'admin@club.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'active' => true
        ]);

        // 1️⃣ Crear temporada
        $temporada = Temporada::create([
            'anio_inicio' => 2026,
            'anio_fin' => 2027,
            'activa' => true
        ]);

        // 2️⃣ Crear 2 equipos
        $equipos = [];
        for ($i=1; $i<=2; $i++) {
            $equipos[$i] = Equipo::create([
                'nombre' => "Equipo $i",
                'categoria' => "Juvenil",
                'temporada_id' => $temporada->id
            ]);
        }

        // 3️⃣ Crear 2 entrenadores y asignarlos (Muchos a Muchos sigue igual aquí)
        for ($i=1; $i<=2; $i++) {
            $usuarioE = Usuario::create([
                'name' => "Entrenador $i",
                'email' => "entrenador$i@club.com",
                'password' => Hash::make('password'),
                'role' => 'entrenador',
                'active' => true
            ]);

            $entrenador = Entrenador::create([
                'usuario_id' => $usuarioE->id,
                'licencia' => "UEFA B",
                'categoria_asignada' => "Juvenil"
            ]);

            // Si tu relación Equipo-Entrenador es muchos a muchos:
            $equipos[$i]->entrenadores()->attach($entrenador->id);
        }

        // 4️⃣ Crear 10 jugadores por equipo (CAMBIO AQUÍ)
        for ($i=1; $i<=2; $i++) {
            for ($j=1; $j<=10; $j++) {
                $usuarioJ = Usuario::create([
                    'name' => "Jugador $j Equipo $i",
                    'email' => "jugador{$i}_{$j}@club.com",
                    'password' => Hash::make('password'),
                    'role' => 'jugador',
                    'active' => true
                ]);

                // Asignamos el equipo_id directamente en la creación
                $jugador = Jugador::create([
                    'usuario_id' => $usuarioJ->id,
                    'equipo_id' => $equipos[$i]->id, // <--- Relación directa
                    'fecha_nacimiento' => now()->subYears(rand(16,20)),
                    'posicion' => ['Portero','Defensa','Centrocampista','Delantero'][rand(0,3)],
                    'dorsal' => $j,
                    'estado' => 'activo'
                ]);
            }
        }

        // 5️⃣ Entrenamientos y Asistencias
        foreach($equipos as $equipo){
            for ($k=1; $k<=5; $k++){
                $entrenamiento = Entrenamiento::create([
                    'equipo_id' => $equipo->id,
                    'fecha' => now()->addDays($k),
                    'hora_inicio' => '18:00',
                    'hora_fin' => '20:00',
                    'lugar' => "Campo Principal"
                ]);

                // Obtenemos los jugadores asignados a este equipo
                $jugadoresDelEquipo = Jugador::where('equipo_id', $equipo->id)->get();

                foreach($jugadoresDelEquipo as $jugador){
                    Asistencia::create([
                        'jugador_id' => $jugador->id,
                        'entrenamiento_id' => $entrenamiento->id,
                        'confirmado' => rand(0,1),
                        'asistio' => rand(0,1)
                    ]);
                }
            }
        }

        // 6️⃣ Partidos y Convocatorias
        foreach($equipos as $equipo){
            for ($k=1; $k<=5; $k++){
                $partido = Partido::create([
                    'equipo_id' => $equipo->id,
                    'fecha' => now()->addDays($k+7),
                    'hora' => '17:00',
                    'lugar' => "Estadio Local",
                    'rival' => "Rival $k",
                    'tipo' => 'liga',
                    'estado' => 'programado'
                ]);

                $jugadoresDelEquipo = Jugador::where('equipo_id', $equipo->id)->get();

                foreach($jugadoresDelEquipo as $jugador){
                    Convocatoria::create([
                        'jugador_id' => $jugador->id,
                        'partido_id' => $partido->id,
                        'confirmado' => rand(0,1),
                        'asistio' => rand(0,1),
                        'titular' => rand(0,1),
                        'minutos_jugados' => rand(0,90),
                        'goles' => rand(0,2),
                        'asistencias' => rand(0,1),
                        'tarjetas_amarillas' => rand(0,1),
                        'tarjetas_rojas' => 0
                    ]);
                }
            }
        }
    }
}