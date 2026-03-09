@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Equipos</h1>

    @if(session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.equipos.crear') }}" class="btn btn-success mb-3">Agregar Equipo</a>

    <table class="table align-middle">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Entrenador</th>
                <th>Temporada</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            {{--LISTAR EQUIPOS--}}
            @foreach($equipos as $equipo)
            <tr>
                <td>{{ $equipo->nombre }}</td>
                <td>{{ $equipo->categoria }}</td>
                <td>
                    @if($equipo->entrenador)
                        {{ $equipo->entrenador->usuario->name }}
                    @else
                        <span class="text-muted small"><em>Sin asignar</em></span>
                    @endif
                </td>
                <td>{{ $equipo->temporada->anio_inicio }}-{{ $equipo->temporada->anio_fin }}</td>
                <td>
                    <a href="{{ route('admin.equipos.asignar', $equipo->id) }}" class="btn btn-primary btn-sm">Asignar Jugadores</a>
                    <a href="{{ route('admin.equipos.editar', $equipo->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('admin.equipos.eliminar', $equipo->id) }}" method="POST" style="display:inline;">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar el equipo {{ $equipo->nombre }}?')">Eliminar</button>
                    </form>
                    <a href="{{ route('admin.equipos.gestionar', $equipo->id) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-people"></i> Gestionar Jugadores</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection