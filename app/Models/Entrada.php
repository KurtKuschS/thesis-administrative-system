<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class Entrada extends Model
{
    use HasFactory,RegistraActividad;

    protected $fillable = [
        'proveedor_id',
        'producto_id',
        'cantidad',
        'precio_compra',
        'fecha_entrada',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
