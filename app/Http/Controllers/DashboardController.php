<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use Carbon\Carbon;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Notificacion;

class DashboardController extends Controller
{
    public function index()
{

    // Total de ventas del mes actual
    $ventasMes = Pedido::whereMonth('created_at', Carbon::now()->month)
        ->whereYear('created_at', Carbon::now()->year)
        ->sum('total_bruto');

    // Cantidad de clientes activos e inactivos
    $clientesActivos = Cliente::where('estado', 1)->count();
    $clientesInactivos = Cliente::where('estado', 0)->count();
    $ultimosPedidos = Pedido::latest()->take(5)->with('cliente')->get();

    // Obtener notificaciones desde la base de datos
    $notificaciones = Notificacion::latest()->take(5)->get();

    // Conteos adicionales
    $totalProductos = \App\Models\Producto::count();
    $totalCategorias = Categoria::count();

    return view('dashboard', compact(
        'ventasMes',
        'clientesActivos',
        'clientesInactivos',
        'totalProductos',
        'totalCategorias',
        'notificaciones'
    ));
}
}
