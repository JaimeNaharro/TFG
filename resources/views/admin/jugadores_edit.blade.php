@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Jugador: {{ $jugador->usuario->name }}</h1>

    <form action="{{ route('admin.jugadores.update', $jugador->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $jugador->usuario->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento', $jugador->fecha_nacimiento) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Actualizar Jugador</button>
        <a href="{{ route('admin.jugadores') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection