<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\RegistroEquipoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\AjustesController;
use App\Http\Controllers\NotificacionController;

Route::get('/debug-login', function() {
    try {
        return view('login');
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin/regenerar-qr-equipos', function () {
        if (!auth()->check()) {
            abort(403, 'No autorizado');
        }

        $equipos = \App\Models\Equipo::all();
        $actualizados = 0;
        $errores = [];

        foreach ($equipos as $equipo) {
            try {
                $qrUrl = route('inventario.equipo', $equipo->id);
                $equipo->update(['qr_code' => $qrUrl]);
                $actualizados++;
            } catch (\Exception $e) {
                $errores[] = "Equipo ID {$equipo->id}: {$e->getMessage()}";
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Se regeneraron {$actualizados} códigos QR correctamente",
            'equipos_actualizados' => $actualizados,
            'total_equipos' => $equipos->count(),
            'errores' => $errores
        ]);
    })->name('admin.regenerar-qr');

    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario');
    
    Route::get('/inventario/autocomplete', [InventarioController::class, 'autocomplete'])->name('inventario.autocomplete');
    
    Route::post('/inventario/asignaciones', [InventarioController::class, 'storeAsignaciones'])->name('inventario.asignaciones');
    
    Route::post('/limpiar-notificaciones', [InventarioController::class, 'limpiarNotificaciones'])->name('notificaciones.limpiar');
    
    Route::post('/insumo/{id}/desasignar', [InventarioController::class, 'desasignarInsumo'])->name('insumo.desasignar');
    Route::delete('/insumo/{id}/eliminar-asignacion', [InventarioController::class, 'eliminarAsignacionInsumo'])->name('insumo.eliminar-asignacion');

    Route::get('/inventario/equipo/{id}', [InventarioController::class, 'detalleEquipo'])->name('inventario.equipo');
    Route::get('/inventario/insumo/{id}', [InventarioController::class, 'detalleInsumo'])->name('inventario.insumo');

    Route::get('/inventario/exportar', [InventarioController::class, 'exportar'])->name('inventario.exportar');
    Route::get('/reporte/equipo/{id}', [InventarioController::class, 'reporteIndividual'])->name('equipo.reporte');
    
    Route::get('/dashboard/exportar', [DashboardController::class, 'exportar'])->name('dashboard.exportar');

        // Rutas para notificaciones
    Route::prefix('notificaciones')->group(function () {
        Route::get('/obtener', [NotificacionController::class, 'obtenerNotificaciones'])
            ->name('notificaciones.obtener');
        
        Route::post('/limpiar-todas', [NotificacionController::class, 'limpiarTodasNotificaciones'])
            ->name('notificaciones.limpiar.todas');
        
        Route::post('/agregar', [NotificacionController::class, 'agregarNotificacionSesion'])
            ->name('notificaciones.agregar');
        
        Route::post('/marcar-todas-leidas', [NotificacionController::class, 'marcarTodasComoLeidas'])
            ->name('notificaciones.marcar.todas.leidas');
    });

    // ============================================================================
    // REGISTRO DE INVENTARIO (EQUIPOS E INSUMOS) - VERSIÓN CORREGIDA
    // ============================================================================
    
    // Vista del formulario (solo una ruta GET para ambos)
    Route::get('/registro-equipo', [RegistroEquipoController::class, 'create'])->name('registro_equipo.create');
    
    // ✅ SOLO UNA RUTA POST PARA AMBOS (EL CONTROLADOR DECIDE)
    Route::post('/registro-equipo', [RegistroEquipoController::class, 'store'])->name('registro_equipo.store');
    
    // ✅ ELIMINAR RUTA SEPARADA PARA INSUMOS (mantener solo por compatibilidad si es necesario)
    // Route::post('/registro-insumo', [RegistroEquipoController::class, 'storeInsumo'])->name('registro_insumo.store');
    
    // Ruta GET para edición
    Route::get('/editar-equipo/{id}', [RegistroEquipoController::class, 'edit'])->name('editar_equipo');
    
    // Redirige al formulario principal
    Route::get('/registro-insumo', function() {
        return redirect()->route('registro_equipo.create');
    })->name('registro_insumo.create');
    
    // Autocompletado
    Route::get('/insumos/autocomplete', [RegistroEquipoController::class, 'autocompleteInsumos'])->name('insumos.autocomplete');

    // Actualización
    Route::put('/equipo/{id}', [RegistroEquipoController::class, 'update'])->name('equipo.update');
    Route::put('/insumo/{id}', [RegistroEquipoController::class, 'update'])->name('insumo.update');
    
    // Eliminación
    Route::delete('/equipo/{id}', [RegistroEquipoController::class, 'destroy'])->name('equipo.destroy');
    Route::delete('/insumo/{id}', [RegistroEquipoController::class, 'destroy'])->name('insumo.destroy');

    // Documentos
    Route::get('/documento/descargar/{id}', [RegistroEquipoController::class, 'descargarDocumento'])->name('documento.descargar');

    // ============================================================================
    // OTRAS RUTAS
    // ============================================================================
    
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('gestion_usuarios');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{usuario}', [UsuarioController::class, 'show'])->name('usuarios.show')->whereNumber('usuario');
    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    Route::get('/usuarios/autocomplete', [UsuarioController::class, 'autocomplete'])->name('usuarios.autocomplete');

    Route::get('/proveedores', [ProveedorController::class, 'index'])->name('gestion_proveedores');
    Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
    Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('proveedores.update');
    Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');
    Route::get('/proveedores/autocomplete', [ProveedorController::class, 'autocomplete'])->name('proveedores.autocomplete');

    Route::get('/gestion-sucursales', [SucursalController::class, 'index'])->name('gestion_sucursales');
    Route::post('/gestion-sucursales', [SucursalController::class, 'store'])->name('sucursales.store');
    Route::put('/gestion-sucursales/{sucursal}', [SucursalController::class, 'update'])->name('sucursales.update');
    Route::delete('/gestion-sucursales/{sucursal}', [SucursalController::class, 'destroy'])->name('sucursales.destroy');
    Route::get('/gestion-sucursales/autocomplete', [SucursalController::class, 'autocomplete'])->name('sucursales.autocomplete');
    
    Route::get('/ajustes', [AjustesController::class, 'index'])->name('ajustes');
});