<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\EntradaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\HistorialActividadController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RegisteredUserController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/historial', [HistorialActividadController::class, 'index'])
    ->name('historial.index')
    ->middleware('auth'); // Protege la ruta para usuarios autenticados


    
Route::resource('categorias', CategoriaController::class)->middleware('auth');
Route::resource('productos', ProductoController::class)->middleware('auth');
Route::resource('marcas', MarcaController::class)->middleware('auth');
Route::resource('roles', RoleController::class)->middleware('auth');
Route::resource('clientes', ClienteController::class)->middleware('auth');
Route::resource('pedidos', PedidoController::class)->middleware('auth');
Route::resource('proveedores', ProveedorController::class)
    ->middleware('auth')
    ->parameters(['proveedores' => 'proveedor']);

Route::resource('usuarios', UsuarioController::class)->middleware('auth');

Route::resource('entradas', EntradaController::class)->middleware('auth');

Route::prefix('reportes')->middleware('auth')->group(function () {
    Route::get('/', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/ventas-productos', [ReporteController::class, 'ventasProductos'])->name('reportes.ventasProductos');
    Route::get('/ventas-productos-data', [ReporteController::class, 'ventasProductosData']);
    Route::get('/ventas-productos', [ReporteController::class, 'mostrarVentasPorProducto'])->name('reportes.ventas-productos');
    Route::get('/productos-bajos', [ReporteController::class, 'productosBajos'])->name('reportes.productosBajos');
    Route::get('/ventas', [ReporteController::class, 'ventasPorFechas'])->name('reportes.ventas');
    Route::get('/entradas', [ReporteController::class, 'entradasPorFechas'])->name('reportes.entradas');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';