<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::paginate(10); // Cambiar get() por paginate()
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
{
    $request->validate([
        'nombre_cliente' => 'required|string|max:255',
        'nombre_local' => 'nullable|string|max:255',
        'rut' => ['required', 'unique:clientes,rut,' . $cliente->id, function ($attribute, $value, $fail) {
            if (!$this->validateRut($value)) {
                $fail('El RUT ingresado no es válido.');
            }
        }],
        'email' => 'required|email|unique:clientes,email,' . $cliente->id,
        'telefono' => 'nullable|string|max:15',
        'direccion' => 'nullable|string|max:255',
        'estado' => 'required|boolean',
    ]);

    $cliente->update($request->all());

    return redirect()->route('clientes.index')->with('success', 'Cliente actualizado exitosamente.');
}


    public function store(Request $request)
    {
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'nombre_local' => 'nullable|string|max:255',
            'rut' => ['required', 'unique:clientes,rut', function ($attribute, $value, $fail) {
                if (!$this->validateRut($value)) {
                    $fail('El RUT ingresado no es válido.');
                }
            }],
            'email' => 'required|email|unique:clientes,email',
            'telefono' => 'nullable|string|max:15',
            'direccion' => 'nullable|string|max:255',
            'estado' => 'required|boolean',
        ]);

        Cliente::create($request->all());

        return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente.');
    }

    public function destroy($id)
    {
        // Encuentra al cliente por su ID
        $cliente = Cliente::findOrFail($id);

        // Elimina el cliente
        $cliente->delete();

        // Redirige de vuelta a la lista de clientes con un mensaje de éxito
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado exitosamente.');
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
