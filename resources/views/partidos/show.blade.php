@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Acta del Partido: {{ $partido->rival }}</h1>
            <p class="text-muted">
                {{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y') }} | 
                Lugar: {{ $partido->lugar }} | 
                Tipo: <span class="badge bg-secondary">{{ ucfirst($partido->tipo) }}</span>
            </p>
        </div>
        <a href="{{ route('entrenadores.show', $partido->equipo_id) }}" class="btn btn-outline-secondary">
            ← Volver al Equipo
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- FORMULARIO GLOBAL --}}
    <form action="{{ route('partidos.registrar-evento-masivo', $partido->id) }}" method="POST">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Estadísticas de los Jugadores</h5>
                <button type="submit" class="btn btn-primary shadow-sm">
                    💾 Guardar todos los datos
                </button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Jugador</th>
                            <th style="width: 90px;">Minutos</th>
                            <th style="width: 100px;">Goles</th>
                            <th style="width: 100px;">Asist.</th>
                            <th style="width: 120px;">T. Amarilla</th>
                            <th style="width: 120px;">T. Roja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partido->equipo->jugadores as $jugador)
                            @php
                                $stat = $estadisticas->where('jugador_id', $jugador->id)->first();
                            @endphp
                            <tr class="{{ ($stat->tarjetas_rojas ?? 0) > 0 ? 'table-danger' : (($stat->tarjetas_amarillas ?? 0) > 0 ? 'table-warning' : '') }}">
                                <td>
                                    <strong>{{ $jugador->usuario->name }}</strong>
                                    <input type="hidden" name="estadisticas[{{ $jugador->id }}][jugador_id]" value="{{ $jugador->id }}">
                                </td>
                                <td>
                                    {{-- Input para minutos --}}
                                    <input type="number" name="estadisticas[{{ $jugador->id }}][minutos]" 
                                        value="{{ $stat->minutos ?? 0 }}" min="0" max="120" 
                                        class="form-control form-control-sm border-primary">
                                </td>
                                <td>
                                    <input type="number" name="estadisticas[{{ $jugador->id }}][goles]" value="{{ $stat->goles ?? 0 }}" min="0" class="form-control form-control-sm">
                                </td>
                                <td>
                                    <input type="number" name="estadisticas[{{ $jugador->id }}][asistencias]" value="{{ $stat->asistencias ?? 0 }}" min="0" class="form-control form-control-sm">
                                </td>
                                <td>
                                    <select name="estadisticas[{{ $jugador->id }}][tarjetas_amarillas]" class="form-select form-select-sm">
                                        <option value="0" {{ ($stat->tarjetas_amarillas ?? 0) == 0 ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ ($stat->tarjetas_amarillas ?? 0) == 1 ? 'selected' : '' }}>Sí</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="estadisticas[{{ $jugador->id }}][tarjetas_rojas]" class="form-select form-select-sm">
                                        <option value="0" {{ ($stat->tarjetas_rojas ?? 0) == 0 ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ ($stat->tarjetas_rojas ?? 0) == 1 ? 'selected' : '' }}>Sí</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>
@endsection