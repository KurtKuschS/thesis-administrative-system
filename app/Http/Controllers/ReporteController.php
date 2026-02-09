<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Entrada;
use App\Models\Pedido;
use App\Models\Marca;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    // Reporte de Productos Bajos en Inventario
    public function productosBajos(Request $request)
    {
        $orden = $request->input('orden', 'asc');
        $productos = Producto::where('stock', '<=', 10)
            ->orderBy('stock', $orden)
            ->get();

        return view('reportes.productosBajos', compact('productos'));
    }

    // Ventas por Fechas
    public function ventasPorFechas(Request $request)
    {
        $ventas = Pedido::query();

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $ventas->whereBetween('created_at', [
                $request->fecha_inicio,
                $request->fecha_fin
            ]);
        }

        $ventas = $ventas->get();
        return view('reportes.ventas', compact('ventas'));
    }

    // Entradas por Rango de Fechas
    public function entradasPorFechas(Request $request)
    {
        $entradas = Entrada::query();

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $entradas->whereBetween('fecha_entrada', [
                $request->fecha_inicio,
                $request->fecha_fin
            ]);
        }

        $entradas = $entradas->get();
        return view('reportes.entradas', compact('entradas'));
    }

    // Nuevo método: Vista de ventas por producto
    public function ventasProductos()
    {
        return view('reportes.ventas-productos');
    }

    public function mostrarVentasPorProducto(Request $request)
    {
        // Obtener las marcas y categorías de la base de datos
        $marcas = Marca::all();  // Asumiendo que tienes un modelo Marca
        $categorias = Categoria::all();  // Asumiendo que tienes un modelo Categoria

        // Pasar las marcas y categorías a la vista
        return view('reportes.ventas-productos', compact('marcas', 'categorias'));
    }


    // Nuevo método: Datos para el reporte de ventas por producto (API)
    public function ventasProductosData(Request $request)
    {
        try {
            $year = $request->input('year');
            $month = $request->input('month');
            $marcaId = $request->input('marca');
            $categoriaId = $request->input('categoria');

            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();

            // Consulta para obtener los productos con filtros
            $productos = DB::table('pedido_producto')
                ->join('productos', 'pedido_producto.producto_id', '=', 'productos.id')
                ->join('pedidos', 'pedido_producto.pedido_id', '=', 'pedidos.id')
                ->leftJoin('categorias', 'productos.categoria_id', '=', 'categorias.id')
                ->when($marcaId, function ($query) use ($marcaId) {
                    return $query->where('productos.marca_id', $marcaId);
                })
                ->when($categoriaId, function ($query) use ($categoriaId) {
                    return $query->where('productos.categoria_id', $categoriaId);
                })
                ->whereBetween('pedidos.created_at', [$startDate, $endDate])
                ->select([
                    'productos.id',
                    'productos.nombre',
                    'productos.formato',
                    'categorias.nombre as categoria',
                    DB::raw('SUM(pedido_producto.cantidad) as cantidad'),
                    DB::raw('SUM(pedido_producto.cantidad * productos.precio) as total_venta'),
                    DB::raw('SUM(pedido_producto.regalo) as regalos')  // Extraemos los regalos
                ])
                ->groupBy('productos.id', 'productos.nombre', 'productos.formato', 'categorias.nombre')
                ->orderByDesc('cantidad')
                ->get();

            return response()->json([
                'topProducts' => $productos->take(10),
                'allProducts' => $productos,
                '_debug' => [
                    'filtros' => compact('year', 'month', 'startDate', 'endDate', 'marcaId', 'categoriaId'),
                    'total_pedidos' => DB::table('pedidos')->whereBetween('created_at', [$startDate, $endDate])->count()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener los datos', 'message' => $e->getMessage()], 500);
        }
    }



}