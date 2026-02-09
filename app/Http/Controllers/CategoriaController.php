<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
{
    $query = Categoria::with('parent');
    
    // Búsqueda
    if ($request->has('search')) {
        $query->where('nombre', 'LIKE', '%'.$request->search.'%');
    }
    
    $categorias = $query->paginate(10);
    
    return view('categorias.index', compact('categorias'));
}

    public function create()
    {
        $categorias = Categoria::all(); // Todas las categorías disponibles
        return view('categorias.create', compact('categorias'));
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'parent_id' => 'nullable|exists:categorias,id',
            'status' => 'required|boolean'
        ]);

        Categoria::create($request->all());
        return redirect()->route('categorias.index')->with('success', 'Categoría creada con éxito.');
    }

    public function edit(Categoria $categoria)
    {
        $categorias = Categoria::where('id', '!=', $categoria->id)->get(); // Excluye la categoría actual
        return view('categorias.edit', compact('categoria', 'categorias'));
    }
    

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'parent_id' => 'nullable|exists:categorias,id',
            'status' => 'required|boolean'
        ]);

        $categoria->update($request->all());
        return redirect()->route('categorias.index')->with('success', 'Categoría actualizada con éxito.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('categorias.index')->with('success', 'Categoría eliminada con éxito.');
    }
}
