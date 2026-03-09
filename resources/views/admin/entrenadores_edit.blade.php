@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('admin.entrenadores') }}" class="btn btn-link p-0 text-decoration-none">← Volver a la lista</a>
        <h1 class="mt-2">Editar Entrenador: {{ $entrenador->usuario->name }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.entrenadores.update', $entrenador->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nombre Completo</label>
                        <input type="text" name="name" class="form-control" 
                               value="{{ old('name', $entrenador->usuario->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Correo Electrónico</label>
                        <input type="email" class="form-control bg-light" 
                               value="{{ $entrenador->usuario->email }}" readonly>
                        <div class="form-text">El email no se puede modificar por seguridad.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nº de Licencia</label>
                    <input type="text" name="licencia" class="form-control" value="{{ old('licencia', $entrenador->licencia) }}" placeholder="Ej: LIC-12345">
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary px-4">Actualizar Entrenador</button>
                    <a href="{{ route('admin.entrenadores') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection