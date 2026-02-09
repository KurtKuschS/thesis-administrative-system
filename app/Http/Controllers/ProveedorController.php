<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\Marca;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::paginate(10); // Asegúrate de usar paginate()
    return view('proveedores.index', compact('proveedores'));
    }
    

    public function create()
    {
        $marcas = Marca::all(); // Cargar todas las marcas
        return view('proveedores.create', compact('marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rut' => ['required', 'unique:proveedores,rut', function ($attribute, $value, $fail) {
                if (!$this->validateRut($value)) {
                    $fail('El RUT ingresado no es válido.');
                }
            }],
            'email' => 'required|email|unique:proveedores,email',
            'telefono' => 'nullable|string|max:15',
            'direccion' => 'nullable|string|max:255',
            'marca_id' => 'required|exists:marcas,id',
        ]);

        Proveedor::create($request->all());

        return redirect()->route('proveedores.index')->with('success', 'Proveedor creado exitosamente.');
    }

    public function edit(Proveedor $proveedor)
    {
        $marcas = Marca::all();
    return view('proveedores.edit', compact('proveedor', 'marcas'));
    }


    public function update(Request $request, Proveedor $proveedor)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rut' => ['required', 'unique:proveedores,rut,' . $proveedor->id, function ($attribute, $value, $fail) {
                if (!$this->validateRut($value)) {
                    $fail('El RUT ingresado no es válido.');
                }
            }],
            'email' => 'required|email|unique:proveedores,email,' . $proveedor->id,
            'telefono' => 'nullable|string|max:15',
            'direccion' => 'nullable|string|max:255',
            'marca_id' => 'required|exists:marcas,id',
        ]);
    
        $proveedor->update($request->all());
    
        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado exitosamente.');
    }
    

    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->delete();
        return redirect()->route('proveedores.index')->with('success','Proveedor eliminado exitosamente.');
    }
    
    
    
    
    

    private function validateRut($rut)
    {
        // Quitar puntos, guiones y convertir a mayúsculas
        $rut = str_replace('.', '', strtoupper($rut));
        $rut = str_replace('-', '', $rut);

        if (strlen($rut) < 9 || strlen($rut) > 10) {
            return false; // Formato inválido
        }

        $body = substr($rut, 0, -1);
        $dv = substr($rut, -1);

        $sum = 0;
        $factor = 2;

        for ($i = strlen($body) - 1; $i >= 0; $i--) {
            $sum += $factor * intval($body[$i]);

            $factor = $factor == 7 ? 2 : $factor + 1;
        }

        $calculatedDv = 11 - ($sum % 11);

        if ($calculatedDv == 11) {
            $calculatedDv = '0';
        } elseif ($calculatedDv == 10) {
            $calculatedDv = 'K';
        }

        return $calculatedDv == $dv;
    }
}
