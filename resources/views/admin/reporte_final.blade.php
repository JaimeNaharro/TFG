<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Final de Temporada</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        
        /* Tabla de resumen superior */
        .resumen-table { width: 100%; margin-bottom: 20px; border-spacing: 10px; border-collapse: separate; }
        .resumen-card { background: #f4f4f4; border: 1px solid #ddd; padding: 10px; text-align: center; width: 33%; }
        .resumen-card h6 { margin: 0; color: #666; font-size: 10px; text-transform: uppercase; }
        .resumen-card h4 { margin: 5px 0 0 0; font-size: 18px; }

        /* Secciones de equipos */
        .equipo-section { margin-top: 30px; page-break-inside: avoid; }
        .equipo-header { background: #2c3e50; color: white; padding: 8px 12px; font-size: 14px; font-weight: bold; }
        
        /* Tablas de jugadores */
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th { background: #eee; border: 1px solid #ccc; padding: 6px; text-align: left; font-size: 11px; }
        td { border: 1px solid #ccc; padding: 6px; font-size: 11px; }

        /* Sección de Jugadores Libres */
        .libres-section { margin-top: 40px; border: 1px solid #f39c12; page-break-inside: avoid; }
        .libres-header { background: #f39c12; color: white; padding: 8px; font-weight: bold; }
        .libres-list { padding: 10px; background: #fffdf9; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 9px; color: #777; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Reporte Final de Temporada</h1>
        <p>Fecha de generación: {{ date('d/m/Y') }}</p>
    </div>

    {{--RESUMEN--}}
    <table class="resumen-table">
        <tr>
            <td class="resumen-card">
                <h6>Total Equipos</h6>
                <h4>{{ $equipos->count() }}</h4>
            </td>
            <td class="resumen-card">
                <h6>Jugadores Asignados</h6>
                <h4>{{ $equipos->sum(fn($e) => $e->jugadores->count()) }}</h4>
            </td>
            <td class="resumen-card">
                <h6>Jugadores Libres</h6>
                <h4>{{ \App\Models\Jugador::whereNull('equipo_id')->count() }}</h4>
            </td>
        </tr>
    </table>

    {{--LISTAR POR EQUIPO--}}
    @foreach($equipos as $equipo)
        <div class="equipo-section">
            <div class="equipo-header">
                {{ $equipo->nombre }} ({{ $equipo->categoria }}) - {{ $equipo->jugadores->count() }} Jugadores
            </div>
            <p style="margin: 5px 0;"><strong>Temporada:</strong> {{ $equipo->temporada->anio_inicio }} - {{ $equipo->temporada->anio_fin }}</p>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 15%;">Dorsal</th>
                        <th>Nombre del Jugador</th>
                        <th style="width: 30%;">Posición</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipo->jugadores as $jugador)
                        <tr>
                            <td>{{ $jugador->dorsal }}</td>
                            <td>{{ $jugador->usuario->name }}</td>
                            <td>{{ $jugador->posicion }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #999;">No hay jugadores asignados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach

    {{--SECCIÓN DE JUGADORES LIBRES--}}
    @php $libres = \App\Models\Jugador::with('usuario')->whereNull('equipo_id')->get(); @endphp
    @if($libres->isNotEmpty())
        <div class="libres-section">
            <div class="libres-header">
                Jugadores que terminan la temporada sin equipo asignado
            </div>
            <div class="libres-list">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre del Jugador</th>
                            <th>Posición</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($libres as $l)
                            <tr>
                                <td>{{ $l->usuario->name }}</td>
                                <td>{{ $l->posicion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="footer">
        Club Deportivo - Generado el {{ date('d/m/Y H:i') }}
    </div>

</body>
</html>