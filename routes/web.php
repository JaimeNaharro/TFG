<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JugadorController;
use App\Http\Controllers\EntrenadorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\AuthController;

// ------------------------
// Rutas Login
// ------------------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ------------------------
// Rutas Jugador
// ------------------------
Route::middleware(['role:jugador'])->group(function() {
    Route::get('/jugadores', [JugadorController::class, 'index'])->name('jugadores.index');
    Route::get('/jugadores/{jugador}', [JugadorController::class, 'show'])->name('jugadores.show');
    Route::post('/asistencias/confirmar/{jugador}', [AsistenciaController::class, 'confirmar'])->name('asistencias.confirmar');
});

// ------------------------
// Rutas Entrenador
// ------------------------
Route::middleware(['role:entrenador'])->group(function() {
    Route::get('/entrenadores', [EntrenadorController::class, 'index'])->name('entrenadores.index');
    Route::get('/entrenadores/{equipo}', [EntrenadorController::class, 'show'])->name('entrenadores.show');
    Route::get('/entrenadores/convocatorias/{partido}', [EntrenadorController::class, 'convocatorias'])->name('entrenadores.convocatorias');
    Route::patch('/entrenador/jugadores/{id}', [App\Http\Controllers\EntrenadorController::class, 'updateJugador'])->name('entrenador.jugadores.update');
    //PARTIDOS
    Route::get('/partidos/{partido}', [App\Http\Controllers\PartidoController::class, 'show'])->name('partidos.show');
    Route::post('/partidos/{partido}/registrar', [App\Http\Controllers\PartidoController::class, 'registrarEvento'])->name('partidos.registrar-evento');
    Route::post('/partidos/{partido}/registrar-masivo', [App\Http\Controllers\PartidoController::class, 'registrarEventoMasivo'])->name('partidos.registrar-evento-masivo');
    Route::post('/partidos', [App\Http\Controllers\PartidoController::class, 'store'])->name('partidos.store');
    Route::get('/partidos/create/{equipo_id}', [App\Http\Controllers\PartidoController::class, 'create'])->name('partidos.create');
    //CALENDARIO
    Route::get('/partidos/{entrenador_id?}', [App\Http\Controllers\PartidoController::class, 'index'])->name('partidos.index');});
    //ENTRENAMIENTOS
    Route::get('/entrenamientos/create/{equipo_id}', [App\Http\Controllers\EntrenamientoController::class, 'create'])->name('entrenamientos.create');
    Route::post('/entrenamientos', [App\Http\Controllers\EntrenamientoController::class, 'store'])->name('entrenamientos.store');
    Route::resource('entrenamientos', App\Http\Controllers\EntrenamientoController::class);
Route::resource('partidos', App\Http\Controllers\PartidoController::class);
// ------------------------
// Rutas Administrador
// ------------------------
Route::middleware(['role:admin'])->group(function() {
    //INDEX ADMIN
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    //EQUIPOS
    Route::get('/admin/equipos', [AdminController::class, 'equipos'])->name('admin.equipos');
    Route::get('/admin/equipos/crear', [AdminController::class, 'crearEquipo'])->name('admin.equipos.crear');
    Route::post('/admin/equipos/guardar', [AdminController::class, 'guardarEquipo'])->name('admin.equipos.guardar');
    Route::get('/admin/equipos/{id}/editar', [AdminController::class, 'editarEquipo'])->name('admin.equipos.editar');
    Route::put('/admin/equipos/{id}/actualizar', [AdminController::class, 'actualizarEquipo'])->name('admin.equipos.actualizar');
    Route::delete('/admin/equipos/{id}/eliminar', [AdminController::class, 'eliminarEquipo'])->name('admin.equipos.eliminar');
    Route::post('/admin/equipos/reiniciar-temporada', [AdminController::class, 'reiniciarTemporada'])->name('admin.equipos.reiniciar_temporada');
    Route::get('/admin/equipos/reporte-final', [AdminController::class, 'reporteFinal'])->name('admin.equipos.reporte_final');
    Route::get('/admin/reporte-pdf', [AdminController::class, 'descargarPDF'])->name('admin.reporte.pdf');
    Route::get('/admin/equipos/{id}/gestionar', [AdminController::class, 'gestionarJugadores'])->name('admin.equipos.gestionar');
    Route::post('/admin/equipos/quitar-jugador/{id}', [AdminController::class, 'quitarJugador'])->name('admin.equipos.quitarJugador');

    //PAGOS
    Route::get('/admin/pagos', [AdminController::class, 'pagos'])->name('admin.pagos');
    Route::post('/admin/pagos/extra/{jugadorId}', [AdminController::class, 'añadirCargoExtra'])->name('admin.pagos.extra');
    Route::post('/admin/pagos/pagar-todo/{jugadorId}', [AdminController::class, 'pagarTodo'])->name('admin.pagos.pagarTodo');
    Route::patch('/admin/pagos/{id}/pagado', [AdminController::class, 'marcarPagado'])->name('admin.pagos.marcarPagado');
    Route::post('/admin/pagos/generar-global', [AdminController::class, 'generarPagoGlobal'])->name('admin.pagos.generarGlobal');
    Route::get('/admin/pagos/historial/{jugadorId}', [App\Http\Controllers\AdminController::class, 'obtenerHistorial']);

    //JUGADORES
    Route::get('/admin/jugadores', [AdminController::class, 'jugadores'])->name('admin.jugadores');
    Route::get('/admin/jugadores/create', [AdminController::class, 'createJugador'])->name('admin.jugadores.create');
    Route::post('/admin/jugadores', [AdminController::class, 'storeJugador'])->name('admin.jugadores.store');
    Route::get('/admin/jugadores/{id}/edit', [AdminController::class, 'editJugador'])->name('admin.jugadores.edit');
    Route::put('/admin/jugadores/{id}', [AdminController::class, 'updateJugador'])->name('admin.jugadores.update');
    Route::delete('/admin/jugadores/{id}', [AdminController::class, 'destroyJugador'])->name('admin.jugadores.destroy');
    Route::post('/admin/pagos/abonar/{jugadorId}', [AdminController::class, 'abonarParcial'])->name('admin.pagos.abonar');

    //ASIGNAR JUGADORES A EQUIPOS
    Route::get('/admin/equipos/{id}/asignar', [AdminController::class, 'mostrarAsignacion'])->name('admin.equipos.asignar');
    Route::post('/admin/equipos/{id}/asignar', [AdminController::class, 'guardarAsignacion'])->name('admin.equipos.guardar_asignacion');

    //ENTRENADORES
    Route::get('/admin/entrenadores', [AdminController::class, 'entrenadores'])->name('admin.entrenadores');
    Route::get('/admin/entrenadores/crear', [AdminController::class, 'createEntrenador'])->name('admin.entrenadores.create');
    Route::post('/admin/entrenadores/guardar', [AdminController::class, 'storeEntrenador'])->name('admin.entrenadores.store');
    Route::get('/admin/entrenadores/{id}/editar', [AdminController::class, 'editEntrenador'])->name('admin.entrenadores.edit');
    Route::put('/admin/entrenadores/{id}/actualizar', [AdminController::class, 'updateEntrenador'])->name('admin.entrenadores.update');
    Route::delete('/admin/entrenadores/{id}/eliminar', [AdminController::class, 'destroyEntrenador'])->name('admin.entrenadores.destroy');
});