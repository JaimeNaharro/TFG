@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('admin.equipos') }}" class="btn btn-link p-0 text-decoration-none">← Volver a equipos</a>
        <h1 class="mt-2">Asignar Jugadores a: {{ $equipoActual->nombre }}</h1>
        <p class="text-muted">Categoría: {{ $equipoActual->categoria }} (Solo se muestran jugadores aptos por edad)</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.equipos.guardar_asignacion', $equipoActual->id) }}" method="POST">
        @csrf
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Jugadores Disponibles</h5>
                <button type="submit" class="btn btn-primary">Añadir Seleccionados</button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>Nombre</th>
                            <th>Edad</th>
                            <th>Posición</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $hoy = new DateTime();
                        @endphp

                        @forelse($jugadoresLibres as $jugador)
                        @php
                            $nacimiento = new DateTime($jugador->fecha_nacimiento);
                            $edad = $hoy->diff($nacimiento)->y;
                        @endphp
                        <tr>
                            <td>
                                <input type="checkbox" name="jugadores[]" value="{{ $jugador->id }}" class="form-check-input jugador-checkbox">
                            </td>
                            <td><strong>{{ $jugador->usuario->name }}</strong></td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $edad }} años</span>
                            </td>
                            <td>{{ $jugador->posicion ?? 'Sin definir' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No hay jugadores libres disponibles para la edad de esta categoría.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('checkAll').addEventListener('click', function() {
        let checkboxes = document.querySelectorAll('.jugador-checkbox');
        checkboxes.forEach((checkbox) => {
            checkbox.checked = this.checked;
        });
    });
</script>
@endsection