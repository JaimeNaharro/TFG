@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Registrar Nuevo Jugador</h1>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jugadores.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" name="name" class="form-control" placeholder="Ej: Juan Pérez" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" placeholder="juan@club.com" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}" required>
            <div class="form-text">Necesaria para validar la categoría del equipo.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Jugador</button>
        <a href="{{ route('admin.jugadores') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection