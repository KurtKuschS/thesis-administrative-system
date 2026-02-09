<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::paginate(10); // Pagina los resultados
    return view('marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('marcas.create'); // Retornar la vista para crear marcas
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        Marca::create($request->all()); // Crear nueva marca
        return redirect()->route('marcas.index')->with('success', 'Marca creada exitosamente.');
    }

    public function edit(Marca $marca)
    {
        return view('marcas.edit', compact('marca')); // Retornar vista para editar marcas
    }

    public function update(Request $request, Marca $marca)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $marca->update($request->all()); // Actualizar la marca
        return redirect()->route('marcas.index')->with('success', 'Marca actualizada exitosamente.');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete(); // Eliminar la marca
        return redirect()->route('marcas.index')->with('success', 'Marca eliminada exitosamente.');
    }
}
