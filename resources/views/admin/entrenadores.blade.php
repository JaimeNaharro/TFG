@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Entrenadores</h1>
        <a href="{{ route('admin.entrenadores.create') }}" class="btn btn-success">Nuevo Entrenador</a>
    </div>

    <div class="card shadow-sm">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Licencia</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entrenadores as $ent)
                <tr>
                    <td><strong>{{ $ent->usuario->name }}</strong></td>
                    <td>{{ $ent->usuario->email }}</td>
                    <td>{{ $ent->licencia ?? 'N/A' }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.entrenadores.edit', $ent->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('admin.entrenadores.destroy', $ent->id) }}" method="POST" class="d-inline">
                            @csrf 
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Borrar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection