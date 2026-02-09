<?php

namespace App\Http\Controllers;

use App\Models\HistorialActividad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistorialActividadController extends Controller
{
    public function index()
    {
        // Verifica si el usuario está autenticado y es administrador
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Acceso no autorizado');
        }

        // Obtener el historial de actividades ordenado por fecha más reciente
        $historial = HistorialActividad::latest()->paginate(10);

        return view('historial.index', compact('historial'));
    }
}
