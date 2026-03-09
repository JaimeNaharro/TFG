@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('admin.equipos') }}" class="btn btn-link p-0 text-decoration-none">← Volver a equipos</a>
        <h1 class="mt-2">Gestionar: {{ $equipo->nombre }}</h1>
        <p class="text-muted">{{ $equipo->categoria }} - {{ $equipo->temporada->nombre }}</p>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">Jugadores en plantilla</h5>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Edad</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipo->jugadores as $jugador)
                    <tr>
                        <td><strong>{{ $jugador->usuario->name }}</strong></td>
                        <td>
                            @if($jugador->fecha_nacimiento)
                                {{ \Carbon\Carbon::parse($jugador->fecha_nacimiento)->age }} años
                            @else
                                <span class="text-muted small">N/A</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.equipos.quitarJugador', $jugador->id) }}" method="POST" onsubmit="return confirm('¿Quitar a este jugador del equipo?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Quitar del equipo</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">No hay jugadores asignados a este equipo.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection