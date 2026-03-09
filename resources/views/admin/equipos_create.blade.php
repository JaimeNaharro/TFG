@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Nuevo Equipo</h1> 
        <a href="{{ route('admin.equipos') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.equipos.guardar') }}" method="POST" onsubmit="return confirm('¿Confirmas que los datos del nuevo equipo son correctos?')">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Categoría (Control de Edad)</label>
                    <select name="categoria" id="select_categoria" class="form-select" required onchange="autocompletarNombre()">
                        <option value="" disabled selected>Selecciona una categoría...</option>
                        <option value="Chupetín">Chupetín (4-5 años)</option>
                        <option value="Prebenjamín">Prebenjamín (6-7 años)</option>
                        <option value="Benjamín">Benjamín (8-9 años)</option>
                        <option value="Alevín">Alevín (10-11 años)</option>
                        <option value="Infantil">Infantil (12-13 años)</option>
                        <option value="Cadete">Cadete (14-15 años)</option>
                        <option value="Juvenil">Juvenil (16-18 años)</option>
                        <option value="Senior">Senior (+18 años)</option>
                    </select>
                    <small class="text-muted">Esto filtrará automáticamente a los jugadores por su edad.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre del Equipo</label>
                    <input type="text" name="nombre" id="input_nombre" class="form-control" placeholder="Ej: Juvenil B" value="{{ old('nombre') }}" required>
                    <small class="text-muted">Ejemplo: Juvenil A, Infantil B, Senior Femenino...</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Entrenador Responsable</label>
                    <select name="entrenador_id" class="form-select">
                        <option value="" selected>-- Sin entrenador asignado (opcional) --</option>
                        @foreach($entrenadores as $ent)
                            <option value="{{ $ent->id }}">
                                {{ $ent->usuario->name }} {{ $ent->licencia ? "({$ent->licencia})" : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Podrás cambiarlo más adelante desde la edición del equipo.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Temporada</label>
                    <select name="temporada_id" class="form-select" required>
                        <option value="" disabled selected>Selecciona una temporada...</option>
                        @foreach($temporadas as $t)
                            <option value="{{ $t->id }}">
                                {{ $t->anio_inicio }} - {{ $t->anio_fin }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success px-4">Crear Equipo</button>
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
    inputNombre.value = categoriaTexto + " ";
    inputNombre.focus();
}
</script>
@endsection