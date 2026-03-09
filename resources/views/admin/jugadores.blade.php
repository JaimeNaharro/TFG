@extends('layouts.app')

@section('content')
<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <h1>Gestión de Jugadores</h1>
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        {{--BOTÓN AGREGAR JUGADOR--}}
        <a href="{{ route('admin.jugadores.create') }}" class="btn btn-success">Agregar Jugador</a>
        {{--BUSCADOR--}}
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search">🔍</i></span>
                <input type="text" id="buscador" class="form-control" placeholder="Buscador">
            </div>
        </div>
    </div>
    {{--TABLA--}}
    <table class="table align-middle" id="tablaJugadores">
        <thead class="table-light">
            <tr>
                <th>
                    <a href="{{ route('admin.jugadores', ['sort' => 'nombre', 'direction' => request('sort') == 'nombre' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="sort-link">
                        Nombre @if(request('sort') == 'nombre') <span>{{ request('direction') == 'asc' ? '▲' : '▼' }}</span> @endif
                    </a>
                </th>
                <th>
                    <a href="{{ route('admin.jugadores', ['sort' => 'fecha_nacimiento', 'direction' => request('sort') == 'fecha_nacimiento' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="sort-link">
                        F. Nacimiento @if(request('sort') == 'fecha_nacimiento') <span>{{ request('direction') == 'asc' ? '▲' : '▼' }}</span> @endif
                    </a>
                </th>
                <th>
                    <a href="{{ route('admin.jugadores', ['sort' => 'fecha_nacimiento', 'direction' => request('sort') == 'fecha_nacimiento' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="sort-link">
                        Edad @if(request('sort') == 'fecha_nacimiento') <span>{{ request('direction') == 'asc' ? '▲' : '▼' }}</span> @endif
                    </a>
                </th>
                <th>
                    <a href="{{ route('admin.jugadores', ['sort' => 'equipo', 'direction' => request('sort') == 'equipo' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="sort-link">
                        Equipo @if(request('sort') == 'equipo') <span>{{ request('direction') == 'asc' ? '▲' : '▼' }}</span> @endif
                    </a>
                </th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="bodyJugadores">
            @foreach($jugadores as $jugador)
            @php
                //CÁLCULO DE EDAD
                $cumple = new DateTime($jugador->fecha_nacimiento);
                $hoy = new DateTime();
                $edad = $hoy->diff($cumple)->y;
            @endphp
            <tr>
                <td class="nombre-jugador"><strong>{{ $jugador->usuario->name }}</strong></td>
                {{--FECHA CON FORMATO--}}
                <td>{{ date('d/m/Y', strtotime($jugador->fecha_nacimiento)) }}</td>
                {{--EDAD CALCULADA--}}
                <td><span class="badge bg-info text-dark">{{ $edad }} años</span></td>
                <td>
                    @if($jugador->equipo)
                        {{ $jugador->equipo->nombre }} 
                    @else
                        <span class="badge bg-secondary">Sin equipo</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.jugadores.edit', $jugador->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('admin.jugadores.destroy', $jugador->id) }}" method="POST" style="display:inline;">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{--SCRIPT--}}
<script>
    document.getElementById('buscador').addEventListener('keyup', function() {
        let filtro = this.value.toLowerCase();
        let filas = document.querySelectorAll('#bodyJugadores tr');

        filas.forEach(fila => {
            let textoFila = fila.innerText.toLowerCase();
            fila.style.display = textoFila.includes(filtro) ? '' : 'none';
        });
    });
</script>
<style>
    .sort-link { text-decoration: none; color: #212529; font-weight: bold; display: block; }
    .sort-link:hover { color: #0d6efd; }
    .sort-link span { font-size: 0.8em; margin-left: 5px; }
    .nombre-jugador { font-size: 1.05rem; }
</style>
@endsection