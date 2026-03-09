@extends('layouts.app')

@section('content')
    <div class="container py-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-4">
            <h1 class="fw-bold">{{ $equipo->nombre }}</h1>
            <p class="text-muted">Categoría: {{ $equipo->categoria }} | Temporada: {{ $equipo->temporada ? $equipo->temporada->anio_inicio . '-' . $equipo->temporada->anio_fin : 'N/A' }}</p>
            <a href="{{ route('entrenadores.index') }}" class="btn btn-outline-secondary">← Volver a mis equipos</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Plantilla de Jugadores</h5>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Dorsal</th>
                            <th>Nombre</th>
                            <th>Posición</th>
                            <th>Goles</th>
                            <th>Estado (Próximo Entrenamiento)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jugadores as $jugador)
                        @php
                            // Buscamos el último entrenamiento del equipo para mostrar su estado
                            $ultimoEntrenamiento = $equipo->entrenamientos()->latest()->first();
                            $asistencia = $ultimoEntrenamiento ? $jugador->asistencias()->where('entrenamiento_id', $ultimoEntrenamiento->id)->first() : null;
                        @endphp
                        <tr>
                            <td><span class="badge bg-dark">{{ $jugador->dorsal ?? '-' }}</span></td>
                            <td>{{ $jugador->usuario->name }}</td>
                            <td>{{ $jugador->posicion ?? 'No definida' }}</td>
                            <td>{{ $jugador->total_goles ?? 0 }}</td>
                            <td>
                                @if(!$asistencia)
                                    <span class="badge bg-secondary">Pendiente</span>
                                @elseif($asistencia->confirmado)
                                    <span class="badge bg-success">Viene</span>
                                @else
                                    <span class="badge bg-danger">No viene</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editarJugadorModal"
                                        data-id="{{ $jugador->id }}"
                                        data-pos="{{ $jugador->posicion }}"
                                        data-dorsal="{{ $jugador->dorsal }}">
                                    Editar
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="card border-0 shadow-sm mt-4">
        
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Horarios de Entrenamiento</h5>
            <span class="badge bg-primary">{{ $equipo->entrenamientos->count() }} entrenamientos semanales</span>
            <a href="{{ url('/entrenamientos/create/' . $equipo->id) }}" class="btn btn-success btn-sm">+ Nuevo Entrenamiento</a>
        </div>
        <div class="card-body">
            @if($equipo->entrenamientos->count() > 0)
                <div class="row">
                    @foreach($equipo->entrenamientos as $entrenamiento)
                        <div class="col-md-6 mb-3">
                            <div class="p-4 border rounded bg-light position-relative" style="min-height: 120px;">
                                
                                <div class="position-absolute top-0 end-0 p-2 d-flex gap-1">
                                    <a href="{{ route('entrenamientos.edit', $entrenamiento->id) }}" class="btn btn-sm btn-outline-primary">EDITAR</a>
                                    <form action="{{ route('entrenamientos.destroy', $entrenamiento->id) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')">ELIMINAR</button>
                                    </form>
                                </div>

                                <div class="pe-5">
                                    <i class="bi bi-calendar-event"></i>
                                    <strong class="fs-5">{{ $entrenamiento->dia_semana }}</strong>
                                    <div class="text-muted small">
                                        {{ \Carbon\Carbon::parse($entrenamiento->hora_inicio)->format('H:i') }} - 
                                        {{ \Carbon\Carbon::parse($entrenamiento->hora_fin)->format('H:i') }}
                                    </div>
                                    <div class="small text-primary mt-1">
                                        <i class="bi bi-geo-alt"></i> {{ $entrenamiento->lugar }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center py-3">No hay días de entrenamiento definidos para este equipo.</p>
            @endif
        </div>
    </div>
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Calendario de Partidos</h5>
            <span class="badge bg-primary">{{ $equipo->partidos->count() }} partidos</span>
            <a href="{{ url('/partidos/create/' . $equipo->id) }}" class="btn btn-success btn-sm">+ Nuevo Partido</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Rival</th>
                        <th>Fecha y Hora</th>
                        <th>Lugar</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipo->partidos as $partido)
                    <tr>
                        <td><strong>{{ $partido->rival }}</strong></td>
                        <td>
                            <div class="small">{{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y') }}</div>
                            <div class="text-muted small">{{ $partido->hora }}</div>
                        </td>
                        <td><small>{{ $partido->lugar }}</small></td>
                        <td>
                            @if($partido->estado == 'programado')
                                <span class="badge rounded-pill bg-info text-dark">Programado</span>
                            @elseif($partido->estado == 'jugado')
                                <span class="badge rounded-pill bg-success">Jugado</span>
                            @else
                                <span class="badge rounded-pill bg-secondary text-white">Cancelado</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('partidos.show', $partido->id) }}" class="btn btn-sm btn-dark">
                                @if($partido->estado == 'jugado')
                                    Ver Acta
                                @else
                                    Gestionar
                                @endif
                            </a>
                            <a href="{{ route('partidos.edit', $partido->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('partidos.destroy', $partido->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No hay partidos programados para este equipo.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="modal fade" id="editarJugadorModal" tabindex="-1" aria-labelledby="editarJugadorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarJugador" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="editarJugadorModalLabel">Editar Ficha de Jugador</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="inputPosicion" class="form-label">Posición</label>
                            <select name="posicion" id="inputPosicion" class="form-control" required>
                                <option value="Portero">Portero</option>
                                <option value="Defensa">Defensa</option>
                                <option value="Centrocampista">Centrocampista</option>
                                <option value="Delantero">Delantero</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="inputDorsal" class="form-label">Dorsal</label>
                            <input type="number" name="dorsal" id="inputDorsal" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('editarJugadorModal');
        modal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var pos = button.getAttribute('data-pos');
            var dorsal = button.getAttribute('data-dorsal');
            
            var form = modal.querySelector('#formEditarJugador');
            // Asegúrate de que esta ruta coincida con tu web.php
            form.action = '/entrenador/jugadores/' + id; 
            
            modal.querySelector('#inputPosicion').value = pos;
            modal.querySelector('#inputDorsal').value = dorsal;
        });
    });
</script>
@endsection