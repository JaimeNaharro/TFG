<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partido;
use App\Models\Estadistica;
use App\Models\Jugador;
use App\Models\Equipo;
use Carbon\Carbon;

class PartidosTableSeeder extends Seeder
{
    public function run()
    {
        $equipo = Equipo::first();

        if (!$equipo) {
            $this->command->error("No hay equipos en la base de datos.");
            return;
        }

        // Buscamos específicamente al jugador con ID 4
        $jugadorTarget = Jugador::find(1);
        
        if (!$jugadorTarget) {
            $this->command->error("El jugador con ID 4 no existe.");
            return;
        }

        $rivales = ['Real Madrid', 'FC Barcelona', 'Atlético de Madrid', 'Sevilla FC', 'Real Betis'];
        
        foreach ($rivales as $index => $rival) {
            $partido = Partido::create([
                'equipo_id' => $equipo->id,
                'rival'     => $rival,
                'fecha'     => Carbon::now()->subDays($index * 7)->format('Y-m-d'),
                'hora'      => '17:00:00',
                'lugar'     => 'Estadio Municipal',
                'tipo'      => 'liga',
                'estado'    => 'jugado',
            ]);

            // Asignamos estadísticas al jugador con ID 4
            Estadistica::create([
                'jugador_id' => $jugadorTarget->id,
                'partido_id' => $partido->id,
                'minutos'    => 90,
                'goles'      => rand(1, 3),
                'asistencias' => rand(0, 2),
                'tarjetas_amarillas' => rand(0, 1),
                'tarjetas_rojas' => 0,
                'titular'    => true,
            ]);
        }
        
        $this->command->info("¡Éxito! Estadísticas generadas específicamente para el jugador ID 4.");
    }
}