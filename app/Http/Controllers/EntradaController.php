<?php

namespace App\Http\Controllers;

use App\Models\Entrada;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class EntradaController extends Controller
{
    public function index(Request $request)
{
    $productos = Producto::all(); // Obtener todos los productos
    $proveedores = Proveedor::all(); // Obtener todos los proveedores

    // Filtros de búsqueda (si los hay)
    $entradas = Entrada::with(['producto', 'proveedor'])
        ->when($request->producto_id, function ($query) use ($request) {
            return $query->where('producto_id', $request->producto_id);
        })
        ->when($request->proveedor_id, function ($query) use ($request) {
            return $query->where('proveedor_id', $request->proveedor_id);
        })
        ->when($request->fecha_inicio && $request->fecha_fin, function ($query) use ($request) {
            return $query->whereBetween('fecha_entrada', [$request->fecha_inicio, $request->fecha_fin]);
        })
        ->paginate(10);

    return view('entradas.index', compact('entradas', 'productos', 'proveedores'));
}


    public function create()
    {
        $productos = Producto::all();
    $proveedores = Proveedor::all();
    $marcas = Marca::all(); // Obtener todas las marcas

    return view('entradas.create', compact('productos', 'proveedores', 'marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor_id' => 'required|exists:proveedores,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_compra' => 'required|numeric|min:0',
            'fecha_entrada' => 'required|date',
        ]);

        // Crea la entrada
        Entrada::create($request->all());

        // Actualiza el stock del producto
        $producto = Producto::findOrFail($request->producto_id);
        $producto->stock += $request->cantidad;
        $producto->save();

        return redirect()->route('entradas.index')->with('success', 'Entrada registrada exitosamente.');
    }

    public function destroy(Entrada $entrada)
    {
        // Resta el stock del producto antes de eliminar la entrada
        $producto = $entrada->producto;
        $producto->stock -= $entrada->cantidad;
        $producto->save();

        $entrada->delete();

        return redirect()->route('entradas.index')->with('success', 'Entrada eliminada correctamente.');
    }

    public function edit($id)
{
    $entrada = Entrada::findOrFail($id); // Obtener la entrada por su ID
    $productos = Producto::all(); // Obtener todos los productos
    $proveedores = Proveedor::all(); // Obtener todos los proveedores

    return view('entradas.edit', compact('entrada', 'productos', 'proveedores'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'producto_id' => 'required|exists:productos,id',
        'proveedor_id' => 'required|exists:proveedores,id',
        'cantidad' => 'required|integer|min:1',
        'precio_compra' => 'required|numeric|min:0',
        'fecha_entrada' => 'required|date',
    ]);

    $entrada = Entrada::findOrFail($id);
    $entrada->update([
        'producto_id' => $request->producto_id,
        'proveedor_id' => $request->proveedor_id,
        'cantidad' => $request->cantidad,
        'precio_compra' => $request->precio_compra,
        'fecha_entrada' => $request->fecha_entrada,
    ]);

    return redirect()->route('entradas.index')->with('success', 'Entrada actualizada exitosamente.');
}


}
