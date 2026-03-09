@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Registrar Entrenador</h1>
    <form action="{{ route('admin.entrenadores.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        <div class="mb-3">
            <label>Nombre Completo</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nº Licencia (Opcional)</label>
            <input type="text" name="licencia" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Guardar Entrenador</button>
    </form>
</div>
@endsection