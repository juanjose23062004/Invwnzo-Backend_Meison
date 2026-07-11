<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    AuthController,
    AuditoriaController,
    ProductoController,
    CategoriaController,
    ConfiguracionController,
    MovimientoController,
    UsuarioController,
    DashboardController,
    EmpresaController,
    NotificationController,
    ProfileController,
    PublicController,
    ReporteController
};

// RUTAS PÚBLICAS

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::get('/estadisticas-publicas', [PublicController::class, 'estadisticas']);

// RUTAS PRIVADAS (SANCTUM)


Route::middleware('auth:sanctum')->get('/empresa', function (Request $request) {
    return $request->user()->empresa;
});

Route::middleware('auth:sanctum')->group(function () {

    // PERFIL

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/profile', function (Request $request) {
            return response()->json([
                'user' => $request->user()?->load('empresa')
            ]);
        });
    });
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto']);
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword']);


    // EMPRESA


    Route::delete('/empresa', [EmpresaController::class, 'destroy']);


    // USUARIOS


    Route::middleware('role:administrador_principal,administrador')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index']);
        Route::post('/usuarios', [UsuarioController::class, 'store']);
        Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
        Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);
    });

    Route::middleware('role:administrador_principal')->group(function () {
        Route::patch('/usuarios/{id}/toggle', [UsuarioController::class, 'toggle']);
        Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
    });


    // PRODUCTOS


    Route::get('/productos', [ProductoController::class, 'index']);
    Route::get('/productos/resumen-stock', [ProductoController::class, 'resumenStock']);

    Route::middleware('role:administrador_principal,administrador,auxiliar')->group(function () {
        Route::post('/productos', [ProductoController::class, 'store']);
    });

    Route::middleware('role:administrador_principal,administrador')->group(function () {
        Route::put('/productos/{id}', [ProductoController::class, 'update']);
        Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);
    });

    Route::get('/productos/{id}', [ProductoController::class, 'show']);


    // CATEGORÍAS


    Route::get('/categorias', [CategoriaController::class, 'index']);

    Route::middleware('role:administrador_principal,administrador')->group(function () {
        Route::post('/categorias', [CategoriaController::class, 'store']);
        Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
    });

    Route::middleware('role:administrador_principal')->group(function () {
        Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);
    });

    Route::get('/categorias/{id}', [CategoriaController::class, 'show']);

    // Graficas Android

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/reportes/general', [ReporteController::class, 'general']);

        Route::get('/reportes/stock-bajo', [ReporteController::class, 'stockBajo']);

        Route::get('/reportes/movimientos', [ReporteController::class, 'movimientos']);

        Route::get('/reportes/productos-populares', [ReporteController::class, 'productosPopulares']);

        Route::get('/reportes/estadisticas-mensuales', [ReporteController::class, 'estadisticasMensuales']);

        Route::get('/reportes/movimientos-semanales', [ReporteController::class, 'movimientosSemanales']);
        Route::get('/reportes/dashboard-android', [ReporteController::class, 'dashboardAndroid']);

        Route::get('/reportes/categorias', [ReporteController::class, 'categorias']);
        
        Route::get('/reportes/resumen-stock-android', [ReporteController::class, 'resumenStockAndroid']
);

    });

    Route::get('/reportes/salud-inventario', [ReporteController::class, 'saludInventario']);

    // MOVIMIENTOS


    Route::get('/movimientos', [MovimientoController::class, 'index']);

    Route::middleware('role:administrador_principal,administrador,auxiliar')->group(function () {
        Route::post('/movimientos', [MovimientoController::class, 'store']);
    });

    Route::get('/movimientos/producto/{id}', [MovimientoController::class, 'porProducto']);

    // RUTAS MÓVILES (ANDROID)

    Route::get('/mobile/productos', [ProductoController::class, 'indexMobile']);
    Route::get('/mobile/movimientos', [MovimientoController::class, 'indexMobile']);
    // Route::post('/productos/{id}/toggle-status');
    
    // AUDITORIA


    Route::middleware('role:administrador_principal,administrador')->group(function () {
        Route::get('/auditorias', [AuditoriaController::class, 'index']);
        Route::delete('/auditorias/limpiar', [AuditoriaController::class, 'limpiar']);
    });


    // DASHBOARD


    Route::get('/dashboard', [DashboardController::class, 'index']);


    // NOTIFICACIONES


    Route::get('/notificaciones', [NotificationController::class, 'index']);
    Route::patch('/notificaciones/leer-todas', [NotificationController::class, 'readAll']);
    Route::patch('/notificaciones/{id}/leer', [NotificationController::class, 'read']);


    // CONFIGURACIÓN


    Route::get('/configuracion', [ConfiguracionController::class, 'show']);
    Route::put('/configuracion', [ConfiguracionController::class, 'update']);


    // REPORTES


    Route::get('/reportes/general', [ReporteController::class, 'general']);
    Route::get('/reportes/stock-bajo', [ReporteController::class, 'stockBajo']);
    Route::get('/reportes/movimientos', [ReporteController::class, 'movimientos']);
    Route::get('/reportes/productos-populares', [ReporteController::class, 'productosPopulares']);
    Route::get('/reportes/exportar-excel', [ReporteController::class, 'exportarExcel']);
    Route::get('/reportes/exportar-pdf', [ReporteController::class, 'exportarPDF']);
    Route::get('/reportes/estadisticas-mensuales', [ReporteController::class, 'estadisticasMensuales']);
    Route::get('/reportes/movimientos-semanales', [ReporteController::class, 'movimientosSemanales']);
});
