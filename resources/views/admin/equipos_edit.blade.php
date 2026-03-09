@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Equipo: {{ $equipo->nombre }}</h1>
        <a href="{{ route('admin.equipos') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>

    <div class="card shadow-sm border-warning">
        <div class="card-body">
            <form action="{{ route('admin.equipos.actualizar', $equipo->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Categoría (Control de Edad)</label>
                    <select name="categoria" id="select_categoria" class="form-select" required onchange="autocompletarNombre()">
                        @php
                            $categorias = ['Chupetín', 'Prebenjamín', 'Benjamín', 'Alevín', 'Infantil', 'Cadete', 'Juvenil', 'Senior'];
                        @endphp
                        @foreach($categorias as $cat)
                            <option value="{{ $cat }}" {{ $equipo->categoria == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre del Equipo</label>
                    <input type="text" name="nombre" id="input_nombre" class="form-control" value="{{ old('nombre', $equipo->nombre) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Entrenador Responsable</label>
                    <select name="entrenador_id" class="form-select">
                        <option value="">-- Sin entrenador asignado --</option>
                        @foreach($entrenadores as $ent)
                            <option value="{{ $ent->id }}" {{ $equipo->entrenador_id == $ent->id ? 'selected' : '' }}>
                                {{ $ent->usuario->name }} {{ $ent->licencia ? "({$ent->licencia})" : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">El entrenador podrá ver la lista de jugadores y gestionar asistencias.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Temporada</label>
                    <select name="temporada_id" class="form-select" required>
                        @foreach($temporadas as $t)
                            <option value="{{ $t->id }}" {{ $equipo->temporada_id == $t->id ? 'selected' : '' }}>
                                {{ $t->anio_inicio }} - {{ $t->anio_fin }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Actualizar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

function autocompletarNombre() {
    const select = document.getElementById('select_categoria');
    const inputNombre = document.getElementById('input_nombre');
    const categoriaTexto = select.options[select.selectedIndex].value;
    if(confirm('¿Deseas actualizar también el nombre del equipo con la nueva categoría?')) {
        inputNombre.value = categoriaTexto + " ";
        inputNombre.focus();
    }
}
</script>
@endsection