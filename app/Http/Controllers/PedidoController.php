<?php

namespace App\Http\Controllers;
use App\Models\Pedido;
use App\Models\Producto;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Para manejar transacciones

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // En tu controlador (PedidoController.php o similar)
    public function index()
    {
        $pedidos = Pedido::with('cliente')
            ->orderBy('created_at', 'desc') // Ordenar por fecha de creación descendente
            ->paginate(10); // o el número de items por página que necesites

        return view('pedidos.index', compact('pedidos'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = \App\Models\Cliente::all();
        $productos = \App\Models\Producto::all(); // Permitir stock negativo
        $marcas = \App\Models\Marca::all();
        $categorias = \App\Models\Categoria::all();

        return view('pedidos.create', compact('clientes', 'productos', 'marcas', 'categorias'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha' => 'required|date',
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.regalo' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $pedido = Pedido::create([
                'cliente_id' => $request->cliente_id,
                'total_neto' => 0,
                'total_bruto' => 0,
                'created_at' => $request->fecha
            ]);

            $totalNeto = 0;

            foreach ($request->productos as $productoInfo) {
                $producto = Producto::findOrFail($productoInfo['id']);
                $cantidad = $productoInfo['cantidad'];

                $producto->stock -= $cantidad;
                $producto->save();

                $subtotal = $producto->precio * $cantidad;
                $totalNeto += $subtotal;

                $pedido->productos()->attach($producto->id, [
                    'cantidad' => $cantidad,
                    'regalo' => $productoInfo['regalo'] ?? 0,
                ]);
            }

            $pedido->update([
                'total_neto' => $totalNeto,
                'total_bruto' => $totalNeto * 1.19
            ]);
        });

        return redirect()->route('pedidos.index')->with('success', 'Pedido creado exitosamente.');
    }



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pedido = \App\Models\Pedido::with(['cliente', 'productos'])->findOrFail($id);
        return view('pedidos.show', compact('pedido'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Usa una transacción para asegurar que todo el proceso sea atómico
        DB::transaction(function () use ($id) {
            // Buscar el pedido y cargar sus productos
            $pedido = \App\Models\Pedido::with('productos')->findOrFail($id);

            // Iterar sobre los productos del pedido
            foreach ($pedido->productos as $producto) {
                // Obtener la cantidad vendida y de regalo
                $cantidadVendida = $producto->pivot->cantidad;
                $cantidadRegalo = $producto->pivot->regalo;

                // Actualizar el stock del producto
                $producto->stock += $cantidadVendida + $cantidadRegalo;
                $producto->save();
            }

            // Eliminar el pedido
            $pedido->delete();
        });

        return redirect()->route('pedidos.index')->with('success', 'Pedido eliminado y stock restaurado correctamente.');
    }
}
